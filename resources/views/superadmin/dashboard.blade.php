@extends('layouts.superadmin')
@section('title', 'Dashboard Super Admin')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <h4 class="fw-bold mb-1" style="color: #0F172A;">Ringkasan Ekosistem SIM-PKL TIK</h4>
    <p class="text-muted small mb-0">Kontrol penuh akun pengguna, data master jurusan, serta status pelaksanaan PKL seluruh program studi.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="text-muted small mb-1">Total Akun</div>
            <div class="fs-4 fw-bold" style="color: #17365D;">{{ $stats['total_users'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="text-muted small mb-1">Mahasiswa</div>
            <div class="fs-4 fw-bold text-primary">{{ $stats['total_mahasiswa'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="text-muted small mb-1">Dosen Pembimbing</div>
            <div class="fs-4 fw-bold text-dark">{{ $stats['total_dosen'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="text-muted small mb-1">Instansi Mitra</div>
            <div class="fs-4 fw-bold text-dark">{{ $stats['total_instansi'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="text-muted small mb-1">PKL Aktif / Disetujui</div>
            <div class="fs-4 fw-bold text-success">{{ $stats['pkl_aktif'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="text-muted small mb-1">Menunggu Verifikasi</div>
            <div class="fs-4 fw-bold text-warning">{{ $stats['pkl_pending'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: #17365D;">Distribusi Hak Akses (Role)</h6>
                <a href="{{ route('superadmin.users') }}" class="small text-decoration-none">Kelola →</a>
            </div>
            <ul class="list-group list-group-flush small">
                @foreach($roleSummary as $r)
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span class="text-capitalize fw-semibold">{{ str_replace('_', ' ', $r->role) }}</span>
                    <span class="badge rounded-pill" style="background: #E8F1FA; color: #17365D;">{{ $r->total }} akun</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: #17365D;">Pengajuan PKL Terbaru Lintas Prodi</h6>
                <a href="{{ route('superadmin.monitoring') }}" class="small text-decoration-none">Lihat Semua →</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Instansi</th>
                            <th>Dosbing Tetap</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPengajuan as $item)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $item->nama_mahasiswa }}</div>
                                <small class="text-muted">{{ $item->nim }} • {{ $item->prodi }}</small>
                            </td>
                            <td>{{ $item->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $item->nama_dosbing ?? 'Belum ditetapkan' }}</td>
                            <td>
                                <span class="badge rounded-pill px-2 py-1 text-capitalize" style="background: #E8F1FA; color: #17365D;">
                                    {{ str_replace('_', ' ', $item->status_verifikasi) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection