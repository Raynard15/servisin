@extends('layouts.app')
@section('title', $title)
@section('content')
<style>
    .dash-head { display:flex;justify-content:space-between;align-items:flex-end;gap:18px;margin-bottom:22px; }
    .eyebrow { margin:0 0 7px;color:#008f82;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase; }
    .dash-subtitle { margin:8px 0 0;color:#718096; }
    .dash-date { color:#718096;font-size:13px;white-space:nowrap; }
    .stat-grid { display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:14px; }
    .stat-card { position:relative;overflow:hidden;padding:17px 18px;background:#fff;border:1px solid #e8edf2;border-radius:11px;box-shadow:0 3px 12px #14213708; }
    .stat-label { color:#718096;font-size:12px; }
    .stat-value { display:block;margin-top:7px;color:#102b4e;font-size:29px;font-weight:700;line-height:1.1;letter-spacing:-.04em; }
    .stat-note { margin-top:7px;color:#8592a3;font-size:11px; }
    .stat-card.primary-stat { border-top:3px solid #f36b21; }
    .stat-card:nth-child(3) { border-top:3px solid #00a896; }
    .info-grid { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-bottom:22px; }
    .info-card { display:flex;justify-content:space-between;align-items:center;padding:13px 16px;border:1px solid #e8edf2;border-radius:10px;background:#fff;box-shadow:0 3px 12px #14213708; }
    .info-card span { color:#718096;font-size:12px; }.info-card strong { color:#102b4e;font-size:18px; }
    .section-head { display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px; }
    .section-head h2 { margin:0;font-size:16px; }.section-head a { font-size:12px;font-weight:600; }
    .dash-columns { display:grid;grid-template-columns:minmax(0,1.8fr) minmax(260px,.85fr);gap:18px;align-items:start; }
    .table-card { padding:5px 16px 13px; }.wo-number { color:#1769aa;font-weight:650;white-space:nowrap; }.subline { display:block;color:#8592a3;font-size:11px; }
    .status { display:inline-block;padding:4px 8px;border-radius:99px;background:#eff4f8;color:#536579;font-size:11px;white-space:nowrap; }
    .status-antre { background:#fff3e9;color:#b95517; }.status-dikerjakan { background:#e5f6f3;color:#007f73; }.status-menunggu_part { background:#fff0e5;color:#a75a1b; }.status-selesai { background:#eaf6ee;color:#247345; }.status-batal { background:#f2f3f5;color:#6d7784; }
    .attention-card { margin-bottom:14px; }.attention-row { display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #edf1f5; }.attention-row:last-child { border:0;padding-bottom:0; }.attention-row:first-child { padding-top:0; }
    .attention-title { color:#33465d;font-weight:600; }.attention-caption { color:#8995a4;font-size:11px; }.attention-count { color:#102b4e;font-size:18px;font-weight:700; }
    .stock-list { list-style:none;margin:0;padding:0; }.stock-list li { display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #edf1f5; }.stock-list li:last-child { border:0;padding-bottom:0; }.stock-name { color:#33465d;font-weight:600; }.stock-code { display:block;color:#8995a4;font-size:11px; }.stock-qty { align-self:center;color:#a75a1b;font-weight:650;white-space:nowrap; }
    .empty-state { padding:24px 12px;text-align:center;color:#8592a3; }
    .sr-only { position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0; }
    @media(max-width:950px){.stat-grid{grid-template-columns:repeat(2,minmax(0,1fr));}.dash-columns{grid-template-columns:1fr;}}
    @media(max-width:560px){.dash-head{align-items:flex-start;flex-direction:column}.stat-grid{gap:9px}.stat-card{padding:14px}.stat-value{font-size:25px}.info-grid{gap:8px}.info-card{align-items:flex-start;flex-direction:column;gap:5px;padding:12px}.date-hide{display:none}}
</style>

<div class="dash-head">
    <div><p class="eyebrow">Servisin / Operasional bengkel</p><h1>{{ $title }}</h1><p class="dash-subtitle">Halo, {{ auth()->user()->name }}. Berikut kondisi pekerjaan bengkel saat ini.</p></div>
    <div class="dash-date">{{ $dateLabel }}</div>
</div>

<section class="stat-grid" aria-label="Ringkasan work order">
    <div class="stat-card primary-stat"><span class="stat-label">Total work order</span><strong class="stat-value">{{ number_format($workOrderCount) }}</strong><div class="stat-note">Work order tercatat</div></div>
    <div class="stat-card"><span class="stat-label">Antrean</span><strong class="stat-value">{{ number_format($waitingCount) }}</strong><div class="stat-note">Menunggu dikerjakan</div></div>
    <div class="stat-card"><span class="stat-label">Sedang dikerjakan</span><strong class="stat-value">{{ number_format($workingCount) }}</strong><div class="stat-note">Dalam penanganan mekanik</div></div>
    <div class="stat-card"><span class="stat-label">Menunggu sparepart</span><strong class="stat-value">{{ number_format($waitingPartCount) }}</strong><div class="stat-note">Pekerjaan tertahan part</div></div>
</section>

<section class="info-grid" aria-label="Ringkasan data bengkel">
    <div class="info-card"><span>Kendaraan pelanggan</span><strong>{{ number_format($vehicleCount) }}</strong></div>
    <div class="info-card"><span>Mekanik aktif</span><strong>{{ number_format($mechanicCount) }}</strong></div>
    <div class="info-card"><span>Item inventory aktif</span><strong>{{ number_format($catalogCount) }}</strong></div>
</section>

<div class="dash-columns">
    <section>
        <div class="section-head"><h2>{{ auth()->user()->role === 'mekanik' ? 'Tugas Work Order Saya' : 'Work order terbaru' }}</h2>@if (in_array(auth()->user()->role, ['admin', 'kasir', 'mekanik'], true))<a href="{{ route('work-orders.index') }}">Lihat semua &rarr;</a>@endif</div>
        <div class="card table-card table-wrap"><table><thead><tr><th>No. WO</th><th>Kendaraan / pelanggan</th>@if (auth()->user()->role !== 'mekanik')<th>Mekanik</th>@endif<th>Status</th>@if (auth()->user()->role === 'mekanik')<th>Keluhan / item jasa & sparepart</th>@else<th>Total</th>@endif</tr></thead><tbody>
            @forelse ($recentWorkOrders as $workOrder)
                <tr>
                    <td><a class="wo-number" href="{{ route('work-orders.show', $workOrder) }}">{{ $workOrder->wo_number }}</a><span class="subline">{{ $workOrder->created_at?->format('d/m/Y H:i') }}</span></td>
                    <td>{{ $workOrder->vehicle->brand_model }}<span class="subline">{{ $workOrder->vehicle->plate_number }} &middot; {{ $workOrder->vehicle->owner_name }}</span></td>
                    @if (auth()->user()->role !== 'mekanik')<td>{{ $workOrder->mechanic?->name ?: 'Belum ditentukan' }}</td>@endif
                    <td><span class="status status-{{ $workOrder->status }}">{{ str_replace('_', ' ', ucfirst($workOrder->status)) }}</span></td>
                    @if (auth()->user()->role === 'mekanik')<td>{{ $workOrder->complaint ?: 'Tidak ada keluhan' }}<span class="subline">@foreach ($workOrder->items as $item){{ $item->catalogItem->name }} ({{ $item->qty }})@if (!$loop->last), @endif @endforeach</span></td>@else<td>Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</td>@endif
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty-state">{{ auth()->user()->role === 'mekanik' ? 'Belum ada WO yang ditugaskan kepada Anda.' : 'Belum ada work order. Data akan muncul di sini setelah WO pertama dibuat.' }}</div></td></tr>
            @endforelse
        </tbody></table></div>
    </section>

    <aside>
        <div class="section-head"><h2>Perlu perhatian</h2></div>
        <div class="card attention-card">
            <div class="attention-row attention-unpaid"><div><div class="attention-title">Belum dibayar</div><div class="attention-caption">Work order dengan tagihan terbuka</div></div><strong class="attention-count">{{ number_format($unpaidCount) }}</strong></div>
            <div class="attention-row attention-stock"><div><div class="attention-title">Stok menipis</div><div class="attention-caption">Sparepart pada atau di bawah batas minimum</div></div><strong class="attention-count">{{ $lowStockCount }}</strong></div>
        </div>
        @if (auth()->user()->role === 'admin')
            <div class="section-head"><h2>Belum ditugaskan ({{ number_format($unassignedWorkOrderCount) }})</h2><a href="{{ route('work-orders.index') }}">Semua WO &rarr;</a></div>
            <div class="card attention-card">
                @forelse ($unassignedWorkOrders as $unassignedWorkOrder)
                    <div class="attention-row" style="display:block">
                        <div style="display:flex;justify-content:space-between;gap:10px;align-items:start">
                            <span><a class="wo-number" href="{{ route('work-orders.show', $unassignedWorkOrder) }}">{{ $unassignedWorkOrder->wo_number }}</a><span class="subline">{{ $unassignedWorkOrder->vehicle->plate_number }} · {{ $unassignedWorkOrder->vehicle->brand_model }}</span></span>
                            <span class="status status-{{ $unassignedWorkOrder->status }}">{{ str_replace('_', ' ', ucfirst($unassignedWorkOrder->status)) }}</span>
                        </div>
                        @if ($activeMechanics->isNotEmpty())
                            <form method="POST" action="{{ route('work-orders.assign-mechanic', $unassignedWorkOrder) }}" class="actions" style="margin-top:10px">
                                @csrf @method('PATCH')
                                <label class="sr-only" for="mechanic-{{ $unassignedWorkOrder->id }}">Pilih mekanik untuk {{ $unassignedWorkOrder->wo_number }}</label>
                                <select id="mechanic-{{ $unassignedWorkOrder->id }}" name="mechanic_id" required style="flex:1;min-width:150px"><option value="">Pilih mekanik</option>@foreach ($activeMechanics as $mechanic)<option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>@endforeach</select>
                                <button class="primary" type="submit">Tugaskan</button>
                            </form>
                        @else
                            <div class="attention-caption" style="margin-top:8px">Tambahkan atau tautkan akun login mekanik yang aktif di menu Mekanik.</div>
                        @endif
                    </div>
                @empty
                    <div class="empty-state">Semua work order aktif sudah memiliki mekanik.</div>
                @endforelse
            </div>
        @endif
        <div class="section-head"><h2>Stok perlu dicek</h2>@if (auth()->user()->role === 'admin')<a href="{{ route('admin.catalog-items.index') }}">Inventory &rarr;</a>@endif</div>
        <div class="card">
            @forelse ($lowStockItems as $item)
                <ul class="stock-list"><li><span><span class="stock-name">{{ $item->name }}</span><span class="stock-code">{{ $item->code }}</span>@if (auth()->user()->role === 'admin')<a class="stock-code" href="{{ route('admin.catalog-items.stock', $item) }}">Kelola stok</a>@endif</span><span class="stock-qty">{{ $item->stock }} {{ $item->unit }}</span></li></ul>
            @empty
                <div class="empty-state">Tidak ada sparepart yang perlu restock.</div>
            @endforelse
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'kasir'], true))
            <a class="button primary" href="{{ route('work-orders.create') }}" style="display:block;margin-top:14px;text-align:center">+ Buat work order</a>
        @endif
    </aside>
</div>
@endsection
