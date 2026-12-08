<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class PengajuanPklController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('mahasiswa')->where('user_id', Auth::id())->first();
        $dosenList = DB::table('dosen')->orderBy('nama_lengkap', 'asc')->get();
        $instansiList = DB::table('instansi_mitra')->orderBy('nama_perusahaan', 'asc')->get();

        $pengajuan = null;
        if ($mahasiswa) {
            $pengajuan = DB::table('pengajuan_pkl')
                ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
                ->select(
                    'pengajuan_pkl.*',
                    'instansi_mitra.nama_perusahaan',
                    'instansi_mitra.bidang_industri',
                    'instansi_mitra.alamat'
                )
                ->where('pengajuan_pkl.nim', $mahasiswa->nim)
                ->orderByDesc('pengajuan_pkl.created_at')
                ->first();
        }

        return view('mahasiswa.pengajuan', compact('mahasiswa', 'dosenList', 'instansiList', 'pengajuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan'       => 'required|string|max:255',
            'bidang_industri'       => 'required|string|max:255',
            'alamat_perusahaan'     => 'required|string',
            'tanggal_mulai'         => 'required|date',
            'tanggal_selesai'       => 'required|date|after:tanggal_mulai',
            'file_bukti_keterimaan' => 'required|mimes:pdf|max:2048',
            'opsi_dosbing_1'        => 'required|exists:dosen,nip',
            'opsi_dosbing_2'        => 'required|exists:dosen,nip|different:opsi_dosbing_1',
            'opsi_dosbing_3'        => 'required|exists:dosen,nip|different:opsi_dosbing_1|different:opsi_dosbing_2',
        ]);

        $mahasiswa = Auth::user()->mahasiswa;

        $instansi = DB::table('instansi_mitra')
            ->where('nama_perusahaan', $request->nama_perusahaan)
            ->first();

        if (!$instansi) {
            $instansiId = DB::table('instansi_mitra')->insertGetId([
                'nama_perusahaan' => $request->nama_perusahaan,
                'alamat'          => $request->alamat_perusahaan,
                'bidang_industri' => $request->bidang_industri,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } else {
            $instansiId = $instansi->id;
        }

        $filePath = $request->file('file_bukti_keterimaan')->store('bukti_keterimaan', 'public');
        DB::table('pengajuan_pkl')->insert([
            'nim'                   => $mahasiswa->nim,
            'instansi_id'           => $instansiId,
            'opsi_dosbing_1'        => $request->opsi_dosbing_1,
            'opsi_dosbing_2'        => $request->opsi_dosbing_2,
            'opsi_dosbing_3'        => $request->opsi_dosbing_3,
            'file_bukti_keterimaan' => $filePath,
            'tanggal_mulai'         => $request->tanggal_mulai,
            'tanggal_selesai'       => $request->tanggal_selesai,
            'status_verifikasi'     => 'pending',
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);

        return redirect()->route('mahasiswa.pengajuan')->with('success', 'Pengajuan PKL berhasil dikirim dan sedang menunggu verifikasi Admin Prodi.');
    }

    public function direktori()
    {
        $dosenList = DB::table('dosen')
            ->orderBy('nama_lengkap')
            ->get();

        $instansiList = DB::table('instansi_mitra')
            ->orderBy('nama_perusahaan')
            ->get();

        $bidangList = DB::table('instansi_mitra')
            ->whereNotNull('bidang_industri')
            ->distinct()
            ->pluck('bidang_industri');

        return view('mahasiswa.direktori', compact('dosenList', 'instansiList', 'bidangList'));
    }

    public function storeSuratPengantar(Request $request)
    {
        $request->validate([
            'nama_perusahaan'   => 'required|string|max:255',
            'bidang_industri'   => 'required|string|max:255',
            'alamat_perusahaan' => 'required|string',
            'kontak_hrd'        => 'required|string|max:100',
            'tanggal_mulai'     => [
                'required',
                'date',
                'after_or_equal:today',
                function ($attribute, $value, $fail) {
                    if (\Carbon\Carbon::parse($value)->isSunday()) {
                        $fail('Tanggal mulai magang tidak boleh jatuh pada hari Minggu.');
                    }
                },
            ],
            'tanggal_selesai'   => [
                'required',
                'date',
                'after:tanggal_mulai',
                function ($attribute, $value, $fail) use ($request) {
                    $start = \Carbon\Carbon::parse($request->tanggal_mulai);
                    $end = \Carbon\Carbon::parse($value);
                    if ($end->isSunday()) {
                        $fail('Tanggal selesai magang tidak boleh jatuh pada hari Minggu.');
                    }
                    if ($start->diffInDays($end) < 28) {
                        $fail('Durasi pelaksanaan PKL minimal 28 hari kalender (4 minggu).');
                    }
                },
            ],
        ], [
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.after'        => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $mahasiswa = DB::table('mahasiswa')->where('user_id', Auth::id())->firstOrFail();
        $instansiId = DB::table('instansi_mitra')->insertGetId([
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat'          => $request->alamat_perusahaan,
            'bidang_industri' => $request->bidang_industri,
            'kontak_hrd'      => $request->kontak_hrd,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $defaultDosen = DB::table('dosen')->limit(3)->pluck('nip');

        DB::table('pengajuan_pkl')->insert([
            'nim'                    => $mahasiswa->nim,
            'instansi_id'            => $instansiId,
            'opsi_dosbing_1'         => $defaultDosen[0],
            'opsi_dosbing_2'         => $defaultDosen[1] ?? $defaultDosen[0],
            'opsi_dosbing_3'         => $defaultDosen[2] ?? $defaultDosen[0],
            'tanggal_mulai'          => $request->tanggal_mulai,
            'tanggal_selesai'        => $request->tanggal_selesai,
            'status_verifikasi'      => 'pending',
            'status_surat_pengantar' => 'menunggu_terbit',
            'created_at'             => now(),
            'updated_at'             => now(),
        ]);

        return back()->with('success', 'Permohonan Surat Pengantar berhasil dikirim! Silakan lanjutkan unggah Bukti Penerimaan (LoA) setelah mendapat balasan perusahaan.');
    }

public function storePengajuan(Request $request)
{
    $hasCachedFile = session()->has('cached_loa.path')
        && \Illuminate\Support\Facades\Storage::disk('public')->exists(session('cached_loa.path'));

    $request->validate([
        'pengajuan_id'          => 'required|exists:pengajuan_pkl,id',
        'file_bukti_keterimaan' => ($hasCachedFile ? 'nullable' : 'required') . '|file|mimetypes:application/pdf|mimes:pdf|max:2048',
        'opsi_dosbing_1'        => 'required|exists:dosen,nip',
        'opsi_dosbing_2'        => 'required|exists:dosen,nip|different:opsi_dosbing_1',
        'opsi_dosbing_3'        => 'required|exists:dosen,nip|different:opsi_dosbing_1|different:opsi_dosbing_2',
    ], [
        'file_bukti_keterimaan.required'  => 'Bukti penerimaan perusahaan (PDF) wajib diunggah.',
        'file_bukti_keterimaan.mimetypes' => 'File bukti penerimaan wajib berformat PDF asli.',
        'file_bukti_keterimaan.max'       => 'Ukuran file bukti penerimaan maksimal 2 MB.',
        'opsi_dosbing_2.different'        => 'Usulan Dosen Pembimbing 2 harus berbeda dari Dosen 1.',
        'opsi_dosbing_3.different'        => 'Usulan Dosen Pembimbing 3 harus berbeda dari Dosen 1 dan 2.',
    ]);

    if ($request->hasFile('file_bukti_keterimaan')) {
        $finalPath = $request->file('file_bukti_keterimaan')->store('bukti_keterimaan', 'public');
    } else {
        $cachedPath = session('cached_loa.path');
        $finalPath = 'bukti_keterimaan/' . basename($cachedPath);
        \Illuminate\Support\Facades\Storage::disk('public')->move($cachedPath, $finalPath);
    }

    session()->forget('cached_loa');

    DB::table('pengajuan_pkl')->where('id', $request->pengajuan_id)->update([
        'file_bukti_keterimaan' => $finalPath,
        'opsi_dosbing_1'        => $request->opsi_dosbing_1,
        'opsi_dosbing_2'        => $request->opsi_dosbing_2,
        'opsi_dosbing_3'        => $request->opsi_dosbing_3,
        'status_verifikasi'     => 'pending',
        'updated_at'            => now(),
    ]);

    return redirect()->route('mahasiswa.pengajuan')
        ->with('success', 'Bukti Penerimaan (LoA) dan pilihan dosen berhasil dikirim ke Admin Prodi.');
}

public function cacheFileLoA(Request $request)
{
    $request->validate([
        'file_bukti_keterimaan' => 'required|file|mimetypes:application/pdf|mimes:pdf|max:2048',
    ]);

    if (session()->has('cached_loa.path')) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete(session('cached_loa.path'));
    }

    $file = $request->file('file_bukti_keterimaan');
    $tempPath = $file->store('temp_loa', 'public');

    session([
        'cached_loa' => [
            'path'          => $tempPath,
            'original_name' => $file->getClientOriginalName(),
        ]
    ]);

    return response()->json(['success' => true]);
}
}
