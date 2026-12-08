<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KpsController extends Controller
{
    private function getKps()
    {
        return DB::table('dosen')->where('user_id', Auth::id())->first();
    }

   public function dashboard()
    {
        $kps = $this->getKps();

        $totalMahasiswa    = DB::table('mahasiswa')->count();
        $pklBerjalan       = DB::table('pengajuan_pkl')->whereIn('status_verifikasi', ['disetujui_admin', 'aktif_pkl'])->count();
        $menungguPenetapan = DB::table('pengajuan_pkl')->whereNull('dosbing_terpilih')->count();
        $pembimbingAktif   = DB::table('dosen')->count();
        $lulusCount        = DB::table('penilaian_pkl')->where('status_kelulusan', 'lulus')->count();
        $menungguNilai     = max(0, DB::table('pengajuan_pkl')->count() - $lulusCount);

        $stats = [
            'total_mahasiswa'    => $totalMahasiswa,
            'pkl_berjalan'       => $pklBerjalan,
            'menunggu_penetapan' => $menungguPenetapan,
            'pembimbing_aktif'   => $pembimbingAktif,
            'lulus'              => $lulusCount,
            'menunggu_nilai'     => $menungguNilai,
        ];

        $prodiStats = [
            ['kode' => 'TI',  'nama' => 'Teknik Informatika',             'total' => DB::table('mahasiswa')->where('prodi', 'TI')->count()],
            ['kode' => 'TMJ', 'nama' => 'Teknik Multimedia dan Jaringan', 'total' => DB::table('mahasiswa')->where('prodi', 'TMJ')->count()],
            ['kode' => 'TMD', 'nama' => 'Teknik Multimedia Digital',      'total' => DB::table('mahasiswa')->where('prodi', 'TMD')->count()],
            ['kode' => 'TRK', 'nama' => 'Rekayasa Keamanan Siber',        'total' => DB::table('mahasiswa')->where('prodi', 'TRK')->count()],
        ];

        return view('kps.dashboard', compact(
            'kps',
            'stats',
            'prodiStats',
            'totalMahasiswa',
            'pklBerjalan',
            'menungguPenetapan',
            'pembimbingAktif',
            'lulusCount',
            'menungguNilai'
        ));
    }

    public function penetapan()
    {
        $kps = $this->getKps();

        $pengajuanList = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen as d1', 'pengajuan_pkl.opsi_dosbing_1', '=', 'd1.nip')
            ->leftJoin('dosen as d2', 'pengajuan_pkl.opsi_dosbing_2', '=', 'd2.nip')
            ->leftJoin('dosen as d3', 'pengajuan_pkl.opsi_dosbing_3', '=', 'd3.nip')
            ->leftJoin('dosen as dt', 'pengajuan_pkl.dosbing_terpilih', '=', 'dt.nip')
            ->select(
                'pengajuan_pkl.*',
                'mahasiswa.nama_lengkap as nama_mahasiswa',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'instansi_mitra.nama_perusahaan',
                'd1.nama_lengkap as nama_dosbing_1',
                'd2.nama_lengkap as nama_dosbing_2',
                'd3.nama_lengkap as nama_dosbing_3',
                'dt.nama_lengkap as nama_dosbing_terpilih'
            )
            ->orderByDesc('pengajuan_pkl.created_at')
            ->get();

        $dosenList = DB::table('dosen')->orderBy('nama_lengkap')->get();

        return view('kps.penetapan', compact('kps', 'pengajuanList', 'dosenList'));
    }

    public function simpanPenetapan(Request $request, $id)
    {
        $request->validate(['dosbing_terpilih' => 'required|exists:dosen,nip']);

        $pengajuan = DB::table('pengajuan_pkl')->where('id', $id)->firstOrFail();

        if ($pengajuan->dosbing_terpilih !== $request->dosbing_terpilih) {
            if ($pengajuan->dosbing_terpilih) {
                DB::table('dosen')->where('nip', $pengajuan->dosbing_terpilih)->decrement('kuota_terpakai');
            }
            DB::table('dosen')->where('nip', $request->dosbing_terpilih)->increment('kuota_terpakai');
        }

        DB::table('pengajuan_pkl')->where('id', $id)->update([
            'dosbing_terpilih' => $request->dosbing_terpilih,
            'updated_at'       => now(),
        ]);

        return back()->with('success', 'Dosen Pembimbing berhasil ditetapkan oleh KPS.');
    }

    public function monitoring(Request $request)
    {
        $kps = $this->getKps();

        $query = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen', 'pengajuan_pkl.dosbing_terpilih', '=', 'dosen.nip')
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
            $kw = '%' . $request->individu . '%';
            $query->where(fn($q) => $q->where('mahasiswa.nama_lengkap', 'like', $kw)->orWhere('mahasiswa.nim', 'like', $kw));
        }

        $monitoringList = $query->orderBy('mahasiswa.kelas')->orderBy('mahasiswa.nim')->get();
        $daftarKelas = DB::table('mahasiswa')->distinct()->pluck('kelas');
        $daftarSemester = DB::table('mahasiswa')->distinct()->pluck('semester');

        return view('kps.monitoring', compact('kps', 'monitoringList', 'daftarKelas', 'daftarSemester'));
    }

    public function mahasiswa()
    {
        $kps = $this->getKps();
        $mahasiswaList = DB::table('mahasiswa')
            ->leftJoin('pengajuan_pkl', 'mahasiswa.nim', '=', 'pengajuan_pkl.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen', 'pengajuan_pkl.dosbing_terpilih', '=', 'dosen.nip')
            ->select(
                'mahasiswa.*',
                'instansi_mitra.nama_perusahaan',
                'dosen.nama_lengkap as nama_dosbing',
                'pengajuan_pkl.status_verifikasi'
            )
            ->orderBy('mahasiswa.nim')
            ->get();

        return view('kps.mahasiswa', compact('kps', 'mahasiswaList'));
    }

    public function laporan(Request $request)
    {
        return $this->monitoring($request);
    }
}