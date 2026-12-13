<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; } body { margin: 0; background: #f3f5f8; color: #172033; font: 15px/1.5 system-ui, sans-serif; }
        header { background: #fff; border-bottom: 1px solid #e3e7ee; } .topbar { max-width: 1100px; margin: auto; padding: 14px 22px; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
        nav { display: flex; flex-wrap: wrap; gap: 14px; align-items: center; } a { color: #155eef; text-decoration: none; } a:hover { text-decoration: underline; }
        main { max-width: 1100px; margin: 30px auto; padding: 0 22px; } h1 { margin: 0 0 20px; font-size: 1.7rem; }
        .card { padding: 20px; background: #fff; border: 1px solid #e3e7ee; border-radius: 12px; } .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .button, button { display: inline-block; padding: 9px 13px; border: 1px solid #cbd2dd; border-radius: 8px; background: #fff; color: #172033; font: inherit; cursor: pointer; }
        .button.primary, button.primary { background: #155eef; border-color: #155eef; color: #fff; } table { width: 100%; border-collapse: collapse; background: white; } th, td { padding: 11px 10px; text-align: left; border-bottom: 1px solid #e9edf2; vertical-align: top; } th { color: #596579; font-size: .9rem; }
        .table-wrap { overflow-x: auto; } label { display: block; margin: 15px 0 5px; font-weight: 600; } input:not([type=checkbox]), select { width: 100%; max-width: 560px; padding: 10px 11px; border: 1px solid #cbd2dd; border-radius: 8px; font: inherit; background: #fff; }
        .check { display: flex; gap: 9px; align-items: center; margin: 16px 0; } .check label { margin: 0; } .muted { color: #687386; } .flash { margin-bottom: 16px; padding: 11px 14px; background: #ecfdf3; color: #067647; border-radius: 8px; }
        .error-list { margin-bottom: 16px; padding: 11px 14px; background: #fef3f2; color: #b42318; border-radius: 8px; } .pagination { display: flex; gap: 12px; margin-top: 16px; }
    </style>
</head>
<body>
<header><div class="topbar">
    <strong><a href="{{ route(auth()->user()->role.'.dashboard') }}">{{ config('app.name') }}</a></strong>
    <nav>
        @if (in_array(auth()->user()->role, ['admin', 'kasir']))
            <a href="{{ route('work-orders.index') }}">Work Order</a>
        @endif
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.mechanics.index') }}">Mekanik</a>
            <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
            <a href="{{ route('admin.catalog-items.index') }}">Katalog</a>
        @endif
        <span class="muted">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
    </nav>
</div></header>
<main>
    @if (session('status')) <div class="flash" role="status">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="error-list" role="alert"><strong>Periksa kembali:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @yield('content')
</main>
</body>
</html>
