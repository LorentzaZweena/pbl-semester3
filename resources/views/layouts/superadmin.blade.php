<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Super Admin') — SIM-PKL TIK PNJ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #F4F7FB; font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar { width: 250px; min-height: 100vh; background-color: #17365D; color: #fff; }
        .sidebar .nav-link { color: rgba(255,255,255,0.78); border-radius: 10px; padding: 10px 14px; font-size: 0.9rem; margin-bottom: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255,255,255,0.14); color: #fff; font-weight: 600; }
        @media (max-width: 991.98px) { .sidebar { width: 100%; min-height: auto; } }
    </style>
</head>
<body>
<div class="d-flex flex-column flex-lg-row">
    <aside class="sidebar p-3 d-flex flex-column justify-content-between flex-shrink-0">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom border-white border-opacity-10">
                <div class="bg-white text-dark rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-shield-lock-fill fs-5" style="color: #17365D;"></i>
                </div>
                <div>
                    <div class="fw-bold lh-sm small">Sistem Informasi<br>Magang TIK</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Panel Super Admin</small>
                </div>
            </div>

            <nav class="nav flex-column">
                <a href="{{ route('superadmin.dashboard') }}" class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                </a>
                <a href="{{ route('superadmin.users') }}" class="nav-link {{ request()->routeIs('superadmin.users') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-2"></i> Manajemen Pengguna
                </a>
                <a href="{{ route('superadmin.master') }}" class="nav-link {{ request()->routeIs('superadmin.master') ? 'active' : '' }}">
                    <i class="bi bi-database-fill-gear me-2"></i> Data Master PKL
                </a>
                <a href="{{ route('superadmin.monitoring') }}" class="nav-link {{ request()->routeIs('superadmin.monitoring') ? 'active' : '' }}">
                    <i class="bi bi-clipboard2-data-fill me-2"></i> Monitoring Global
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-4 pt-3 border-top border-white border-opacity-10">
            @csrf
            <button type="submit" class="btn btn-link text-danger text-decoration-none fw-semibold small px-2">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </aside>

    <div class="flex-grow-1">
        <header class="bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-pill px-3 py-2" style="background: #E8F1FA; color: #17365D;">
                    <i class="bi bi-patch-check-fill me-1"></i> Super Admin
                </span>
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center"
                         style="width: 36px; height: 36px; background: #17365D; font-size: 0.85rem;">SA</div>
                    <div class="lh-1">
                        <div class="fw-bold small text-dark">Super Administrator</div>
                        <small class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</small>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4">
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-4 shadow-sm small mb-4">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger border-0 rounded-4 shadow-sm small mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>