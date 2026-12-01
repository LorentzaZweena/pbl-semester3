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
        $dosen = $this->getDosen();
        $pengajuanIds = $this->getMahasiswaQuery($dosen)->pluck('pengajuan_id');

        $bimbinganList = DB::table('logbook_bimbingan')
            ->join('pengajuan_pkl', 'logbook_bimbingan.pengajuan_id', '=', 'pengajuan_pkl.id')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->select('logbook_bimbingan.*', 'mahasiswa.nim', 'mahasiswa.nama_lengkap')
            ->whereIn('logbook_bimbingan.pengajuan_id', $pengajuanIds)
            ->where('logbook_bimbingan.tipe_pembimbing', 'kampus')
            ->orderByDesc('logbook_bimbingan.tanggal_bimbingan')
            ->get();

        $logbookList = DB::table('logbook_harian')
            ->join('pengajuan_pkl', 'logbook_harian.pengajuan_id', '=', 'pengajuan_pkl.id')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->select('logbook_harian.*', 'mahasiswa.nim', 'mahasiswa.nama_lengkap')
            ->whereIn('logbook_harian.pengajuan_id', $pengajuanIds)
            ->orderByDesc('logbook_harian.tanggal')
            ->get();

        return view('dosen.bimbingan', compact('dosen', 'bimbinganList', 'logbookList'));
    }

    public function validasiBimbingan($id)
    {
        DB::table('logbook_bimbingan')->where('id', $id)->update([
            'status_validasi' => 'disetujui',
            'updated_at'      => now(),
        ]);

        return back()->with('success', 'Catatan bimbingan kampus berhasil disetujui.');
    }

    public function validasiLogbook(Request $request, $id)
    {
        $request->validate(['status_persetujuan_dosen' => 'required|in:disetujui,revisi']);
        $dosen = $this->getDosen();

        DB::table('logbook_harian')->where('id', $id)->update([
            'nip'                      => $dosen->nip ?? null,
            'status_persetujuan_dosen' => $request->status_persetujuan_dosen,
            'updated_at'               => now(),
        ]);

        return back()->with('success', 'Status persetujuan logbook harian berhasil disimpan.');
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
        $mahasiswaList = $this->getMahasiswaQuery($dosen)->get();

        return view('dosen.penilaian', compact('dosen', 'mahasiswaList'));
    }

    public function simpanPenilaian(Request $request, $pengajuanId)
    {
        $request->validate([
            'skor_bimbingan'  => 'required|numeric|min:0|max:100',
            'skor_laporan'    => 'required|numeric|min:0|max:100',
            'skor_presentasi' => 'required|numeric|min:0|max:100',
        ]);

        $dosen = $this->getDosen();
        $$rataKampus = round(
            ($request->skor_bimbingan * 0.30) +
            ($request->skor_laporan * 0.40) +
            ($request->skor_presentasi * 0.30),
            2
        );

        $existing = DB::table('penilaian_pkl')->where('pengajuan_id', $pengajuanId)->first();
        $rataIndustri = $existing->rata_rata_industri ?? null;

        $nilaiAkhir = null;
        $huruf = null;
        $statusKelulusan = 'belum_lengkap';

        if ($rataIndustri !== null) {
            $nilaiAkhir = round(($rataIndustri * 0.6) + ($rataKampus * 0.4), 2);
            $huruf = $nilaiAkhir >= 81 ? 'A' : ($nilaiAkhir >= 76 ? 'A-' : ($nilaiAkhir >= 72 ? 'B+' : ($nilaiAkhir >= 68 ? 'B' : ($nilaiAkhir >= 64 ? 'B-' : ($nilaiAkhir >= 60 ? 'C+' : ($nilaiAkhir >= 56 ? 'C' : ($nilaiAkhir >= 41 ? 'D' : 'E')))))));
            $statusKelulusan = $nilaiAkhir >= 60 ? 'lulus' : 'tidak_lulus';
        }

        DB::table('penilaian_pkl')->updateOrInsert(
            ['pengajuan_id' => $pengajuanId],
            [
                'nip'              => $dosen->nip ?? null,
                'skor_bimbingan'   => $request->skor_bimbingan,
                'skor_laporan'     => $request->skor_laporan,
                'skor_presentasi'  => $request->skor_presentasi,
                'rata_rata_kampus' => $rataKampus,
                'nilai_akhir_angka'=> $nilaiAkhir,
                'nilai_akhir_huruf'=> $huruf,
                'status_kelulusan' => $statusKelulusan,
                'updated_at'       => now(),
                'created_at'       => $existing->created_at ?? now(),
            ]
        );

        return back()->with('success', 'Nilai Dosen Pembimbing (F6) berhasil disimpan dan disinkronkan ke Nilai Akhir.');
    }
}