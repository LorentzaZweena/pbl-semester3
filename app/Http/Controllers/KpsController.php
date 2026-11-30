<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KpsController extends Controller
{
    public function dashboard()
    {
        $totalMahasiswa = DB::table('mahasiswa')->count();
        $baseTotal = max($totalMahasiswa, 1);

        $daftarProdi = [
            ['kode' => 'TI',  'nama' => 'Teknik Informatika'],
            ['kode' => 'TMJ', 'nama' => 'Teknik Multimedia dan Jaringan'],
            ['kode' => 'TMD', 'nama' => 'Teknik Multimedia Digital'],
            ['kode' => 'TRK', 'nama' => 'Rekayasa Keamanan Siber'],
        ];

        $prodiSummary = collect($daftarProdi)->map(function ($p) use ($baseTotal) {
            $jumlah = DB::table('mahasiswa')->where('prodi', $p['kode'])->count();
            return [
                'kode'   => $p['kode'],
                'nama'   => $p['nama'],
                'jumlah' => $jumlah,
                'persen' => round(($jumlah / $baseTotal) * 100),
            ];
        });

        $stats = [
            'total_mahasiswa'    => $totalMahasiswa,
            'pkl_berjalan'       => DB::table('pengajuan_pkl')->whereIn('status_verifikasi', ['disetujui_admin', 'aktif_pkl'])->count(),
            'menunggu_penetapan' => DB::table('pengajuan_pkl')->whereNull('dosbing_terpilih')->where('status_verifikasi', '!=', 'ditolak')->count(),
            'pembimbing_aktif'   => DB::table('dosen')->count(),
            'lulus'              => DB::table('penilaian_pkl')->where('status_kelulusan', 'lulus')->count(),
            'belum_lengkap'      => DB::table('penilaian_pkl')->where('status_kelulusan', 'belum_lengkap')->count(),
            'sisa_kuota'         => DB::table('dosen')->sum(DB::raw('kuota_maksimal - kuota_terpakai')),
        ];

        return view('kps.dashboard', compact('stats', 'prodiSummary'));
    }

    public function penetapan()
    {
        $pengajuanList = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen as d1', 'pengajuan_pkl.opsi_dosbing_1', '=', 'd1.nip')
            ->leftJoin('dosen as dt', 'pengajuan_pkl.dosbing_terpilih', '=', 'dt.nip')
            ->select(
                'pengajuan_pkl.*',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'instansi_mitra.nama_perusahaan',
                'd1.nama_lengkap as nama_dosbing_1',
                'dt.nama_lengkap as nama_dosbing_terpilih'
            )
            ->orderByDesc('pengajuan_pkl.created_at')
            ->get();

        $dosenList = DB::table('dosen')->orderBy('nama_lengkap')->get();

        return view('admin.pengajuan', compact('pengajuanList', 'dosenList'));
    }

    public function monitoring()
    {
        $dataMonitoring = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('penilaian_pkl', 'pengajuan_pkl.id', '=', 'penilaian_pkl.pengajuan_id')
            ->select(
                'mahasiswa.nim',
                'mahasiswa.nama_lengkap',
                'mahasiswa.prodi',
                'instansi_mitra.nama_perusahaan',
                'pengajuan_pkl.status_verifikasi',
                'penilaian_pkl.rata_rata_industri',
                'penilaian_pkl.rata_rata_kampus',
                'penilaian_pkl.nilai_akhir_angka',
                'penilaian_pkl.nilai_akhir_huruf',
                'penilaian_pkl.status_kelulusan'
            )
            ->orderBy('mahasiswa.nim')
            ->get();

        return view('admin.monitoring', compact('dataMonitoring'));
    }
}