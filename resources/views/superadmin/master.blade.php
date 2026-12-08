@extends('layouts.superadmin')
@section('title', 'Data Master PKL')

@section('content')
@php $tab = session('active_tab', 'dosen'); @endphp

<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <h4 class="fw-bold mb-1" style="color: #0F172A;">Pengelolaan Data Master PKL</h4>
    <p class="text-muted small mb-3">Kelola basis data Dosen Pembimbing, Mahasiswa, dan Instansi Mitra Industri.</p>

    <ul class="nav nav-pills gap-2">
        <li class="nav-item">
            <button class="nav-link rounded-3 fw-semibold {{ $tab === 'dosen' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-dosen">
                Dosen Pembimbing ({{ $dosenList->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link rounded-3 fw-semibold {{ $tab === 'mahasiswa' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-mahasiswa">
                Mahasiswa ({{ $mahasiswaList->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link rounded-3 fw-semibold {{ $tab === 'instansi' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-instansi">
                Instansi Mitra ({{ $instansiList->count() }})
            </button>
        </li>
    </ul>
</div>

<div class="tab-content">
    <div class="tab-pane fade {{ $tab === 'dosen' ? 'show active' : '' }}" id="tab-dosen">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold mb-3" style="color: #17365D;">Tambah Dosen Pembimbing</h6>
                    <form action="{{ route('superadmin.master.dosen.store') }}" method="POST">
                        @csrf
                        <div class="mb-2"><label class="small fw-bold">NIP</label><input type="text" name="nip" class="form-control rounded-3" required></div>
                        <div class="mb-2"><label class="small fw-bold">Nama Lengkap & Gelar</label><input type="text" name="nama_lengkap" class="form-control rounded-3" required></div>
                        <div class="mb-2"><label class="small fw-bold">Email PNJ</label><input type="email" name="email" class="form-control rounded-3" required></div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><label class="small fw-bold">Prodi</label><input type="text" name="prodi_homebase" value="TI" class="form-control rounded-3" required></div>
                            <div class="col-6"><label class="small fw-bold">Kuota</label><input type="number" name="kuota_maksimal" value="8" class="form-control rounded-3" required></div>
                        </div>
                        <button type="submit" class="btn text-white w-100 rounded-3 fw-semibold" style="background: #17365D;">Simpan Dosen</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="bg-white border rounded-4 p-4 shadow-sm table-responsive">
                    <table class="table align-middle small mb-0">
                        <thead class="table-light"><tr><th>NIP</th><th>Nama Dosen</th><th>Prodi</th><th>Kuota</th></tr></thead>
                        <tbody>
                            @foreach($dosenList as $d)
                            <tr>
                                <td>{{ $d->nip }}</td>
                                <td class="fw-bold">{{ $d->nama_lengkap }}</td>
                                <td>{{ $d->prodi_homebase }}</td>
                                <td>{{ $d->kuota_terpakai }} / {{ $d->kuota_maksimal }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'mahasiswa' ? 'show active' : '' }}" id="tab-mahasiswa">
        <div class="bg-white border rounded-4 p-4 shadow-sm table-responsive">
            <table class="table align-middle small mb-0">
                <thead class="table-light"><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Prodi & Kelas</th><th>Angkatan</th><th>No. HP</th></tr></thead>
                <tbody>
                    @foreach($mahasiswaList as $m)
                    <tr>
                        <td class="fw-semibold">{{ $m->nim }}</td>
                        <td class="fw-bold">{{ $m->nama_lengkap }}</td>
                        <td>{{ $m->prodi }} ({{ $m->kelas }})</td>
                        <td>{{ $m->angkatan }}</td>
                        <td>{{ $m->no_hp ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'instansi' ? 'show active' : '' }}" id="tab-instansi">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold mb-3" style="color: #17365D;">Tambah Instansi Mitra</h6>
                    <form action="{{ route('superadmin.master.instansi.store') }}" method="POST">
                        @csrf
                        <div class="mb-2"><label class="small fw-bold">Nama Perusahaan</label><input type="text" name="nama_perusahaan" class="form-control rounded-3" required></div>
                        <div class="mb-2"><label class="small fw-bold">Bidang Industri</label><input type="text" name="bidang_industri" class="form-control rounded-3" required></div>
                        <div class="mb-2"><label class="small fw-bold">Kontak HRD</label><input type="text" name="kontak_hrd" class="form-control rounded-3"></div>
                        <div class="mb-3"><label class="small fw-bold">Alamat</label><textarea name="alamat" rows="2" class="form-control rounded-3" required></textarea></div>
                        <button type="submit" class="btn text-white w-100 rounded-3 fw-semibold" style="background: #17365D;">Simpan Instansi</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="bg-white border rounded-4 p-4 shadow-sm table-responsive">
                    <table class="table align-middle small mb-0">
                        <thead class="table-light"><tr><th>Perusahaan</th><th>Bidang</th><th>Alamat</th></tr></thead>
                        <tbody>
                            @foreach($instansiList as $i)
                            <tr>
                                <td class="fw-bold">{{ $i->nama_perusahaan }}</td>
                                <td>{{ $i->bidang_industri }}</td>
                                <td>{{ $i->alamat }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection