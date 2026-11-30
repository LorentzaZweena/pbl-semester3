@extends('layouts.kps')
@section('title', 'Dashboard KPS')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="text-uppercase fw-bold small mb-1" style="color: var(--blue); letter-spacing: 0.5px;">Panel Pimpinan Program Studi</div>
        <h4 class="fw-bold mb-1" style="color: #0F172A;">Selamat Datang di Aplikasi SIM-PKL!</h4>
        <p class="text-muted small mb-0">Ringkasan pelaksanaan Praktik Kerja Lapangan seluruh program studi Jurusan TIK.</p>
    </div>
    <a href="{{ route('kps.nilai') }}" class="btn btn-sm text-white fw-semibold px-3 py-2 rounded-3" style="background: var(--navy);">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Rekap Nilai Akhir
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="bg-white border rounded-4 p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-muted">Total Mahasiswa</span>
                <span class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #E8F1FA; color: var(--navy);">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <h2 class="fw-bold mb-1" style="color: #0F172A;">{{ $stats['total_mahasiswa'] }}</h2>
            <small class="text-muted" style="font-size: 0.76rem;">Tahun akademik 2026/2027</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="bg-white border rounded-4 p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-muted">PKL Berjalan</span>
                <span class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #E5F4EA; color: #278052;">
                    <i class="bi bi-briefcase-fill"></i>
                </span>
            </div>
            <h2 class="fw-bold mb-1" style="color: #278052;">{{ $stats['pkl_berjalan'] }}</h2>
            <small class="text-muted" style="font-size: 0.76rem;">Seluruh program studi</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="bg-white border rounded-4 p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-muted">Menunggu Penetapan</span>
                <span class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #FFF2D7; color: #A86D12;">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
            <h2 class="fw-bold mb-1" style="color: #A86D12;">{{ $stats['menunggu_penetapan'] }}</h2>
            <small class="text-muted" style="font-size: 0.76rem;">Belum memiliki dosbing</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="bg-white border rounded-4 p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-muted">Pembimbing Aktif</span>
                <span class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #EEF2FF; color: #4338CA;">
                    <i class="bi bi-person-workspace"></i>
                </span>
            </div>
            <h2 class="fw-bold mb-1" style="color: #4338CA;">{{ $stats['pembimbing_aktif'] }}</h2>
            <small class="text-muted" style="font-size: 0.76rem;">Dosen Pembimbing TIK</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Ringkasan per Program Studi</h5>
                    <small class="text-muted">Distribusi mahasiswa peserta PKL berdasarkan prodi di Jurusan TIK</small>
                </div>
                <span class="badge bg-light text-dark border">4 Prodi</span>
            </div>

            <div class="d-flex flex-column gap-3 mt-3">
                @foreach($prodiSummary as $prodi)
                <div class="p-3 rounded-3 border" style="background: #F8FAFC;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="fw-bold small text-dark">{{ $prodi['nama'] }}</span>
                            <span class="badge bg-white text-muted border ms-1" style="font-size: 0.7rem;">{{ $prodi['kode'] }}</span>
                        </div>
                        <span class="small fw-semibold text-muted">{{ $prodi['jumlah'] }} mahasiswa ({{ $prodi['persen'] }}%)</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 9px; background-color: #E2E8F0;">
                        <div class="progress-bar rounded-pill"
                             role="progressbar"
                             style="width: {{ $prodi['persen'] }}%; background-color: #164E33;"
                             aria-valuenow="{{ $prodi['persen'] }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-4">
        <div class="bg-white border rounded-4 p-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0">Penetapan Pembimbing</h5>
                @if($stats['menunggu_penetapan'] > 0)
                    <span class="badge rounded-pill px-3 py-1" style="background: #FCE9E8; color: #B94141; font-size: 0.75rem;">
                        <i class="bi bi-exclamation-circle me-1"></i> Perlu tindakan ({{ $stats['menunggu_penetapan'] }})
                    </span>
                @else
                    <span class="badge rounded-pill px-3 py-1" style="background: #E5F4EA; color: #278052; font-size: 0.75rem;">
                        <i class="bi bi-check-circle me-1"></i> Semua Terplot
                    </span>
                @endif
            </div>
            <p class="text-muted small mb-4">
                @if($stats['menunggu_penetapan'] > 0)
                    Terdapat <strong>{{ $stats['menunggu_penetapan'] }} pengajuan mahasiswa</strong> yang belum memiliki dosen pembimbing kampus tetap.
                @else
                    Seluruh pengajuan PKL yang masuk sudah memiliki dosen pembimbing kampus.
                @endif
            </p>
            <div class="d-grid">
                <a href="{{ route('kps.penetapan') }}" class="btn text-white fw-semibold py-2 rounded-3" style="background: #2D3E56;">
                    <i class="bi bi-person-plus-fill me-1"></i> Buka Penetapan Pembimbing
                </a>
            </div>
        </div>

        <div class="bg-white border rounded-4 p-4 shadow-sm flex-grow-1">
            <h5 class="fw-bold mb-1">Status Penilaian & Kelulusan</h5>
            <p class="text-muted small mb-3">Rekapitulasi nilai akhir (60% Industri + 40% Kampus)</p>

            <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                <span class="text-muted">Mahasiswa Lulus PKL</span>
                <span class="fw-bold text-success">{{ $stats['lulus'] }} mahasiswa</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                <span class="text-muted">Menunggu Kelengkapan Nilai</span>
                <span class="fw-bold text-warning">{{ $stats['belum_lengkap'] }} mahasiswa</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 small">
                <span class="text-muted">Total Kuota Bimbingan Tersedia</span>
                <span class="fw-bold" style="color: var(--navy);">{{ $stats['sisa_kuota'] }} slot</span>
            </div>
        </div>
    </div>
</div>
@endsection