<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI UKS — Unit Kesehatan Sekolah')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/uks-style.css') }}">
</head>
<body>
<div class="app-wrapper">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- SIDEBAR KIRI -->
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-logo"><i class="bi bi-heart-pulse-fill"></i></div>
            <div>
                <div class="brand-title">SI UKS</div>
                <div class="brand-subtitle">Unit Kesehatan Sekolah</div>
            </div>
        </a>

        <nav class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>

            <div class="menu-label">Pelayanan & Data</div>
            <a href="{{ route('kunjungan.index') }}" class="sidebar-link {{ request()->routeIs('kunjungan.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-pulse-fill"></i>
                <span>Data Kunjungan</span>
            </a>
            <a href="{{ route('siswa.index') }}" class="sidebar-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Data Siswa</span>
            </a>
            <a href="{{ route('obat.index') }}" class="sidebar-link {{ request()->routeIs('obat.*') ? 'active' : '' }}">
                <i class="bi bi-capsule-pill"></i>
                <span>Data Obat & P3K</span>
            </a>

            <div class="menu-label">Laporan</div>
            <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                <span>Rekap & Laporan</span>
            </a>

            @if(auth()->user()->isAdmin())
                <div class="menu-label">Administrasi</div>
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Kelola Pengguna</span>
                </a>
            @endif
        </nav>
    </aside>

    <!-- AREA KANAN -->
    <div class="main-area">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-soft d-lg-none" id="sidebarToggle" type="button">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="topbar-title">@yield('page-title', 'Sistem Informasi UKS')</h1>
                    <p class="topbar-subtitle">Unit Kesehatan Sekolah • SMK Telkom</p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="user-pill">
                    <div class="avatar-box">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    <div class="d-none d-sm-block">
                        <div class="fw-bold" style="font-size: 0.85rem; line-height: 1.2;">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.74rem;">
                            {{ auth()->user()->isAdmin() ? 'Admin' : 'Petugas UKS' }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-soft btn-sm text-danger" title="Keluar">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="content-container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggle');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }
</script>
@stack('scripts')
</body>
</html>