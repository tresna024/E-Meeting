<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun • RuangRapat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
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
    <link rel="stylesheet" href="{{ asset('meeting-ui/style.css') }}">
</head>

<body class="auth-body">
    <main class="auth-page" aria-labelledby="authTitle">
        <div class="auth-shell">
            <section class="auth-main auth-main--register">
                <a class="auth-brand" href="{{ url('/') }}" aria-label="RuangRapat, beranda">
                    <span class="auth-brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none">
                            <rect x="4" y="5" width="24" height="17" rx="5" fill="currentColor" />
                            <path d="M11 27h10M16 22v5M10 12h12M10 16h8" stroke="white" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="auth-brand-name">Ruang<span>Rapat</span></span>
                </a>

                <div class="auth-content">
                    <div class="auth-eyebrow"><span></span> MULAI GRATIS</div>
                    <header class="auth-heading">
                        <h1 id="authTitle">Buat ruang untuk kolaborasi.</h1>
                        <p>Daftar sekarang dan kelola kebutuhan rapat tim Anda dari satu tempat.</p>
                    </header>

                    <form class="auth-form auth-form--register" action="{{ route('meeting-ui.user.register.store') }}" method="post">
                        @csrf
                        <label class="auth-field">
                            <span>Nama lengkap</span>
                            <input name="name" type="text" autocomplete="name" value="{{ old('name') }}"
                                placeholder="Nama lengkap Anda" maxlength="100" required autofocus>
                        </label>
                        <label class="auth-field">
                            <span>Username</span>
                            <input name="username" type="text" autocomplete="username" value="{{ old('username') }}"
                                placeholder="Pilih username" maxlength="50" required>
                        </label>
                        <label class="auth-field">
                            <span>Email</span>
                            <input name="email" type="email" autocomplete="email" value="{{ old('email') }}"
                                placeholder="nama@email.com" required>
                        </label>
                        <div class="auth-field-row">
                            <label class="auth-field">
                                <span>Kata sandi</span>
                                <input name="password" type="password" autocomplete="new-password"
                                    placeholder="Minimal 8 karakter" required>
                            </label>
                            <label class="auth-field">
                                <span>Konfirmasi</span>
                                <input name="password_confirmation" type="password" autocomplete="new-password"
                                    placeholder="Ulangi kata sandi" required>
                            </label>
                        </div>

                        @if ($errors->any())
                            <p class="auth-notice" role="alert">{{ $errors->first() }}</p>
                        @endif
                        <button class="auth-submit" type="submit">
                            Buat akun
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </form>

                    <p class="auth-switch">Sudah punya akun? <a href="{{ route('meeting-ui.login') }}">Masuk</a></p>
                </div>

                <footer class="auth-footer">
                    <span>© {{ date('Y') }} RuangRapat</span>
                    <span>Ruang kerja yang lebih terorganisir.</span>
                </footer>
            </section>

            @include('meeting-ui.auth.partials.promo-panel')
        </div>
    </main>
</body>

</html>
