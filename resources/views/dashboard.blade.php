<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — {{ config('app.name') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; background: #f3f5f8; color: #172033; font: 16px/1.5 system-ui, sans-serif; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 16px max(24px, calc((100vw - 1000px) / 2)); background: white; border-bottom: 1px solid #e3e7ee; }
        main { max-width: 1000px; margin: 40px auto; padding: 0 24px; } h1 { margin-top: 0; }
        button { padding: 9px 14px; border: 1px solid #cbd2dd; border-radius: 8px; background: white; font: inherit; cursor: pointer; }
        .card { padding: 24px; border: 1px solid #e3e7ee; border-radius: 12px; background: white; }
    </style>
</head>
<body>
<header>
    <strong>{{ config('app.name') }}</strong>
    @if (in_array(auth()->user()->role, ['admin', 'kasir']))
        <nav style="margin-left:auto"><a href="{{ route('work-orders.index') }}">Work Order</a></nav>
    @endif
    @if (auth()->user()->role === 'admin')
        <nav style="display:flex;gap:14px;margin-left:auto;margin-right:12px">
            <a href="{{ route('admin.mechanics.index') }}">Mekanik</a>
            <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
            <a href="{{ route('admin.catalog-items.index') }}">Katalog</a>
        </nav>
    @endif
    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
</header>
<main>
    <h1>{{ $title }}</h1>
    <section class="card">
        <p>Halo, {{ auth()->user()->name }}.</p>
        <p>Akses role <strong>{{ auth()->user()->role }}</strong> berhasil. Fitur operasional akan ditambahkan pada tahap berikutnya.</p>
    </section>
</main>
</body>
</html>
