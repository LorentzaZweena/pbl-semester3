<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogbookController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('mahasiswa')->where('user_id', Auth::id())->firstOrFail();

        $pengajuan = DB::table('pengajuan_pkl')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen', 'pengajuan_pkl.dosbing_terpilih', '=', 'dosen.nip')
            ->select(
                'pengajuan_pkl.*',
                'instansi_mitra.nama_perusahaan',
                'dosen.nama_lengkap as nama_dosbing'
            )
            ->where('pengajuan_pkl.nim', $mahasiswa->nim)
            ->orderByDesc('pengajuan_pkl.created_at')
            ->first();

        $logbookIndustri  = collect();
        $logbookKampus    = collect();
        $nextSesiIndustri = 1;
        $nextSesiKampus   = 1;

        if ($pengajuan) {
            $logbookIndustri = DB::table('logbook_harian')
                ->where('pengajuan_id', $pengajuan->id)
                ->where('tujuan_pembimbing', 'industri')
                ->orderBy('minggu_ke', 'asc')
                ->get();

            $logbookKampus = DB::table('logbook_harian')
                ->where('pengajuan_id', $pengajuan->id)
                ->where('tujuan_pembimbing', 'kampus')
                ->orderBy('minggu_ke', 'asc')
                ->get();

            $nextSesiIndustri = ($logbookIndustri->max('minggu_ke') ?? 0) + 1;
            $nextSesiKampus   = ($logbookKampus->max('minggu_ke') ?? 0) + 1;
        }

        return view('mahasiswa.logbook', compact(
            'mahasiswa',
            'pengajuan',
            'logbookIndustri',
            'logbookKampus',
            'nextSesiIndustri',
            'nextSesiKampus'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pengajuan_id'        => 'required|exists:pengajuan_pkl,id',
            'tujuan_pembimbing'   => 'required|in:industri,kampus',
            'sesi_ke'             => 'required|integer|min:1',
            'tanggal'             => 'required|date',
            'deskripsi_aktivitas' => 'required|string|min:10',
            'kendala_solusi'      => 'nullable|string',
        ]);

        $pengajuan = DB::table('pengajuan_pkl')->where('id', $request->pengajuan_id)->first();

        $uraian = $request->deskripsi_aktivitas;
        if ($request->filled('kendala_solusi')) {
            $uraian .= "\n\nCatatan / Kendala: " . $request->kendala_solusi;
        }

        DB::table('logbook_harian')->insert([
            'pengajuan_id'             => $request->pengajuan_id,
            'tujuan_pembimbing'        => $request->tujuan_pembimbing,
            'nip'                      => $request->tujuan_pembimbing === 'kampus' ? ($pengajuan->dosbing_terpilih ?? null) : null,
            'tanggal'                  => $request->tanggal,
            'minggu_ke'                => $request->sesi_ke,
            'uraian_kegiatan'          => $uraian,
            'status_validasi'          => 'menunggu',
            'status_persetujuan_dosen' => 'menunggu',
            'created_at'               => now(),
            'updated_at'               => now(),
        ]);

        $label = $request->tujuan_pembimbing === 'industri' ? 'Pembimbing Industri' : 'Dosen Pembimbing Kampus';

        return back()
            ->with('active_tab', $request->tujuan_pembimbing)
            ->with('success', "Logbook sesi pertemuan berhasil dikirim ke {$label}.");
    }
}