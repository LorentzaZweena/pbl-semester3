<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'     => DB::table('users')->count(),
            'total_mahasiswa' => DB::table('mahasiswa')->count(),
            'total_dosen'     => DB::table('dosen')->count(),
            'total_instansi'  => DB::table('instansi_mitra')->count(),
            'pkl_aktif'       => DB::table('pengajuan_pkl')->whereIn('status_verifikasi', ['disetujui_admin', 'aktif_pkl'])->count(),
            'pkl_pending'     => DB::table('pengajuan_pkl')->where('status_verifikasi', 'pending')->count(),
        ];

        $roleSummary = DB::table('users')
            ->select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get();

        $recentPengajuan = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen', 'pengajuan_pkl.dosbing_terpilih', '=', 'dosen.nip')
            ->select(
                'pengajuan_pkl.*',
                'mahasiswa.nama_lengkap as nama_mahasiswa',
                'mahasiswa.prodi',
                'instansi_mitra.nama_perusahaan',
                'dosen.nama_lengkap as nama_dosbing'
            )
            ->orderByDesc('pengajuan_pkl.created_at')
            ->limit(6)
            ->get();

        return view('superadmin.dashboard', compact('stats', 'roleSummary', 'recentPengajuan'));
    }

    public function users(Request $request)
    {
        $query = DB::table('users')->orderByDesc('created_at');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('q')) {
            $query->where('email', 'like', '%' . $request->q . '%');
        }

        $users = $query->get();
        return view('superadmin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:super_admin,admin_prodi,kps,dosen,mahasiswa,pembimbing_industri',
        ]);

        DB::table('users')->insert([
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:super_admin,admin_prodi,kps,dosen,mahasiswa,pembimbing_industri',
        ]);

        DB::table('users')->where('id', $id)->update([
            'role'       => $request->role,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }

    public function deleteUser($id)
    {
        if (auth()->id() == $id) {
            return back()->withErrors(['Akun Super Admin yang sedang aktif tidak dapat dihapus.']);
        }

        DB::table('users')->where('id', $id)->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function master()
    {
        $mahasiswaList = DB::table('mahasiswa')->orderBy('nim')->get();
        $dosenList     = DB::table('dosen')->orderBy('nama_lengkap')->get();
        $instansiList  = DB::table('instansi_mitra')->orderBy('nama_perusahaan')->get();

        return view('superadmin.master', compact('mahasiswaList', 'dosenList', 'instansiList'));
    }

    public function storeInstansi(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'bidang_industri' => 'required|string|max:255',
            'alamat'          => 'required|string',
            'kontak_hrd'      => 'nullable|string|max:255',
        ]);

        DB::table('instansi_mitra')->insert([
            'nama_perusahaan' => $request->nama_perusahaan,
            'bidang_industri' => $request->bidang_industri,
            'alamat'          => $request->alamat,
            'kontak_hrd'      => $request->kontak_hrd,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return back()->with('active_tab', 'instansi')->with('success', 'Instansi mitra baru berhasil ditambahkan.');
    }

    public function storeDosen(Request $request)
    {
        $request->validate([
            'nip'            => 'required|string|unique:dosen,nip',
            'nama_lengkap'   => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'prodi_homebase' => 'required|string|max:50',
            'kuota_maksimal' => 'required|integer|min:1|max:30',
        ]);

        $userId = DB::table('users')->insertGetId([
            'email'      => $request->email,
            'password'   => Hash::make('password123'),
            'role'       => 'dosen',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('dosen')->insert([
            'nip'            => $request->nip,
            'user_id'        => $userId,
            'nama_lengkap'   => $request->nama_lengkap,
            'prodi_homebase' => $request->prodi_homebase,
            'kuota_maksimal' => $request->kuota_maksimal,
            'kuota_terpakai' => 0,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return back()->with('active_tab', 'dosen')->with('success', 'Data dosen pembimbing & akun berhasil dibuat (password default: password123).');
    }

    public function monitoring()
    {
        $pengajuanList = DB::table('pengajuan_pkl')
            ->join('mahasiswa', 'pengajuan_pkl.nim', '=', 'mahasiswa.nim')
            ->leftJoin('instansi_mitra', 'pengajuan_pkl.instansi_id', '=', 'instansi_mitra.id')
            ->leftJoin('dosen', 'pengajuan_pkl.dosbing_terpilih', '=', 'dosen.nip')
            ->select(
                'pengajuan_pkl.*',
                'mahasiswa.nama_lengkap as nama_mahasiswa',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'instansi_mitra.nama_perusahaan',
                'dosen.nama_lengkap as nama_dosbing'
            )
            ->orderByDesc('pengajuan_pkl.created_at')
            ->get();

        return view('superadmin.monitoring', compact('pengajuanList'));
    }
}