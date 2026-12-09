<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DosenController extends Controller
{
    private function getDosen()
    {
        return DB::table('dosen')->where('user_id', Auth::id())->first();
    }

    private function getMahasiswaQuery($dosen)
    {
        $query = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('penilaian_pkl', 'pengajuan_pkl.id', '=', 'penilaian_pkl.pengajuan_id')
            ->select(
                'pengajuan_pkl.id as pengajuan_id',
                'pengajuan_pkl.tanggal_mulai',
                'pengajuan_pkl.tanggal_selesai',
                'mahasiswa.nim',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'instansi_mitra.nama_perusahaan',
                'penilaian_pkl.skor_bimbingan',
                'penilaian_pkl.skor_laporan',
                'penilaian_pkl.skor_presentasi',
                'penilaian_pkl.rata_rata_kampus',
                'penilaian_pkl.nilai_akhir_angka',
                'penilaian_pkl.nilai_akhir_huruf'
            );

        if ($dosen) {
            $query->where('pengajuan_pkl.dosbing_terpilih', $dosen->nip);
        }

        return $query;
    }

    public function dashboard()
    {
        $dosen = $this->getDosen();
        $mahasiswaList = $this->getMahasiswaQuery($dosen)->get();
        $pengajuanIds = $mahasiswaList->pluck('pengajuan_id');

        $stats = [
            'bimbingan'     => $mahasiswaList->count(),
            'log_pending'   => DB::table('logbook_harian')->whereIn('pengajuan_id', $pengajuanIds)->where('status_persetujuan_dosen', 'menunggu')->count(),
            'bim_pending'   => DB::table('logbook_bimbingan')->whereIn('pengajuan_id', $pengajuanIds)->where('tipe_pembimbing', 'kampus')->where('status_validasi', 'menunggu')->count(),
            'sudah_dinilai' => $mahasiswaList->whereNotNull('rata_rata_kampus')->count(),
        ];

        return view('dosen.dashboard', compact('dosen', 'mahasiswaList', 'stats'));
    }

    public function bimbingan()
    {
        $dosen = DB::table('dosen')->where('user_id', Auth::id())->firstOrFail();
        $logbookKampus = DB::table('logbook_harian')
            ->join('pengajuan_pkl', 'logbook_harian.pengajuan_id', '=', 'pengajuan_pkl.id')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->select(
                'logbook_harian.*',
                'mahasiswa.nama_lengkap as nama_mahasiswa',
                'mahasiswa.nim',
                'instansi_mitra.nama_perusahaan'
            )
            ->where('pengajuan_pkl.dosbing_terpilih', $dosen->nip)
            ->where('logbook_harian.tujuan_pembimbing', 'kampus')
            ->orderByDesc('logbook_harian.tanggal')
            ->orderBy('logbook_harian.minggu_ke', 'asc')
            ->get();

        return view('dosen.bimbingan', compact('dosen', 'logbookKampus'));
    }

    public function validasiLogbook(Request $request, $id)
    {
        $request->validate([
            'status'  => 'required|in:disetujui,revisi',
            'catatan' => 'nullable|string',
        ]);

        DB::table('logbook_harian')->where('id', $id)->update([
            'status_persetujuan_dosen' => $request->status,
            'catatan_pembimbing'       => $request->catatan,
            'updated_at'               => now(),
        ]);

        return back()->with('success', 'Status sesi bimbingan mahasiswa berhasil diperbarui.');
    }

    public function validasiBimbingan($id)
    {
        DB::table('logbook_bimbingan')->where('id', $id)->update([
            'status_validasi' => 'disetujui',
            'updated_at'      => now(),
        ]);

        return back()->with('success', 'Catatan bimbingan kampus berhasil disetujui.');
    }

    public function dokumen()
    {
        $dosen = $this->getDosen();
        $pengajuanIds = $this->getMahasiswaQuery($dosen)->pluck('pengajuan_id');

        $dokumenList = DB::table('dokumen_akhir')
            ->join('pengajuan_pkl', 'dokumen_akhir.pengajuan_id', '=', 'pengajuan_pkl.id')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->select('dokumen_akhir.*', 'mahasiswa.nim', 'mahasiswa.nama_lengkap', 'mahasiswa.prodi')
            ->whereIn('dokumen_akhir.pengajuan_id', $pengajuanIds)
            ->get();

        return view('dosen.dokumen', compact('dosen', 'dokumenList'));
    }

    public function unduhDokumen($id)
    {
        $dok = DB::table('dokumen_akhir')->where('id', $id)->firstOrFail();
        $path = $dok->file_laporan_akhir_pdf;

        if ($path && Storage::disk('public')->exists($path)) {
            return response()->file(Storage::disk('public')->path($path));
        }

        if ($path && Storage::disk('local')->exists($path)) {
            return response()->file(Storage::disk('local')->path($path));
        }

        abort(404, 'File laporan akhir tidak ditemukan.');
    }

    public function penilaian()
    {
        $dosen = $this->getDosen();

        $mahasiswaList = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('penilaian_pkl', 'pengajuan_pkl.id', '=', 'penilaian_pkl.pengajuan_id')
            ->select(
                'pengajuan_pkl.id as pengajuan_id',
                'pengajuan_pkl.tanggal_mulai',
                'pengajuan_pkl.tanggal_selesai',
                'mahasiswa.nim',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'instansi_mitra.nama_perusahaan',
                'penilaian_pkl.skor_bimbingan',
                'penilaian_pkl.skor_laporan',
                'penilaian_pkl.skor_presentasi',
                'penilaian_pkl.rata_rata_kampus',
                'penilaian_pkl.rata_rata_industri',
                'penilaian_pkl.nilai_akhir_angka',
                'penilaian_pkl.nilai_akhir_huruf'
            )
            ->where('pengajuan_pkl.dosbing_terpilih', $dosen->nip)
            ->get()
            ->map(function ($mhs) {
                $mhs->sesi_terpenuhi = DB::table('logbook_harian')
                    ->where('pengajuan_id', $mhs->pengajuan_id)
                    ->where('tujuan_pembimbing', 'kampus')
                    ->where('status_validasi', 'disetujui')
                    ->count();
                $mhs->syarat_sesi = 4;
                $mhs->bisa_dinilai = $mhs->sesi_terpenuhi >= 4;
                return $mhs;
            });

        return view('dosen.penilaian', compact('dosen', 'mahasiswaList'));
    }

    public function simpanPenilaian(Request $request, $pengajuanId)
    {
        $sesiKampus = DB::table('logbook_harian')
            ->where('pengajuan_id', $pengajuanId)
            ->where('tujuan_pembimbing', 'kampus')
            ->where('status_validasi', 'disetujui')
            ->count();

        if ($sesiKampus < 4) {
            return back()->withErrors([
                "Penilaian terkunci: mahasiswa baru menyelesaikan {$sesiKampus} dari minimal 4 sesi bimbingan kampus."
            ]);
        }

        $request->validate([
            'skor_laporan'    => 'required|numeric|min:15|max:30',
            'skor_presentasi' => 'required|numeric|min:20|max:40',
            'skor_bimbingan'  => 'required|numeric|min:10|max:30',
        ]);

        $totalKampus = round($request->skor_laporan + $request->skor_presentasi + $request->skor_bimbingan, 2);

        $existing     = DB::table('penilaian_pkl')->where('pengajuan_id', $pengajuanId)->first();
        $rataIndustri = $existing->rata_rata_industri ?? null;

        $nilaiAkhir      = null;
        $huruf           = null;
        $statusKelulusan = 'belum_lengkap';

        if ($rataIndustri !== null) {
            $nilaiAkhir = round(($rataIndustri * 0.6) + ($totalKampus * 0.4), 2);
            $huruf = $nilaiAkhir >= 81 ? 'A' : ($nilaiAkhir >= 76 ? 'A-' : ($nilaiAkhir >= 72 ? 'B+' : ($nilaiAkhir >= 68 ? 'B' : ($nilaiAkhir >= 64 ? 'B-' : ($nilaiAkhir >= 60 ? 'C+' : ($nilaiAkhir >= 56 ? 'C' : ($nilaiAkhir >= 41 ? 'D' : 'E')))))));
            $statusKelulusan = $nilaiAkhir >= 60 ? 'lulus' : 'tidak_lulus';
        }

        DB::table('penilaian_pkl')->updateOrInsert(
            ['pengajuan_id' => $pengajuanId],
            [
                'skor_laporan'      => $request->skor_laporan,
                'skor_presentasi'   => $request->skor_presentasi,
                'skor_bimbingan'    => $request->skor_bimbingan,
                'rata_rata_kampus'  => $totalKampus,
                'nilai_akhir_angka' => $nilaiAkhir,
                'nilai_akhir_huruf' => $huruf,
                'status_kelulusan'  => $statusKelulusan,
                'updated_at'        => now(),
                'created_at'        => $existing->created_at ?? now(),
            ]
        );

        return back()->with('success', 'Nilai Pembimbing Kampus (F6) berhasil disimpan dan Nilai Akhir PKL otomatis terhitung.');
    }
}