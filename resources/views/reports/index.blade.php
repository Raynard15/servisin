@extends('layouts.app')
@section('title', 'Laporan Operasional')
@section('content')
<div class="page-title-row"><h1>Laporan Operasional</h1></div>
<form method="GET" action="{{ route('reports.index') }}" class="card report-filters">
    <div><label for="report-from">Dari tanggal</label><input id="report-from" name="from" type="date" value="{{ $filters['from'] }}" required></div>
    <div><label for="report-to">Sampai tanggal</label><input id="report-to" name="to" type="date" value="{{ $filters['to'] }}" required></div>
    <div><label for="report-status">Status servis</label><select id="report-status" name="status"><option value="">Semua status</option>@foreach (['antre' => 'Antre', 'dikerjakan' => 'Dikerjakan', 'menunggu_part' => 'Menunggu sparepart', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
    <div><label for="report-payment">Pembayaran</label><select id="report-payment" name="payment_status"><option value="">Semua pembayaran</option><option value="paid" @selected(($filters['payment_status'] ?? '') === 'paid')>Sudah bayar</option><option value="unpaid" @selected(($filters['payment_status'] ?? '') === 'unpaid')>Belum bayar</option></select></div>
    <div><label for="report-mechanic">Mekanik</label><select id="report-mechanic" name="mechanic_id"><option value="">Semua mekanik</option>@foreach ($mechanics as $mechanic)<option value="{{ $mechanic->id }}" @selected((string) ($filters['mechanic_id'] ?? '') === (string) $mechanic->id)>{{ $mechanic->name }}</option>@endforeach</select></div>
    <button class="primary" type="submit">Tampilkan laporan</button>
</form>
<div class="report-summary">
    <article class="card"><span>Jumlah WO pada periode</span><strong>{{ number_format($workOrderCount, 0, ',', '.') }}</strong></article>
    <article class="card"><span>Nilai WO selesai</span><strong>Rp {{ number_format((float) $completedValue, 0, ',', '.') }}</strong></article>
    <article class="card"><span>Pembayaran tunai masuk</span><strong>Rp {{ number_format((float) $cashReceived, 0, ',', '.') }}</strong></article>
    <article class="card"><span>Tagihan selesai belum dibayar</span><strong>Rp {{ number_format((float) $outstandingValue, 0, ',', '.') }}</strong></article>
</div>
<div class="card table-wrap"><table><thead><tr><th>Tanggal</th><th>Nomor WO</th><th>Kendaraan / Pemilik</th><th>Mekanik</th><th>Status servis</th><th>Pembayaran</th><th>Total</th><th></th></tr></thead><tbody>
@forelse ($workOrders as $workOrder)
    <tr><td>{{ $workOrder->created_at->format('d/m/Y') }}</td><td>{{ $workOrder->wo_number }}</td><td>{{ $workOrder->vehicle->plate_number }} — {{ $workOrder->vehicle->owner_name }}</td><td>{{ $workOrder->mechanic?->name ?: 'Belum ditentukan' }}</td><td>{{ str_replace('_', ' ', ucfirst($workOrder->status)) }}</td><td><span class="payment-status {{ $workOrder->payment_status === 'paid' ? 'payment-paid' : 'payment-unpaid' }}">{{ $workOrder->payment_status === 'paid' ? 'Lunas' : 'Belum dibayar' }}</span></td><td>Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</td><td><a href="{{ route('work-orders.show', $workOrder) }}">Detail</a></td></tr>
@empty
    <tr><td colspan="8" class="muted">Tidak ada work order untuk filter ini.</td></tr>
@endforelse
</tbody></table>{{ $workOrders->links('components.pagination') }}</div>
@endsection
