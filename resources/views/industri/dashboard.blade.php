@extends('layouts.industri')
@section('title', 'Dashboard Pembimbing Industri')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Dashboard Pembimbing Industri</h4>
    <p class="text-muted small mb-0">Pantau aktivitas magang harian, validasi spesifikasi proyek, dan input nilai PKL mahasiswa.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3">
            <div class="small text-muted fw-semibold mb-1">Mahasiswa Magang</div>
            <h3 class="fw-bold mb-0" style="color: var(--navy);">{{ $stats['mahasiswa'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Aktif di instansi Anda</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3">
            <div class="small text-muted fw-semibold mb-1">User Req (F2) Pending</div>
            <h3 class="fw-bold mb-0" style="color: #A86D12;">{{ $stats['req_pending'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Menunggu validasi</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3">
            <div class="small text-muted fw-semibold mb-1">Logbook (F3) Pending</div>
            <h3 class="fw-bold mb-0" style="color: #B94141;">{{ $stats['log_pending'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Belum diparaf/validasi</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3">
            <div class="small text-muted fw-semibold mb-1">Sudah Dinilai (F5)</div>
            <h3 class="fw-bold mb-0" style="color: #278052;">{{ $stats['sudah_dinilai'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Dari {{ $stats['mahasiswa'] }} mahasiswa</small>
        </div>
    </div>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <h5 class="fw-bold mb-3">Daftar Mahasiswa Bimbingan Industri</h5>
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Prodi & Kelas</th>
                    <th>Periode Magang</th>
                    <th>Nilai Industri (F5)</th>
                    <th class="text-end">Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaList as $m)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $m->nama_lengkap }}</div>
                        <span class="text-muted">{{ $m->nim }}</span>
                    </td>
                    <td>{{ $m->prodi }} • {{ $m->kelas }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($m->tanggal_mulai)->format('d/m/Y') }} –
                        {{ \Carbon\Carbon::parse($m->tanggal_selesai)->format('d/m/Y') }}
                    </td>
                    <td>
                        @if($m->rata_rata_industri)
                            <span class="badge rounded-pill px-3 py-2" style="background: #E5F4EA; color: #278052;">
                                {{ number_format($m->rata_rata_industri, 1) }}
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-2" style="background: #FFF2D7; color: #A86D12;">Belum Dinilai</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('industri.logbook') }}" class="btn btn-sm btn-outline-primary rounded-3">Logbook</a>
                        <a href="{{ route('industri.penilaian') }}" class="btn btn-sm text-white rounded-3" style="background: var(--navy);">Input Nilai</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada mahasiswa PKL yang terdaftar pada instansi Anda.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection