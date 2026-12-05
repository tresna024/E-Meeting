<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login {{ $role === 'admin' ? 'Admin' : 'Pengguna' }} • RuangRapat</title>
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

<body class="admin-login-body">
    <main class="admin-login-page" aria-labelledby="adminLoginTitle">
        <div class="admin-login-shell">
            <a class="admin-login-brand" href="{{ url('/') }}" aria-label="RuangRapat">
                <span class="logo-mark" aria-hidden="true">R</span>
                <span class="logo-copy">
                    <span>RuangRapat</span>
                    <span class="logo-subtitle">Manajemen Ruang Rapat</span>
                </span>
            </a>

            <section class="admin-login-card">
                <div class="admin-login-heading">
                    <h1 id="adminLoginTitle">Masuk {{ $role === 'admin' ? 'sebagai Admin' : 'ke E-Meeting' }}</h1>
                    <p>{{ $role === 'admin' ? 'Kelola jadwal dan pengajuan ruang rapat.' : 'Ajukan dan pantau pemesanan ruang rapat.' }}</p>
                </div>

                <form class="admin-login-form" action="{{ route($role === 'admin' ? 'meeting-ui.admin.login.store' : 'meeting-ui.user.login.store') }}" method="post">
                    @csrf
                    <label class="admin-login-field">
                        <span>Username</span>
                        <input name="username" type="text" autocomplete="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                    </label>
                    <label class="admin-login-field">
                        <span>Kata sandi</span>
                        <input name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                    </label>

                    @if ($errors->any())
                        <p class="admin-login-notice" role="alert">{{ $errors->first() }}</p>
                    @endif
                    <button class="btn admin-login-submit" type="submit">Masuk</button>
                </form>
            </section>
            @if ($role === 'admin')
                <a class="text-link" href="{{ route('meeting-ui.user.login') }}">Masuk sebagai pengguna</a>
            @else
                <a class="text-link" href="{{ route('meeting-ui.admin.login') }}">Masuk sebagai admin</a>
            @endif
        </div>
    </main>
</body>

</html>
