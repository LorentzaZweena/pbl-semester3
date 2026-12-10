<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminProdiController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'pending'    => DB::table('pengajuan_pkl')->where('status_verifikasi', 'pending')->count(),
            'revisi'     => DB::table('pengajuan_pkl')->where('status_verifikasi', 'revisi')->count(),
            'aktif'      => DB::table('pengajuan_pkl')->where('status_verifikasi', 'aktif_pkl')->count(),
            'sisa_kuota' => DB::table('dosen')->sum(DB::raw('kuota_maksimal - kuota_terpakai')),
        ];

        $antrean = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->select(
                'pengajuan_pkl.*',
                'mahasiswa.nama_lengkap as nama_mahasiswa',
                'mahasiswa.prodi',
                'instansi_mitra.nama_perusahaan'
            )
            ->orderByDesc('pengajuan_pkl.created_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'antrean'));
    }

    public function pengajuan(Request $request)
    {
        $query = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen as d1', 'pengajuan_pkl.opsi_dosbing_1', '=', 'd1.nip')
            ->leftJoin('dosen as dt', 'pengajuan_pkl.dosbing_terpilih', '=', 'dt.nip')
            ->select(
                'pengajuan_pkl.*',
                'mahasiswa.nama_lengkap as nama_mahasiswa',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'instansi_mitra.nama_perusahaan',
                'd1.nama_lengkap as nama_dosbing_1',
                'dt.nama_lengkap as nama_dosbing_terpilih'
            );

        if ($request->filled('status')) {
            $query->where('pengajuan_pkl.status_verifikasi', $request->status);
        }

        $pengajuanList = $query->orderByDesc('pengajuan_pkl.created_at')->get();
        $dosenList = DB::table('dosen')->orderBy('nama_lengkap')->get();

        return view('admin.pengajuan', compact('pengajuanList', 'dosenList'));
    }

    public function verifikasiPengajuan(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:pending,disetujui_admin,aktif_pkl,revisi,ditolak',
            'dosbing_terpilih'  => 'nullable|exists:dosen,nip',
            'catatan_admin'     => 'nullable|string',
        ]);

        $pengajuan = DB::table('pengajuan_pkl')->where('id', $id)->firstOrFail();
        $dosbingFinal = $pengajuan->dosbing_terpilih;
        if (in_array($request->status_verifikasi, ['disetujui_admin', 'aktif_pkl'])) {
            $dosbingFinal = $request->dosbing_terpilih ?: ($pengajuan->dosbing_terpilih ?: $pengajuan->opsi_dosbing_1);
        }

        if ($dosbingFinal && $pengajuan->dosbing_terpilih !== $dosbingFinal) {
            if ($pengajuan->dosbing_terpilih) {
                DB::table('dosen')->where('nip', $pengajuan->dosbing_terpilih)->decrement('kuota_terpakai');
            }
            DB::table('dosen')->where('nip', $dosbingFinal)->increment('kuota_terpakai');
        }

        DB::table('pengajuan_pkl')->where('id', $id)->update([
            'status_verifikasi' => $request->status_verifikasi,
            'dosbing_terpilih'  => $dosbingFinal,
            'catatan_admin'     => $request->catatan_admin,
            'updated_at'        => now(),
        ]);

        return back()->with('success', 'Keputusan verifikasi disimpan dan Dosen Pembimbing otomatis ditetapkan.');
    }

    public function lihatBerkas($id)
    {
        $pengajuan = DB::table('pengajuan_pkl')->where('id', $id)->first();

        if (!$pengajuan || !$pengajuan->file_bukti_keterimaan) {
            abort(404, 'Berkas surat penerimaan tidak ditemukan.');
        }

        if (Storage::disk('public')->exists($pengajuan->file_bukti_keterimaan)) {
            $fullPath = Storage::disk('public')->path($pengajuan->file_bukti_keterimaan);
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        $fallbackPath = storage_path('app/' . $pengajuan->file_bukti_keterimaan);
        if (file_exists($fallbackPath)) {
            return response()->file($fallbackPath, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        abort(404, 'File PDF tidak ditemukan di server.');
    }

    public function dosen()
    {
        $dosenList = DB::table('dosen')->orderBy('nama_lengkap')->get();
        return view('admin.dosen', compact('dosenList'));
    }

    public function updateKuotaDosen(Request $request, $nip)
    {
        $request->validate(['kuota_maksimal' => 'required|integer|min:1|max:30']);

        DB::table('dosen')->where('nip', $nip)->update([
            'kuota_maksimal' => $request->kuota_maksimal,
            'updated_at'     => now(),
        ]);

        return back()->with('success', 'Kuota maksimal dosen pembimbing berhasil diperbarui.');
    }

    public function monitoring(Request $request)
    {
        $query = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen', 'pengajuan_pkl.dosbing_terpilih', '=', 'dosen.nip')
            ->leftJoin('penilaian_pkl', 'pengajuan_pkl.id', '=', 'penilaian_pkl.pengajuan_id')
            ->select(
                'mahasiswa.nim',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'mahasiswa.semester',
                'instansi_mitra.nama_perusahaan',
                'dosen.nama_lengkap as nama_dosbing',
                'pengajuan_pkl.status_verifikasi',
                'penilaian_pkl.rata_rata_industri',
                'penilaian_pkl.rata_rata_kampus',
                'penilaian_pkl.nilai_akhir_angka',
                'penilaian_pkl.nilai_akhir_huruf',
                'penilaian_pkl.status_kelulusan'
            );

        if ($request->filled('kelas')) {
            $query->where('mahasiswa.kelas', $request->kelas);
        }

        if ($request->filled('semester')) {
            $query->where('mahasiswa.semester', $request->semester);
        }

        if ($request->filled('individu')) {
            $keyword = '%' . $request->individu . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('mahasiswa.nama_lengkap', 'like', $keyword)
                  ->orWhere('mahasiswa.nim', 'like', $keyword);
            });
        }

        $dataMonitoring = $query->orderBy('mahasiswa.kelas')->orderBy('mahasiswa.nim')->get();
        $daftarKelas    = DB::table('mahasiswa')->select('kelas')->whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $daftarSemester = DB::table('mahasiswa')->select('semester')->whereNotNull('semester')->distinct()->orderBy('semester')->pluck('semester');

        return view('admin.monitoring', compact('dataMonitoring', 'daftarKelas', 'daftarSemester'));
    }

    public function dokumen(Request $request)
    {
        $query = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen', 'pengajuan_pkl.dosbing_terpilih', '=', 'dosen.nip')
            ->leftJoin('pembimbing_industri', 'instansi_mitra.id', '=', 'pembimbing_industri.instansi_id')
            ->leftJoin('penilaian_pkl', 'pengajuan_pkl.id', '=', 'penilaian_pkl.pengajuan_id')
            ->select(
                'pengajuan_pkl.id as pengajuan_id',
                'pengajuan_pkl.status_verifikasi',
                'mahasiswa.nim',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'mahasiswa.semester',
                'instansi_mitra.nama_perusahaan',
                'dosen.nama_lengkap as nama_dosbing',
                'pembimbing_industri.nama_lengkap as nama_mentor',
                'penilaian_pkl.rata_rata_industri',
                'penilaian_pkl.rata_rata_kampus',
                'penilaian_pkl.nilai_akhir_angka',
                'penilaian_pkl.nilai_akhir_huruf',
                'penilaian_pkl.status_kelulusan'
            );

        if ($request->filled('kelas')) {
            $query->where('mahasiswa.kelas', $request->kelas);
        }

        if ($request->filled('semester')) {
            $query->where('mahasiswa.semester', $request->semester);
        }

        if ($request->filled('individu')) {
            $keyword = '%' . $request->individu . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('mahasiswa.nama_lengkap', 'like', $keyword)
                ->orWhere('mahasiswa.nim', 'like', $keyword);
            });
        }

        $rekapList = $query->orderBy('mahasiswa.kelas')->orderBy('mahasiswa.nim')->get();
        $daftarKelas = DB::table('mahasiswa')->select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $daftarSemester = DB::table('mahasiswa')->select('semester')->distinct()->orderBy('semester')->pluck('semester');

        return view('admin.dokumen', compact('rekapList', 'daftarKelas', 'daftarSemester'));
    }
}