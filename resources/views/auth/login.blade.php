<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        :root { --navy:#1b2942; --orange:#f36b21; --teal:#00a896; }
        * { box-sizing:border-box; }
        body { margin:0;min-height:100vh;display:grid;place-items:center;padding:30px 20px;background:#f3f6f8;color:#1c2c43;font:16px/1.5 "Segoe UI",system-ui,sans-serif; }
        main { position:relative;width:min(100%,646px);padding:58px 54px 52px;border:1px solid #e0e7ed;border-radius:19px;background:#fff;box-shadow:0 20px 48px #162b400d; }
        main::before { position:absolute;top:0;left:36px;right:36px;height:4px;border-radius:0 0 4px 4px;background:linear-gradient(90deg,var(--orange) 0 58%,var(--teal) 58% 78%,var(--navy) 78%);content:""; }
        .brand { display:flex;align-items:center;flex-direction:column;gap:5px;margin:0 auto 48px;color:var(--navy);text-align:center; }
        .brand-mark { position:relative;display:grid;place-items:center;width:72px;height:72px;overflow:hidden;background:transparent;color:var(--navy);font-size:24px;clip-path:circle(50% at 50% 50%); }
        .brand-mark img { position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center top; }
        .brand-name { font-size:20px;font-weight:750;letter-spacing:.08em;line-height:1.25; }
        .brand small { display:block;margin-top:3px;color:#718096;font-size:12px;font-weight:600;letter-spacing:.14em; }
        h1 { margin:0 0 8px;color:var(--navy);font-size:34px;line-height:1.2;letter-spacing:-.035em; } .muted { margin:0 0 30px;color:#718096;font-size:19px; }
        label { display:block;margin:17px 0 7px;font-weight:600; }
        input[type=email], input[type=password] { width:100%;height:62px;padding:12px 14px;border:1px solid #cbd6e2;border-radius:10px;font:inherit;transition:border-color .15s ease,box-shadow .15s ease; }
        input[type=email]:focus, input[type=password]:focus { outline:0;border-color:var(--navy);box-shadow:0 0 0 2px var(--navy); }
        .remember { display:flex;align-items:center;gap:9px;margin:18px 0 22px;color:#566476;font-size:16px; }
        .remember input { width:18px;height:18px;accent-color:var(--navy); }
        button { width:100%;padding:15px;border:0;border-radius:9px;background:var(--orange);color:white;font:inherit;font-size:18px;font-weight:700;cursor:pointer;transition:background .15s ease,transform .15s ease; }
        button:hover { background:#df5c17; } button:active { transform:translateY(1px); }
        .error { margin:12px 0 0;color:#b42318; } .demo { margin-top:28px;padding:17px 18px;border-left:3px solid var(--teal);border-radius:0 9px 9px 0;background:#f3f6f8;color:#596579;font-size:16px; }
        @media(max-width:560px){body{padding:16px 12px}main{padding:42px 24px 28px;border-radius:14px}.brand{margin-bottom:34px}h1{font-size:28px}.muted{font-size:16px}.demo{font-size:14px}input[type=email],input[type=password]{height:54px}}
    </style>
</head>
<body>
<main>
    <div class="brand">
        <span class="brand-mark">S<img src="{{ asset('images/servisin-logo.png') }}" alt="Logo Servisin" onload="this.parentElement.firstChild.textContent=''" onerror="this.style.display='none'"></span>
        <span class="brand-name">SERVISIN<small>BENGKEL &amp; SERVIS</small></span>
    </div>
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
