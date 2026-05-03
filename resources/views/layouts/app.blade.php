<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PBVSI KAB BANDUNG') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        [data-bs-theme="dark"] body {
            background-color: #121212;
        }
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            background: #212529;
            color: #fff;
            transition: all 0.3s;
        }
        #sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        #content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-top {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 0.75rem 1.5rem;
        }
        [data-bs-theme="dark"] .navbar-top {
            background: #1e1e1e;
            border-bottom: 1px solid #333;
        }
        .main-container {
            padding: 2rem;
            flex-grow: 1;
        }
        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.show {
                margin-left: 0;
            }
            #content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body x-data="{ darkMode: localStorage.getItem('theme') === 'dark', sidebarOpen: false }" 
      :data-bs-theme="darkMode ? 'dark' : 'light'">

    <!-- Sidebar -->
    <nav id="sidebar" :class="{ 'show': sidebarOpen }">
        <div class="p-4 border-bottom border-secondary text-center">
            <h5 class="mb-0 fw-bold text-uppercase tracking-wider">
                PBVSI KAB BANDUNG
            </h5>
        </div>
        <div class="py-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('club.*') ? 'active' : '' }}" href="{{ route('club.index') }}">
                        <i class="bi bi-shield-shaded"></i> Manajemen Club
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('peserta.*') ? 'active' : '' }}" href="{{ route('peserta.index') }}">
                        <i class="bi bi-people"></i> Manajemen Peserta
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mutasi.*') ? 'active' : '' }}" href="{{ route('mutasi.index') }}">
                        <i class="bi bi-arrow-left-right"></i> Mutasi Atlet
                        @php
                            $mutasiPending = \App\Models\MutasiAtlet::where('status', 'pending');
                            if(Auth::user()->role === 'admin_club') {
                                $mutasiPending->where('id_club_asal', Auth::user()->id_club);
                            }
                            $count = $mutasiPending->count();
                        @endphp
                        @if($count > 0)
                            <span class="badge bg-danger ms-auto">{{ $count }}</span>
                        @endif
                    </a>
                </li>
                @if(in_array(Auth::user()->role, ['superadmin', 'admin_pengcab']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('verifikasi.*') ? 'active' : '' }}" href="{{ route('verifikasi.index') }}">
                        <i class="bi bi-person-check"></i> Verifikasi Peserta
                    </a>
                </li>
                @endif
                @if(in_array(Auth::user()->role, ['superadmin', 'admin_pengcab']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kta.*') ? 'active' : '' }}" href="{{ route('kta.index') }}">
                        <i class="bi bi-card-list"></i> Penerbitan KTA
                    </a>
                </li>
                @endif
                <li class="nav-item border-top border-secondary mt-2 pt-2">
                    <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                    </a>
                </li>
                @if(Auth::user()->role === 'superadmin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                        <i class="bi bi-person-gear"></i> Manajemen Pengguna
                    </a>
                </li>
                @endif
                @if(in_array(Auth::user()->role, ['superadmin', 'admin_pengcab']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('setting.*') ? 'active' : '' }}" href="{{ route('setting.kta') }}">
                        <i class="bi bi-gear"></i> Pengaturan KTA
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kta-templates.*') ? 'active' : '' }}" href="{{ route('kta-templates.index') }}">
                        <i class="bi bi-layers"></i> Template KTA
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div id="content">
        <!-- Topbar -->
        <header class="navbar-top d-flex align-items-center justify-content-between">
            <button class="btn btn-light d-lg-none" @click="sidebarOpen = !sidebarOpen">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-auto d-flex align-items-center gap-3">
                <!-- Dark Mode Toggle -->
                <button class="btn btn-link text-decoration-none p-0" 
                        @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')">
                    <i class="bi fs-5" :class="darkMode ? 'bi-sun-fill text-warning' : 'bi-moon-stars-fill text-dark'"></i>
                </button>

                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0 position-relative" data-bs-toggle="dropdown">
                        <i class="bi bi-bell fs-5 text-dark"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            3+
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><h6 class="dropdown-header">Notifikasi</h6></li>
                        <li><a class="dropdown-item" href="{{ route('club.index') }}">Pendaftaran Club Baru</a></li>
                        <li><a class="dropdown-item" href="{{ route('kta.index') }}">Permohonan KTA</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center small" href="{{ route('dashboard') }}">Lihat Semua</a></li>
                    </ul>
                </div>

                <!-- User Profile -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 border-0" data-bs-toggle="dropdown">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-bold small">{{ Auth::user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.7rem;">
                                @php
                                    $roleLabels = [
                                        'superadmin' => 'SUPER ADMIN',
                                        'admin_pengcab' => 'ADMIN PENGCAB',
                                        'admin_club' => 'ADMIN CLUB'
                                    ];
                                @endphp
                                {{ $roleLabels[Auth::user()->role] ?? strtoupper(Auth::user()->role) }}
                            </div>
                        </div>
                        <i class="bi bi-person-circle fs-4"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="main-container">
            @isset($header)
                <div class="mb-4">
                    <h2 class="fw-bold h4">{{ $header }}</h2>
                </div>
            @endisset

            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="mt-auto py-3 px-4 border-top text-center text-muted small">
            &copy; {{ date('Y') }} SIM PBVSI Kab. Bandung. All rights reserved.
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>
