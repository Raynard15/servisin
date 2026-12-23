@extends('layouts.app')
@section('title', 'Detail Work Order')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px"><h1>{{ $workOrder->wo_number }}</h1><div class="actions"><a class="button primary" href="{{ route('work-orders.note', $workOrder) }}">Cetak nota</a><a class="button" href="{{ route('work-orders.index') }}">Kembali ke daftar</a></div></div>
<div class="card" style="margin-bottom:18px">
    @if ($workOrder->status === 'selesai' && $workOrder->payment_status === 'unpaid' && in_array(auth()->user()->role, ['admin', 'kasir'], true))
        <div class="card" style="margin-bottom:14px;padding:14px;background:#f8fafb">
            <form method="POST" action="{{ route('work-orders.payments.cash', $workOrder) }}" class="actions" style="align-items:end;gap:10px">
                @csrf
                <div style="width:220px"><label for="paid_amount">Uang diterima</label><div class="currency-input"><span aria-hidden="true">Rp</span><input id="paid_amount" name="paid_amount" type="text" inputmode="numeric" autocomplete="off" data-rupiah-input data-cash-amount data-cash-total="{{ (int) $workOrder->grand_total }}" value="{{ old('paid_amount', number_format((float) $workOrder->grand_total, 0, ',', '.')) }}" required></div><output class="cash-change" data-cash-change aria-live="polite"></output></div>
                <span class="muted">Total tagihan Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</span>
                <button class="primary" type="submit">Catat pembayaran</button>
            </form>
        </div>
    @endif
    @if (auth()->user()->role === 'admin')
        <div class="attention-row" style="margin-bottom:14px;padding:12px;background:#fff8ef;border:1px solid #f4d7b8;border-radius:8px">
            <div><strong class="attention-title">Koreksi status admin</strong><div class="attention-caption">Alasan diperlukan jika status diubah di luar alur normal. Catatan koreksi masuk ke riwayat WO.</div></div>
        </div>
        <form method="POST" action="{{ route('work-orders.status', $workOrder) }}" class="actions" style="margin-bottom:14px">
            @csrf @method('PATCH')
            <label for="admin-status">Status yang benar</label>
            <select id="admin-status" name="status" required>@foreach (['antre', 'dikerjakan', 'menunggu_part', 'selesai', 'batal'] as $statusOption)@if ($statusOption !== $workOrder->status)<option value="{{ $statusOption }}" @selected(old('status') === $statusOption)>{{ str_replace('_', ' ', ucfirst($statusOption)) }}</option>@endif @endforeach</select>
            <label for="correction_reason">Alasan koreksi (wajib untuk perubahan di luar alur normal)</label><textarea id="correction_reason" name="correction_reason" rows="2" maxlength="1000" style="width:100%;padding:10px;border:1px solid #cbd2dd;border-radius:8px;font:inherit">{{ old('correction_reason') }}</textarea>
            <button class="primary" type="submit">Koreksi status</button>
        </form>
    @elseif (in_array(auth()->user()->role, ['kasir', 'mekanik'], true) && !in_array($workOrder->status, ['selesai', 'batal'], true))
        @php($nextStatuses = ['antre' => ['dikerjakan', 'batal'], 'dikerjakan' => ['menunggu_part', 'selesai', 'batal'], 'menunggu_part' => ['dikerjakan', 'batal']][$workOrder->status] ?? [])
        <form method="POST" action="{{ route('work-orders.status', $workOrder) }}" class="actions" style="margin-bottom:14px">
            @csrf @method('PATCH')
            <label for="status">Ubah status servis</label>
            <select id="status" name="status" required>@foreach ($nextStatuses as $nextStatus)<option value="{{ $nextStatus }}">{{ str_replace('_', ' ', ucfirst($nextStatus)) }}</option>@endforeach</select>
            <button class="primary" type="submit">Simpan status</button>
        </form>
    @endif
    <div class="actions" style="justify-content:space-between"><strong>Status: {{ str_replace('_', ' ', ucfirst($workOrder->status)) }}</strong><span class="payment-status {{ $workOrder->payment_status === 'paid' ? 'payment-paid' : 'payment-unpaid' }}">{{ $workOrder->payment_status === 'paid' ? 'Lunas' : 'Belum dibayar' }}</span></div>
    @php($cashPayment = $workOrder->payments->firstWhere('status', 'paid'))
    @if ($cashPayment)
        <div class="payment-receipt-summary">Tunai diterima Rp {{ number_format((float) $cashPayment->paid_amount, 0, ',', '.') }} · Kembalian Rp {{ number_format((float) $cashPayment->change_amount, 0, ',', '.') }}</div>
    @endif
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-top:18px">
        <div><span class="muted">Kendaraan</span><br>{{ $workOrder->vehicle->plate_number }} — {{ $workOrder->vehicle->brand_model }}</div>
        <div><span class="muted">Pemilik</span><br>{{ $workOrder->vehicle->owner_name }}{{ $workOrder->vehicle->owner_phone ? ' · '.$workOrder->vehicle->owner_phone : '' }}</div>
        <div><span class="muted">Mekanik</span><br>{{ $workOrder->mechanic?->name ?: 'Belum ditentukan' }}</div>
        <div><span class="muted">Kasir</span><br>{{ $workOrder->cashier?->name ?: '—' }}</div>
        <div><span class="muted">Odometer</span><br>{{ $workOrder->odometer !== null ? number_format((int) $workOrder->odometer, 0, ',', '.') : '—' }} km</div>
        <div><span class="muted">Keluhan</span><br>{{ $workOrder->complaint ?: '—' }}</div>
        <div>
            <span class="muted">Komisi mekanik</span><br>
            @if (! $workOrder->mechanic)
                Tidak ada mekanik
            @elseif ($workOrder->status === 'selesai')
                Rp {{ number_format((float) $workOrder->mechanic_commission, 0, ',', '.') }}
                <br><small class="muted">@if ($workOrder->commission_rate_snapshot !== null)Tarif {{ number_format((float) $workOrder->commission_rate_snapshot, 2, ',', '.') }}% saat selesai.@else Snapshot tarif belum tersedia untuk WO lama.@endif</small>
            @else
                Belum dihitung<br><small class="muted">Tarif saat ini {{ number_format((float) $workOrder->mechanic->commission_rate, 2, ',', '.') }}%.</small>
            @endif
        </div>
    </div>
</div>
<div class="card table-wrap"><table><thead><tr><th>Item</th><th>Jenis</th><th>Jumlah WO</th><th>Stok inventory saat ini</th><th>Harga satuan</th><th>Subtotal</th></tr></thead><tbody>
@foreach ($workOrder->items as $line)<tr><td>{{ $line->catalogItem->code }} — {{ $line->catalogItem->name }}</td><td>{{ $line->item_type === 'service' ? 'Jasa' : 'Sparepart' }}</td><td>{{ number_format((int) $line->qty, 0, ',', '.') }} {{ $line->catalogItem->unit }}</td><td>{{ $line->item_type === 'part' ? number_format((int) $line->catalogItem->stock, 0, ',', '.').' '.$line->catalogItem->unit : '—' }}</td><td>Rp {{ number_format((float) $line->unit_price, 0, ',', '.') }}</td><td>Rp {{ number_format((float) $line->subtotal, 0, ',', '.') }}</td></tr>@endforeach
</tbody><tfoot>
<tr><th colspan="5">Total jasa</th><th>Rp {{ number_format((float) $workOrder->total_service, 0, ',', '.') }}</th></tr>
<tr><th colspan="5">Total sparepart</th><th>Rp {{ number_format((float) $workOrder->total_part, 0, ',', '.') }}</th></tr>
<tr><th colspan="5">Grand total</th><th>Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</th></tr>
</tfoot></table></div>
@if ($workOrder->statusHistories->isNotEmpty())
    <section class="card" style="margin-top:18px">
        <h2 style="font-size:1.1rem;margin-top:0">Riwayat status</h2>
        <div class="table-wrap"><table><thead><tr><th>Perubahan</th><th>Oleh</th><th>Waktu</th><th>Catatan</th></tr></thead><tbody>
            @foreach ($workOrder->statusHistories->sortByDesc('created_at') as $history)
                <tr><td>{{ str_replace('_', ' ', ucfirst($history->from_status)) }} → {{ str_replace('_', ' ', ucfirst($history->to_status)) }}</td><td>{{ $history->changedBy?->name ?? 'Sistem inventory' }}</td><td>{{ $history->created_at?->format('d/m/Y H:i') }}</td><td>{{ $history->reason ?: '—' }}</td></tr>
            @endforeach
        </tbody></table></div>
    </section>
@endif
@endsection
