<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ringkasan') • RuangRapat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <script>
        (() => {
            let theme;

            try {
                theme = localStorage.getItem('meeting-ui-theme');
            } catch (error) {
                theme = null;
            }

            if (theme !== 'light' && theme !== 'dark') {
                theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            document.documentElement.dataset.theme = theme;
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('meeting-ui/vendor/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('meeting-ui/style.css') }}">
</head>
<body>
    @php
        $dashboardRoute = $role === 'admin' ? 'meeting-ui.admin.dashboard' : 'meeting-ui.user.dashboard';
        $navigation = $role === 'admin'
            ? [
                ['dashboard', 'Ringkasan', 'meeting-ui.admin.dashboard', 'dashboard'],
                ['rooms', 'Kelola Ruangan', 'meeting-ui.admin.rooms.index', 'ruangan'],
                ['bookings', 'Persetujuan', 'meeting-ui.admin.bookings.index', 'approval'],
                ['schedules', 'Jadwal Resmi', 'meeting-ui.admin.schedules.index', 'jadwal'],
            ]
            : [
                ['dashboard', 'Dashboard', 'meeting-ui.user.dashboard', 'dashboard'],
                ['rooms', 'Daftar Ruangan', 'meeting-ui.user.rooms.index', 'ruangan'],
                ['schedules', 'Jadwal Rapat', 'meeting-ui.user.schedules.index', 'jadwal'],
                ['bookings', 'Pemesanan Saya', 'meeting-ui.user.bookings.index', 'pemesanan'],
            ];
    @endphp
    <div class="app">
        <aside class="sidebar" id="uiSidebar" aria-label="Navigasi utama">
            <a href="{{ route($dashboardRoute) }}" class="logo">
                <span class="logo-mark" aria-hidden="true">R</span>
                <span class="logo-copy">
                    <span>RuangRapat</span>
                    <span class="logo-subtitle">MANAJEMEN RAPAT</span>
                </span>
            </a>

            <div class="nav-label">MENU KERJA</div>
            <nav aria-label="Menu {{ $role }}">
                @foreach ($navigation as $nav)
                    <a class="nav-link {{ $menu === $nav[0] ? 'active' : '' }}"
                        href="{{ route($nav[2]) }}"
                        @if ($menu === $nav[0]) aria-current="page" @endif>
                        <span class="nav-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                @switch($nav[3])
                                    @case('dashboard')
                                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                                        @break
                                    @case('ruangan')
                                        <path d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16"/>
                                        <path d="M2 21h20M9 21v-4h6v4M8 7h1m6 0h1M8 11h1m6 0h1"/>
                                        @break
                                    @case('pengguna')
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="10" cy="7" r="4"/>
                                        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                        @break
                                    @case('divisi')
                                        <rect x="3" y="3" width="7" height="6" rx="1.5"/>
                                        <rect x="14" y="15" width="7" height="6" rx="1.5"/>
                                        <rect x="3" y="15" width="7" height="6" rx="1.5"/>
                                        <path d="M6.5 9v3h11v3m-11-3v3"/>
                                        @break
                                    @case('approval')
                                        <path d="M8 4H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/>
                                        <path d="M9 3h6v4H9z"/>
                                        <path d="m8 14 2.5 2.5L16 11"/>
                                        @break
                                    @case('laporan')
                                        <path d="M4 19V5m0 14h17"/>
                                        <path d="m7 15 4-4 3 2 6-7"/>
                                        <path d="M17 6h3v3"/>
                                        @break
                                    @case('jadwal')
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path d="M16 3v4M8 3v4M3 10h18"/>
                                        <path d="m9 15 2 2 4-4"/>
                                        @break
                                    @case('pemesanan')
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path d="M16 3v4M8 3v4M3 10h18M12 13v5m-2.5-2.5h5"/>
                                        @break
                                    @case('riwayat')
                                        <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/>
                                        <path d="M3 3v5h5m4-1v5l3 2"/>
                                        @break
                                @endswitch
                            </svg>
                        </span>
                        <span>{{ $nav[1] }}</span>
                    </a>
                @endforeach
            </nav>
            <p class="nav-search-empty" id="menuSearchEmpty" hidden>Menu tidak ditemukan.</p>

            <div class="side-footer">
                <strong>{{ auth()->user()->name }}</strong>
                <div>{{ $role === 'admin' ? 'Administrator' : 'Pengguna' }}</div>
                <form method="post" action="{{ route('meeting-ui.logout') }}">
                    @csrf
                    <button class="text-link" type="submit">Keluar</button>
                </form>
            </div>
        </aside>
        <button class="sidebar-backdrop" id="sidebarBackdrop" type="button" tabindex="-1" aria-label="Tutup navigasi"></button>

        <div class="content-wrap">
            <header class="topbar">
                <div class="topbar-search-group">
                    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka navigasi" aria-controls="uiSidebar" aria-expanded="false">
                        <span aria-hidden="true">☰</span>
                    </button>
                    <label class="topbar-search">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/>
                            <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <input id="menuSearch" type="search" placeholder="Cari halaman atau menu..." autocomplete="off" aria-label="Cari menu navigasi">
                    </label>
                </div>
                <div class="top-right">
                    <span class="top-role">{{ $role === 'admin' ? 'Administrator' : 'Pengguna' }}</span>
                    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Aktifkan tema gelap" aria-pressed="false" title="Ganti tema">
                        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M20.2 15.4A8.4 8.4 0 0 1 8.6 3.8 8.5 8.5 0 1 0 20.2 15.4Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <span class="avatar" aria-label="Pengguna {{ auth()->user()->name }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </span>
                </div>
            </header>

            <main class="main main--{{ $role }} main--{{ $menu }}">
                <div class="heading">
                    <div>
                        <h1>@yield('title', 'Ringkasan')</h1>
                        <p>@yield('subtitle', 'Pantau operasional ruang rapat dalam satu tempat.')</p>
                    </div>
                    <div class="heading-side">
                        <nav class="page-breadcrumb" aria-label="Breadcrumb">
                            <a href="{{ route($dashboardRoute) }}">Beranda</a>
                            <span aria-hidden="true">/</span>
                            <span>{{ $role === 'admin' ? 'Administrator' : 'Pengguna' }}</span>
                            <span aria-hidden="true">/</span>
                            <span aria-current="page">@yield('title', 'Ringkasan')</span>
                        </nav>
                        @yield('actions')
                    </div>
                </div>
                @yield('content')
            </main>
        </div>
    </div>

    <div class="toast" id="demoToast" role="status" aria-live="polite"></div>
    <script src="{{ asset('meeting-ui/vendor/sweetalert2.min.js') }}"></script>
    @include('meeting-ui.layouts.partials.success-toast')
    <script src="{{ asset('meeting-ui/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
