<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembimbingIndustriController extends Controller
{
    private function getMentor()
    {
        return DB::table('pembimbing_industri')
            ->join('instansi_mitra', 'pembimbing_industri.instansi_id', '=', 'instansi_mitra.id')
            ->select('pembimbing_industri.*', 'instansi_mitra.nama_perusahaan')
            ->where('pembimbing_industri.user_id', Auth::id())
            ->first();
    }

    private function getMahasiswaQuery($mentor)
    {
        $query = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('penilaian_pkl', 'pengajuan_pkl.id', '=', 'penilaian_pkl.pengajuan_id')
            ->select(
                'pengajuan_pkl.id as pengajuan_id',
                'pengajuan_pkl.tanggal_mulai',
                'pengajuan_pkl.tanggal_selesai',
                'mahasiswa.nim',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'penilaian_pkl.skor_softskill',
                'penilaian_pkl.skor_hardskill',
                'penilaian_pkl.rata_rata_industri'
            );

        if ($mentor) {
            $query->where('pengajuan_pkl.instansi_id', $mentor->instansi_id);
        }

        return $query;
    }

    public function dashboard()
    {
        $mentor = $this->getMentor();
        $mahasiswaList = $this->getMahasiswaQuery($mentor)->get();
        $pengajuanIds = $mahasiswaList->pluck('pengajuan_id');

        $stats = [
            'mahasiswa'     => $mahasiswaList->count(),
            'req_pending'   => DB::table('user_requirements')->whereIn('pengajuan_id', $pengajuanIds)->where('status_validasi_industri', 'pending')->count(),
            'log_pending'   => DB::table('logbook_harian')->whereIn('pengajuan_id', $pengajuanIds)->where('status_validasi', 'menunggu')->count(),
            'sudah_dinilai' => $mahasiswaList->whereNotNull('rata_rata_industri')->count(),
        ];

        return view('industri.dashboard', compact('mentor', 'mahasiswaList', 'stats'));
    }

    public function requirements()
    {
        $mentor = $this->getMentor();
        $pengajuanIds = $this->getMahasiswaQuery($mentor)->pluck('pengajuan_id');

        $requirements = DB::table('user_requirements')
            ->join('pengajuan_pkl', 'user_requirements.pengajuan_id', '=', 'pengajuan_pkl.id')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->select('user_requirements.*', 'mahasiswa.nim', 'mahasiswa.nama_lengkap')
            ->whereIn('user_requirements.pengajuan_id', $pengajuanIds)
            ->orderByDesc('user_requirements.created_at')
            ->get();

        return view('industri.requirements', compact('mentor', 'requirements'));
    }

    public function validasiRequirement(Request $request, $id)
    {
        $request->validate(['status_validasi_industri' => 'required|in:valid,revisi']);

        DB::table('user_requirements')->where('id', $id)->update([
            'status_validasi_industri' => $request->status_validasi_industri,
            'tanggal_validasi'         => now(),
            'updated_at'               => now(),
        ]);

        return back()->with('success', 'Status validasi User Requirement (F2) berhasil diperbarui.');
    }

    public function logbook()
    {
        $mentor = $this->getMentor();
        $pengajuanIds = $this->getMahasiswaQuery($mentor)->pluck('pengajuan_id');

        $logbooks = DB::table('logbook_harian')
            ->join('pengajuan_pkl', 'logbook_harian.pengajuan_id', '=', 'pengajuan_pkl.id')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->select('logbook_harian.*', 'mahasiswa.nim', 'mahasiswa.nama_lengkap')
            ->whereIn('logbook_harian.pengajuan_id', $pengajuanIds)
            ->orderByDesc('logbook_harian.tanggal')
            ->get();

        return view('industri.logbook', compact('mentor', 'logbooks'));
    }

    public function validasiLogbook(Request $request, $id)
    {
        $request->validate(['status_validasi' => 'required|in:disetujui,ditolak']);

        DB::table('logbook_harian')->where('id', $id)->update([
            'status_validasi' => $request->status_validasi,
            'updated_at'      => now(),
        ]);

        return back()->with('success', 'Status validasi logbook harian (F3) berhasil disimpan.');
    }

    public function penilaian()
    {
        $pembimbing = $this->getMentor();

        $mahasiswaList = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('penilaian_pkl', 'pengajuan_pkl.id', '=', 'penilaian_pkl.pengajuan_id')
            ->select(
                'pengajuan_pkl.id as pengajuan_id',
                'mahasiswa.nim',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'penilaian_pkl.skor_softskill',
                'penilaian_pkl.skor_hardskill',
                'penilaian_pkl.rata_rata_industri'
            )
            ->where('pengajuan_pkl.instansi_id', $pembimbing->instansi_id)
            ->whereIn('pengajuan_pkl.status_verifikasi', ['disetujui_admin', 'aktif_pkl'])
            ->get()
            ->map(function ($mhs) {
                $mhs->sesi_terpenuhi = DB::table('logbook_harian')
                    ->where('pengajuan_id', $mhs->pengajuan_id)
                    ->where('tujuan_pembimbing', 'industri')
                    ->where('status_validasi', 'disetujui')
                    ->count();
                $mhs->syarat_sesi = 10;
                $mhs->bisa_dinilai = $mhs->sesi_terpenuhi >= 10;
                return $mhs;
            });

        return view('industri.penilaian', compact('pembimbing', 'mahasiswaList'));
    }

    public function simpanPenilaian(Request $request, $pengajuanId)
    {
        $sesiIndustri = DB::table('logbook_harian')
            ->where('pengajuan_id', $pengajuanId)
            ->where('tujuan_pembimbing', 'industri')
            ->where('status_validasi', 'disetujui')
            ->count();

        if ($sesiIndustri < 10) {
            return back()->withErrors([
                "Penilaian terkunci: mahasiswa baru menyelesaikan {$sesiIndustri} dari minimal 10 sesi pertemuan industri."
            ]);
        }

        $request->validate([
            'skor_softskill' => 'required|numeric|min:0|max:100',
            'skor_hardskill' => 'required|numeric|min:0|max:100',
        ]);

        $mentor = $this->getMentor();
        $rataIndustri = round(($request->skor_softskill + $request->skor_hardskill) / 2, 2);

        $existing = DB::table('penilaian_pkl')->where('pengajuan_id', $pengajuanId)->first();
        $rataKampus = $existing->rata_rata_kampus ?? null;

        $nilaiAkhir = null;
        $huruf = null;
        $statusKelulusan = 'belum_lengkap';

        if ($rataKampus !== null) {
            $nilaiAkhir = round(($rataIndustri * 0.6) + ($rataKampus * 0.4), 2);
            $huruf = $nilaiAkhir >= 81 ? 'A' : ($nilaiAkhir >= 76 ? 'A-' : ($nilaiAkhir >= 72 ? 'B+' : ($nilaiAkhir >= 68 ? 'B' : ($nilaiAkhir >= 64 ? 'B-' : ($nilaiAkhir >= 60 ? 'C+' : ($nilaiAkhir >= 56 ? 'C' : ($nilaiAkhir >= 41 ? 'D' : 'E')))))));
            $statusKelulusan = $nilaiAkhir >= 60 ? 'lulus' : 'tidak_lulus';
        }

        DB::table('penilaian_pkl')->updateOrInsert(
            ['pengajuan_id' => $pengajuanId],
            [
                'pembimbing_industri_id' => $mentor->id ?? null,
                'skor_softskill'         => $request->skor_softskill,
                'skor_hardskill'         => $request->skor_hardskill,
                'rata_rata_industri'     => $rataIndustri,
                'nilai_akhir_angka'      => $nilaiAkhir,
                'nilai_akhir_huruf'      => $huruf,
                'status_kelulusan'       => $statusKelulusan,
                'updated_at'             => now(),
                'created_at'             => $existing->created_at ?? now(),
            ]
        );

        return back()->with('success', 'Nilai Pembimbing Industri (F5) berhasil disimpan dan disinkronkan ke Nilai Akhir.');
    }
}