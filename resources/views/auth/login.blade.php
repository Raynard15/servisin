<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f3f5f8; color: #172033; font: 16px/1.5 system-ui, sans-serif; }
        main { width: min(100%, 420px); padding: 32px; border: 1px solid #e3e7ee; border-radius: 16px; background: white; box-shadow: 0 12px 35px #17203312; }
        h1 { margin: 0 0 6px; font-size: 1.6rem; } .muted { margin: 0 0 24px; color: #687386; }
        label { display: block; margin: 16px 0 6px; font-weight: 600; }
        input[type=email], input[type=password] { width: 100%; padding: 11px 12px; border: 1px solid #cbd2dd; border-radius: 8px; font: inherit; }
        .remember { display: flex; align-items: center; gap: 8px; margin: 16px 0; color: #4b5565; }
        button { width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #155eef; color: white; font: inherit; font-weight: 700; cursor: pointer; }
        .error { margin: 12px 0 0; color: #b42318; } .demo { margin-top: 20px; padding: 12px; border-radius: 8px; background: #f5f7fa; color: #596579; font-size: .9rem; }
    </style>
</head>
<body>
<main>
    <h1>Masuk ke Servisin</h1>
    <p class="muted">Gunakan akun yang sudah terdaftar untuk melanjutkan.</p>

    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button type="submit">Masuk</button>
    </form>

    @if (app()->environment('local'))
        <div class="demo">Akun demo: <strong>admin@servisin.test</strong> atau <strong>kasir@servisin.test</strong><br>Password: <strong>password</strong></div>
    @endif
</main>
</body>
</html>
