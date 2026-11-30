<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard KPS') - SIM-PKL TIK PNJ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kps.css') }}">
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="fw-bold lh-sm" style="font-size: 0.95rem;">Sistem Informasi<br>Magang TIK</div>
            <small style="font-size: 0.68rem; opacity: 0.72;">Bersama membangun masa depan.</small>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a href="{{ route('kps.dashboard') }}" class="nav-link-custom {{ request()->routeIs('kps.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>
        <a href="{{ route('kps.penetapan') }}" class="nav-link-custom {{ request()->routeIs('kps.penetapan*') ? 'active' : '' }}">
            <i class="bi bi-person-check-fill"></i> Penetapan Pembimbing
        </a>
        <a href="{{ route('kps.monitoring') }}" class="nav-link-custom {{ request()->routeIs('kps.monitoring*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i> Monitoring PKL
        </a>
        <a href="{{ route('kps.mahasiswa') }}" class="nav-link-custom {{ request()->routeIs('kps.mahasiswa*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Data Mahasiswa
        </a>
        <a href="{{ route('kps.dokumen') }}" class="nav-link-custom {{ request()->routeIs('kps.dokumen*') ? 'active' : '' }}">
            <i class="bi bi-folder-check"></i> Dokumen & Laporan
        </a>
        <a href="{{ route('kps.nilai') }}" class="nav-link-custom {{ request()->routeIs('kps.nilai*') ? 'active' : '' }}">
            <i class="bi bi-award-fill"></i> Data & Pengesahan Nilai
        </a>
    </nav>

    <div class="sidebar-footer">
        <button type="button"
                class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2 fw-semibold w-100"
                style="color: #F87171;"
                data-bs-toggle="modal"
                data-bs-target="#modalKonfirmasiLogout">
            <i class="bi bi-box-arrow-left fs-5"></i> Logout
        </button>
    </div>
</aside>

<div class="main-wrapper">
    <header class="topbar">
        <div class="d-flex align-items-center gap-2 text-muted small fw-medium">
            <span class="badge bg-light text-dark border px-2 py-1">TA 2026/2027 • Ganjil</span>
            <span><i class="bi bi-calendar3 ms-2 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="badge px-3 py-2 rounded-pill" style="background: #E8F1FA; color: var(--navy);">
                <i class="bi bi-shield-fill-check me-1"></i> Koordinator Prodi (KPS)
            </span>
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                     style="width: 38px; height: 38px; background: var(--navy); font-size: 0.85rem;">
                    KP
                </div>
                <div class="lh-1">
                    <div class="fw-bold small">{{ Auth::user()->email }}</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Jurusan TIK PNJ</small>
                </div>
            </div>
        </div>
    </header>

    <main class="content-area">
        @if(session('success'))
            <div class="alert border-0 mb-3 d-flex align-items-center gap-2" style="background: #E5F4EA; color: #278052; border-radius: 12px;">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<div class="modal fade" id="modalKonfirmasiLogout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 rounded-4 shadow text-center p-4">
            <div class="modal-body p-2">
                <h5 class="fw-bold mb-1">Konfirmasi Keluar</h5>
                <p class="text-muted small mb-4">Apakah Anda yakin ingin keluar dari panel Koordinator Program Studi?</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="POST" class="d-grid">
                        @csrf
                        <button type="submit" class="btn text-white fw-semibold rounded-3" style="background: var(--navy);">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>