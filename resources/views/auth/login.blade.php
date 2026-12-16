<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/servisin-ui.css') }}?v=3">
</head>
<body class="servisin-login">
<main class="login-shell">
    <section class="login-brand-panel" aria-label="Servisin Bengkel dan Servis">
        <div class="login-brand-lockup">
            <img src="{{ asset('images/servisin-logo.png') }}" alt="Logo Servisin">
            <strong>SERVISIN</strong>
            <span>BENGKEL &amp; SERVIS</span>
        </div>
        <div class="login-brand-copy">
            <span>WORKSHOP DESK</span>
            <p>Catat pekerjaan, pantau servis, dan jaga operasional bengkel tetap tertata.</p>
        </div>
        <small class="login-brand-foot">Sistem POS Bengkel &amp; Servis Kendaraan</small>
    </section>

    <section class="login-form-panel">
        <div class="login-heading">
            <span class="login-kicker">AKSES STAF</span>
            <h1>Masuk ke Servisin</h1>
            <p>Gunakan akun yang sudah terdaftar untuk melanjutkan.</p>
        </div>

        @if ($errors->any())
            <div class="login-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <label class="remember"><input type="checkbox" name="remember" value="1"> <span>Ingat saya</span></label>
            <button type="submit">Masuk</button>
        </form>

        @if (app()->environment('local'))
            <div class="demo"><strong>Akun demo</strong><br>admin@servisin.test atau kasir@servisin.test<br>Password: <strong>password</strong></div>
        @endif
    </section>
</main>
</body>
</html>
