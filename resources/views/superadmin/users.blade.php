@extends('layouts.superadmin')
@section('title', 'Manajemen Pengguna & Role')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Manajemen Akun & Hak Akses (RBAC)</h4>
            <p class="text-muted small mb-0">Tambah akun baru, ubah role pengguna, atau nonaktifkan akses sistem.</p>
        </div>
        <button class="btn text-white fw-semibold rounded-3 px-4" style="background: #17365D;" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Akun Baru
        </button>
    </div>
</div>

<div class="bg-white border rounded-4 p-3 shadow-sm mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-3" placeholder="Cari berdasarkan email...">
        </div>
        <div class="col-md-4">
            <select name="role" class="form-select rounded-3">
                <option value="">-- Semua Role --</option>
                @foreach(['super_admin','admin_prodi','kps','dosen','mahasiswa','pembimbing_industri'] as $r)
                    <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ strtoupper(str_replace('_', ' ', $r)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn text-white fw-semibold rounded-3 w-100" style="background: #17365D;">Filter</button>
            <a href="{{ route('superadmin.users') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
        </div>
    </form>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Email Akun</th>
                    <th>Role Saat Ini</th>
                    <th>Ubah Role</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>#{{ $u->id }}</td>
                    <td class="fw-semibold">{{ $u->email }}</td>
                    <td>
                        <span class="badge rounded-pill px-3 py-1 text-uppercase" style="background: #E8F1FA; color: #17365D;">
                            {{ str_replace('_', ' ', $u->role) }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('superadmin.users.role', $u->id) }}" method="POST" class="d-inline-flex gap-2">
                            @csrf
                            <select name="role" class="form-select form-select-sm rounded-3" style="width: 190px;">
                                @foreach(['super_admin','admin_prodi','kps','dosen','mahasiswa','pembimbing_industri'] as $r)
                                    <option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>{{ str_replace('_', ' ', $r) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-3">Simpan</button>
                        </form>
                    </td>
                    <td class="text-end">
                        @if(auth()->id() !== $u->id)
                        <form action="{{ route('superadmin.users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->email }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3"><i class="bi bi-trash"></i></button>
                        </form>
                        @else
                            <span class="text-muted fst-italic">Akun Aktif</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahUser" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('superadmin.users.store') }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Email PNJ / Instansi</label>
                    <input type="email" name="email" class="form-control rounded-3" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Password Awal</label>
                    <input type="password" name="password" class="form-control rounded-3" value="password123" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small">Role Akses</label>
                    <select name="role" class="form-select rounded-3" required>
                        <option value="admin_prodi">Admin Prodi</option>
                        <option value="kps">Koordinator Program Studi (KPS)</option>
                        <option value="dosen">Dosen Pembimbing</option>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="pembimbing_industri">Pembimbing Industri</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white rounded-3 px-4" style="background: #17365D;">Buat Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection