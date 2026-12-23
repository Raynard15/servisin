<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/servisin-ui.css') }}?v=22">
</head>
<body class="servisin-app">
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route(auth()->user()->role.'.dashboard') }}">
            <img src="{{ asset('images/servisin-logo.png') }}" alt="" onerror="this.style.display='none'">
            <span><strong>SERVISIN</strong><small>BENGKEL &amp; SERVIS</small></span>
        </a>

        <div class="sidebar-label">MENU UTAMA</div>
        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <a class="{{ request()->routeIs('admin.dashboard', 'kasir.dashboard', 'mekanik.dashboard') ? 'active' : '' }}" href="{{ route(auth()->user()->role.'.dashboard') }}">Dashboard</a>
            @if (in_array(auth()->user()->role, ['admin', 'kasir', 'mekanik'], true))
                <a class="{{ request()->routeIs('work-orders.*') ? 'active' : '' }}" href="{{ route('work-orders.index') }}">Work Order</a>
            @endif
            @if (in_array(auth()->user()->role, ['admin', 'kasir'], true))
                <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Laporan</a>
            @endif
            @if (auth()->user()->role === 'admin')
                <div class="sidebar-label sidebar-label-spaced">DATA BENGKEL</div>
                <a class="{{ request()->routeIs('admin.mechanics.*') ? 'active' : '' }}" href="{{ route('admin.mechanics.index') }}">Mekanik</a>
                <a class="{{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}" href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
                <details class="sidebar-dropdown" @if (request()->routeIs('admin.catalog-items.*', 'admin.services.*')) open @endif>
                    <summary class="{{ request()->routeIs('admin.catalog-items.*', 'admin.services.*') ? 'active' : '' }}">Inventory</summary>
                    <div class="sidebar-submenu">
                        <a class="{{ request()->routeIs('admin.catalog-items.*') ? 'active' : '' }}" href="{{ route('admin.catalog-items.index') }}">Sparepart</a>
                        <a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">Jasa</a>
                    </div>
                </details>
            @endif
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar dari akun</button></form>
            <div class="sidebar-footnote">Servisin · Operasional bengkel</div>
        </div>
    </aside>

    <div class="workspace">
        <header class="workspace-header">
            <div><span class="workspace-kicker">SERVISIN</span><strong>Ruang kerja</strong></div>
            <span class="workspace-account"><span class="account-name">{{ auth()->user()->name }}</span><i>{{ ucfirst(auth()->user()->role) }}</i></span>
        </header>
        <main class="page-main">
            @if (session('status')) <div class="flash" role="status">{{ session('status') }}</div> @endif
            @if ($errors->any()) <div class="error-list" role="alert"><strong>Periksa kembali:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
            @yield('content')
        </main>
    </div>
</div>
<script>
(() => {
    const integerDigits = (value) => value.replace(/\D/g, '');
    const numberParts = (input) => {
        const value = input.value.trim();
        if (input.dataset.numberFormat === 'integer' || input.dataset.numberFormat === 'rupiah') {
            return { integer: integerDigits(value), fraction: '', hasFraction: false };
        }

        let integerPart = value;
        let fractionPart = '';
        let hasFraction = false;
        const comma = value.lastIndexOf(',');
        const dot = value.lastIndexOf('.');
        if (comma >= 0) {
            integerPart = value.slice(0, comma);
            fractionPart = value.slice(comma + 1).replace(/\D/g, '').slice(0, 2);
            hasFraction = true;
        } else if (dot >= 0 && !/^\d{1,3}(?:\.\d{3})+$/.test(value)) {
            integerPart = value.slice(0, dot);
            fractionPart = value.slice(dot + 1).replace(/\D/g, '').slice(0, 2);
            hasFraction = true;
        }

        return { integer: integerDigits(integerPart), fraction: fractionPart, hasFraction };
    };
    const groupedInteger = (value) => value ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value)) : '';
    const displayValue = (input) => {
        const parts = numberParts(input);
        const integer = groupedInteger(parts.integer);
        return integer + (parts.hasFraction ? `,${parts.fraction}` : '');
    };
    const canonicalValue = (input) => {
        const parts = numberParts(input);
        return parts.integer + (parts.hasFraction ? `.${parts.fraction}` : '');
    };

    document.querySelectorAll('[data-number-format]').forEach((input) => { input.value = displayValue(input); });
    document.addEventListener('input', (event) => {
        if (event.target.matches('[data-number-format]')) event.target.value = displayValue(event.target);
    });
    document.addEventListener('submit', (event) => {
        event.target.querySelectorAll('[data-number-format]').forEach((input) => { input.value = canonicalValue(input); });
    }, true);
})();
</script>
<script>
document.querySelectorAll('[data-cash-amount]').forEach((input) => {
    const form = input.closest('form');
    const change = form?.querySelector('[data-cash-change]');
    const total = Number(input.dataset.cashTotal || 0);
    const format = (amount) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(amount);
    const digits = () => Number(input.value.replace(/\D/g, '') || 0);
    const update = () => {
        const value = digits();
        input.value = value ? format(value) : '';
        if (!change) return;
        change.classList.toggle('is-short', value < total);
        change.textContent = value < total
            ? `Kurang bayar: Rp ${format(total - value)}`
            : `Kembalian: Rp ${format(value - total)}`;
    };
    input.addEventListener('input', update);
    form?.addEventListener('submit', () => { input.value = String(digits()); });
    update();
});
</script>
</body>
</html>
