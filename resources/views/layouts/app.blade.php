<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <style>
        :root { --navy: #1b2942; --navy-deep: #142137; --blue: #1769aa; --orange: #f36b21; --teal: #00a896; --blue-soft: #eaf3fb; --ink: #192b40; --muted: #718096; --line: #e3eaf1; --canvas: #f5f7f9; }
        * { box-sizing: border-box; } body { margin: 0; background: var(--canvas); color: var(--ink); font: 14px/1.5 "Segoe UI", system-ui, sans-serif; }
        header { background: var(--navy); color: white; box-shadow: 0 2px 9px #0b20391c; } .topbar { max-width: 1240px; margin: auto; min-height: 68px; padding: 10px 24px; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
        .brand { display: flex; gap: 11px; align-items: center; min-width: 190px; } .brand-mark { position:relative;display: grid; place-items: center; width: 46px; height: 46px; overflow:hidden; border:0;background:transparent;font-weight:800;letter-spacing:-.05em;clip-path:circle(50% at 50% 50%); } .brand-mark img { position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:cover;object-position:center top; } .brand-fallback { color:#fff;font-size:22px; } .brand-title { font-weight: 700; letter-spacing: .02em; } .brand-caption { color: #b9cbe0; font-size: 10px; letter-spacing: .12em; text-transform: uppercase; }
        nav { display: flex; flex-wrap: wrap; gap: 5px; align-items: center; } nav a { position:relative;padding:9px 11px;border-radius:0;color:#e8f1fa;font-size:13px;text-decoration:none;transition:color .16s ease; } nav a:hover { color:#ff9a5e; } nav a.active { color:#fff; } nav a.active::after { position:absolute;right:11px;bottom:1px;left:11px;height:2px;border-radius:2px;background:var(--orange);content:""; } nav a.create-link { padding:8px 12px;border:1px solid var(--orange);border-radius:6px;color:#fff;font-weight:650; } nav a.create-link:hover { background:var(--orange);color:#fff; } nav a.dashboard-link { margin-left:4px;padding:9px 11px;border:0;border-radius:0;background:transparent;color:#fff;font-weight:700; } nav a.dashboard-link:hover, nav a.dashboard-link.active { background:transparent;color:#fff; }
        .user-area { display: flex; gap: 11px; align-items: center; color: #d2dfed; white-space: nowrap; } .role-pill { padding: 0 0 0 10px;border-left:1px solid #ffffff45;color:#c9d5e3;font-size:10px;letter-spacing:.09em;text-transform:uppercase; }
        .nav-logout { padding:9px 11px!important;border:0!important;background:transparent!important;color:#d5dfeb!important; } .nav-logout:hover { color:#ff9a5e!important; }
        main { max-width: 1240px; margin: 30px auto 50px; padding: 0 24px; } h1 { margin: 0; color: var(--navy); font-size: 25px; line-height: 1.25; letter-spacing: -.025em; } h2 { color: var(--navy); }
        a { color: var(--blue); } .card { padding: 20px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 2px 8px #102b4e08; } .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .button, button { display: inline-block; padding: 9px 13px; border: 1px solid #cbd6e2; border-radius: 7px; background: #fff; color: var(--navy); font: inherit; cursor: pointer; text-decoration: none;transition:background .16s ease,border-color .16s ease,color .16s ease; }
        .button.primary, button.primary { background: var(--orange); border-color: var(--orange); color: #fff; } .button:hover, button:hover { filter: brightness(.97); text-decoration: none; }
        table { width: 100%; border-collapse: collapse; background: white; } th, td { padding: 11px 10px; text-align: left; border-bottom: 1px solid #e9edf2; vertical-align: top; } th { color: #65758a; font-size: 11px; font-weight: 650; letter-spacing: .04em; text-transform: uppercase; } tbody tr:last-child td { border-bottom: 0; }
        .table-wrap { overflow-x: auto; } label { display: block; margin: 15px 0 5px; font-weight: 600; } input:not([type=checkbox]), select { width: 100%; max-width: 560px; padding: 10px 11px; border: 1px solid #cbd6e2; border-radius: 7px; font: inherit; background: #fff; }
        .check { display: flex; gap: 9px; align-items: center; margin: 16px 0; } .check label { margin: 0; } .muted { color: var(--muted); } .flash { margin-bottom: 16px; padding: 11px 14px; background: #edf8f1; color: #087443; border-radius: 7px; }
        .error-list { margin-bottom: 16px; padding: 11px 14px; background: #fff1f0; color: #a53228; border-radius: 7px; }
        .pagination { display:flex;justify-content:space-between;align-items:center;gap:16px;margin-top:18px;padding-top:15px;border-top:1px solid var(--line); }
        .pagination-meta { color:var(--muted);font-size:13px; }
        .pagination-controls { display:flex;align-items:center;gap:8px; }
        .pagination-button { display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:8px 12px;border:1px solid #d5dee8;border-radius:7px;background:#fff;color:var(--navy);font-weight:600;font-size:13px;text-decoration:none;white-space:nowrap;transition:background .16s ease,border-color .16s ease,color .16s ease; }
        a.pagination-button:hover { border-color:#aebdcd;background:#f7f9fb;text-decoration:none; }
        a.pagination-next { border-color:var(--navy);background:var(--navy);color:#fff; }
        a.pagination-next:hover { border-color:var(--navy-deep);background:var(--navy-deep); }
        .pagination-button.is-disabled { background:#f6f8fa;color:#a0acb9;border-color:#e3e8ee;cursor:not-allowed; }
        @media (max-width: 820px) { .topbar { align-items: flex-start; flex-direction: column; gap: 10px; padding: 12px 18px; } nav { width: 100%; } .user-area { margin-left: 8px; } main { margin-top: 22px; padding: 0 16px; } }
        @media (max-width: 480px) { .pagination { align-items:flex-start;flex-direction:column; } .pagination-controls { width:100%;justify-content:space-between; } }
    </style>
</head>
<body>
<header><div class="topbar">
    <a class="brand" href="{{ route(auth()->user()->role.'.dashboard') }}" style="color:white;text-decoration:none"><span class="brand-mark"><span class="brand-fallback">S</span><img src="{{ asset('images/servisin-logo.png') }}" alt="Logo Servisin" onload="this.previousElementSibling.style.display='none'" onerror="this.style.display='none'"></span><span><span class="brand-title">SERVISIN</span><br><span class="brand-caption">Bengkel & servis</span></span></a>
    <nav>
        @if (in_array(auth()->user()->role, ['admin', 'kasir'], true))
            <a class="{{ request()->routeIs('work-orders.*') ? 'active' : '' }}" href="{{ route('work-orders.index') }}">Work Order</a>
        @endif
        @if (auth()->user()->role === 'admin')
            <a class="{{ request()->routeIs('admin.mechanics.*') ? 'active' : '' }}" href="{{ route('admin.mechanics.index') }}">Mekanik</a>
            <a class="{{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}" href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
            <a class="{{ request()->routeIs('admin.catalog-items.*') ? 'active' : '' }}" href="{{ route('admin.catalog-items.index') }}">Katalog</a>
        @endif
        <a class="dashboard-link {{ request()->routeIs('admin.dashboard', 'kasir.dashboard', 'mekanik.dashboard') ? 'active' : '' }}" href="{{ route(auth()->user()->role.'.dashboard') }}">Dashboard</a>
        <span class="user-area"><span class="role-pill">{{ auth()->user()->role }}</span></span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-logout" type="submit">Keluar</button></form>
    </nav>
</div></header>
<main>
    @if (session('status')) <div class="flash" role="status">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="error-list" role="alert"><strong>Periksa kembali:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @yield('content')
</main>
</body>
</html>
