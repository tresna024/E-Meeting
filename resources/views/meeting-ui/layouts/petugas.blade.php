<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') • RuangRapat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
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

<body class="user-site-body">
    @php
        $navigation = [
            ['dashboard', 'Beranda', 'meeting-ui.user.dashboard'],
            ['rooms', 'Jelajahi Ruangan', 'meeting-ui.user.rooms.index'],
            ['schedules', 'Jadwal Rapat', 'meeting-ui.user.schedules.index'],
            ['bookings', 'Pemesanan Saya', 'meeting-ui.user.bookings.index'],
        ];
        $sectionLabel = match ((string) $menu) {
            'rooms' => 'RUANGAN',
            'schedules' => 'JADWAL RAPAT',
            'bookings' => 'PEMESANAN',
            default => 'RUANG KERJA ANDA',
        };
    @endphp
    <a class="user-skip-link" href="#mainContent">Lewati ke konten</a>
    <header class="user-site-header">
        <div class="user-site-header-inner">
            <a class="user-site-brand" href="{{ route('meeting-ui.user.dashboard') }}" aria-label="RuangRapat, beranda">
                <span class="user-site-brand-mark" aria-hidden="true">R</span>
                <span>Ruang<span>Rapat</span></span>
            </a>

            <nav class="user-site-nav" aria-label="Navigasi utama">
                @foreach ($navigation as [$key, $label, $route])
                    <a href="{{ route($route) }}" @if ($menu === $key) class="is-active" aria-current="page" @endif>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="user-site-actions">
                <button class="theme-toggle user-theme-toggle" id="themeToggle" type="button"
                    aria-label="Aktifkan tema gelap" aria-pressed="false" title="Ganti tema">
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20.2 15.4A8.4 8.4 0 0 1 8.6 3.8 8.5 8.5 0 1 0 20.2 15.4Z"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8" />
                        <path
                            d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
                <div class="user-site-account">
                    <span class="user-site-avatar" aria-hidden="true">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </span>
                    <span class="user-site-account-name">{{ auth()->user()->name }}</span>
                </div>
                <form method="post" action="{{ route('meeting-ui.logout') }}">
                    @csrf
                    <button class="user-site-logout" type="submit">Keluar</button>
                </form>

                <details class="user-mobile-menu">
                    <summary aria-label="Buka navigasi">Menu</summary>
                    <nav aria-label="Navigasi mobile">
                        @foreach ($navigation as [$key, $label, $route])
                            <a href="{{ route($route) }}" @if ($menu === $key) class="is-active" aria-current="page" @endif>
                                {{ $label }}
                            </a>
                        @endforeach
                    </nav>
                </details>
            </div>
        </div>
    </header>

    <main class="main main--user main--{{ $menu }} user-site-main" id="mainContent">
        @if ($menu !== 'dashboard')
            <header class="user-page-heading">
                <div>
                    <p class="user-page-eyebrow">RUANGRAPAT <span>/</span> {{ $sectionLabel }}</p>
                    <h1>@yield('title', 'Ruang kerja Anda')</h1>
                    <p>@yield('subtitle', 'Kelola kebutuhan rapat Anda dengan lebih mudah.')</p>
                </div>
                @hasSection('actions')
                    <div class="user-page-actions">@yield('actions')</div>
                @endif
            </header>
        @endif
        @yield('content')
    </main>

    <footer class="user-site-footer">
        <a class="user-site-brand user-site-brand--footer" href="{{ route('meeting-ui.user.dashboard') }}">
            <span class="user-site-brand-mark" aria-hidden="true">R</span>
            <span>Ruang<span>Rapat</span></span>
        </a>
        <p>Ruang kerja yang lebih terorganisir, rapat yang lebih berarti.</p>
    </footer>

    <div class="toast" id="demoToast" role="status" aria-live="polite"></div>
    <script src="{{ asset('meeting-ui/vendor/sweetalert2.min.js') }}"></script>
    @include('meeting-ui.layouts.partials.success-toast')
    <script src="{{ asset('meeting-ui/app.js') }}"></script>
    @stack('scripts')
</body>

</html>
