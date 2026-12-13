@extends('layouts.app')
@section('title', 'Detail Work Order')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px"><h1>{{ $workOrder->wo_number }}</h1><a class="button" href="{{ route('work-orders.index') }}">Kembali ke daftar</a></div>
<div class="card" style="margin-bottom:18px">
    @if ($workOrder->status === 'selesai' && $workOrder->payment_status === 'unpaid' && in_array(auth()->user()->role, ['admin', 'kasir'], true))
        <div class="actions" style="justify-content:flex-end;margin-bottom:14px">
            <button class="primary" type="button" disabled title="Fungsi pembayaran akan tersedia pada tahap berikutnya">Bayar (segera hadir)</button>
        </div>
    @endif
    @if (in_array(auth()->user()->role, ['admin', 'mekanik'], true) && !in_array($workOrder->status, ['selesai', 'batal'], true))
        @php($nextStatuses = ['antre' => ['dikerjakan', 'batal'], 'dikerjakan' => ['menunggu_part', 'selesai', 'batal'], 'menunggu_part' => ['dikerjakan', 'batal']][$workOrder->status] ?? [])
        <form method="POST" action="{{ route('work-orders.status', $workOrder) }}" class="actions" style="margin-bottom:14px">
            @csrf @method('PATCH')
            <label for="status">Ubah status servis</label>
            <select id="status" name="status" required>@foreach ($nextStatuses as $nextStatus)<option value="{{ $nextStatus }}">{{ str_replace('_', ' ', ucfirst($nextStatus)) }}</option>@endforeach</select>
            <button class="primary" type="submit">Simpan status</button>
        </form>
    @endif
    <div class="actions" style="justify-content:space-between"><strong>Status: {{ str_replace('_', ' ', ucfirst($workOrder->status)) }}</strong><span>Pembayaran: {{ ucfirst($workOrder->payment_status) }}</span></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-top:18px">
        <div><span class="muted">Kendaraan</span><br>{{ $workOrder->vehicle->plate_number }} — {{ $workOrder->vehicle->brand_model }}</div>
        <div><span class="muted">Pemilik</span><br>{{ $workOrder->vehicle->owner_name }}{{ $workOrder->vehicle->owner_phone ? ' · '.$workOrder->vehicle->owner_phone : '' }}</div>
        <div><span class="muted">Mekanik</span><br>{{ $workOrder->mechanic?->name ?: 'Belum ditentukan' }}</div>
        <div><span class="muted">Kasir</span><br>{{ $workOrder->cashier?->name ?: '—' }}</div>
        <div><span class="muted">Odometer</span><br>{{ $workOrder->odometer ?? '—' }}</div>
        <div><span class="muted">Keluhan</span><br>{{ $workOrder->complaint ?: '—' }}</div>
    </div>
</div>
<div class="card table-wrap"><table><thead><tr><th>Item</th><th>Jenis</th><th>Jumlah</th><th>Harga satuan</th><th>Subtotal</th></tr></thead><tbody>
@foreach ($workOrder->items as $line)<tr><td>{{ $line->catalogItem->code }} — {{ $line->catalogItem->name }}</td><td>{{ $line->item_type === 'service' ? 'Jasa' : 'Sparepart' }}</td><td>{{ $line->qty }} {{ $line->catalogItem->unit }}</td><td>Rp {{ number_format((float) $line->unit_price, 0, ',', '.') }}</td><td>Rp {{ number_format((float) $line->subtotal, 0, ',', '.') }}</td></tr>@endforeach
</tbody><tfoot>
<tr><th colspan="4">Total jasa</th><th>Rp {{ number_format((float) $workOrder->total_service, 0, ',', '.') }}</th></tr>
<tr><th colspan="4">Total sparepart</th><th>Rp {{ number_format((float) $workOrder->total_part, 0, ',', '.') }}</th></tr>
<tr><th colspan="4">Grand total</th><th>Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</th></tr>
</tfoot></table></div>
@endsection
