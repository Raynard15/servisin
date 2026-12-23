@extends('layouts.app')
@section('title', 'Work Order')
@section('content')
<div class="page-title-row">
    <h1>Work Order</h1>
    <div class="actions" style="gap:8px">
        <form method="GET" action="{{ route('work-orders.index') }}" class="actions" style="gap:6px">
            <label for="work-order-search" class="sr-only">Cari work order</label>
            <input id="work-order-search" type="search" name="q" value="{{ $search }}" placeholder="Cari work order..." aria-label="Cari nomor WO, kendaraan, pemilik, atau mekanik" style="width:190px;max-width:30vw;min-height:38px">
            <details class="work-order-filter {{ $status !== '' || $paymentStatus !== '' ? 'has-filter' : '' }}">
                <summary aria-label="Filter work order berdasarkan status dan pembayaran" title="Filter work order">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10m-7 6h4" /></svg>
                </summary>
                <nav class="work-order-filter-menu" aria-label="Filter status dan pembayaran work order">
                    <span class="work-order-filter-heading">Status servis</span>
                    <a class="{{ $status === '' ? 'selected' : '' }}" href="{{ route('work-orders.index', ['q' => $search, 'payment_status' => $paymentStatus ?: null]) }}">Semua status</a>
                    @foreach (['antre' => 'Antre', 'dikerjakan' => 'Dikerjakan', 'menunggu_part' => 'Menunggu sparepart', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $statusValue => $statusLabel)
                        <a class="{{ $status === $statusValue ? 'selected' : '' }}" href="{{ route('work-orders.index', ['q' => $search, 'status' => $statusValue, 'payment_status' => $paymentStatus ?: null]) }}">{{ $statusLabel }}</a>
                    @endforeach
                    <span class="work-order-filter-heading">Pembayaran</span>
                    <a class="{{ $paymentStatus === '' ? 'selected' : '' }}" href="{{ route('work-orders.index', ['q' => $search, 'status' => $status ?: null]) }}">Semua pembayaran</a>
                    <a class="{{ $paymentStatus === 'paid' ? 'selected' : '' }}" href="{{ route('work-orders.index', ['q' => $search, 'status' => $status ?: null, 'payment_status' => 'paid']) }}">Sudah bayar</a>
                    <a class="{{ $paymentStatus === 'unpaid' ? 'selected' : '' }}" href="{{ route('work-orders.index', ['q' => $search, 'status' => $status ?: null, 'payment_status' => 'unpaid']) }}">Belum bayar</a>
                </nav>
            </details>
        </form>
        @if (in_array(auth()->user()->role, ['admin', 'kasir'], true))<a class="button primary" href="{{ route('work-orders.create') }}">Buat work order</a>@endif
    </div>
</div>
<div class="card table-wrap"><table class="work-order-table"><thead><tr><th>Nomor</th><th>Kendaraan</th><th>Pemilik</th><th>Mekanik</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>
@forelse ($workOrders as $workOrder)
    @php
        $nextStatus = match ($workOrder->status) {
            'antre' => 'dikerjakan',
            'dikerjakan', 'menunggu_part' => $workOrder->status === 'dikerjakan' ? 'selesai' : 'dikerjakan',
            default => null,
        };
        $nextActionLabel = match ($workOrder->status) {
            'antre' => 'Mulai',
            'dikerjakan' => 'Selesai',
            'menunggu_part' => 'Lanjutkan',
            default => null,
        };
    @endphp
    <tr>
        <td>{{ $workOrder->wo_number }}</td>
        <td>{{ $workOrder->vehicle->plate_number }} — {{ $workOrder->vehicle->brand_model }}</td>
        <td>{{ $workOrder->vehicle->owner_name }}</td>
        <td>{{ $workOrder->mechanic?->name ?: 'Belum ditentukan' }}</td>
        <td>
            <div class="work-order-status-cell">
                <details class="work-order-row-dropdown">
                    <summary>
                        <span class="status status-{{ $workOrder->status }}">{{ str_replace('_', ' ', ucfirst($workOrder->status)) }}</span>
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4" /></svg>
                    </summary>
                    @if ($workOrder->status === 'selesai')
                        <span class="payment-status payment-status-under {{ $workOrder->payment_status === 'paid' ? 'payment-paid' : 'payment-unpaid' }}">
                            {{ $workOrder->payment_status === 'paid' ? 'Lunas' : 'Belum dibayar' }}
                        </span>
                    @endif
                    <div class="work-order-row-menu">
                        @if ($nextStatus)
                            <form method="POST" action="{{ route('work-orders.status', $workOrder) }}" class="quick-status-form">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $nextStatus }}">
                                <button class="quick-status-button" type="submit">{{ $nextActionLabel }}</button>
                            </form>
                        @endif
                        @if ($workOrder->status === 'selesai' && $workOrder->payment_status !== 'paid' && in_array(auth()->user()->role, ['admin', 'kasir'], true))
                            <details class="quick-payment">
                                <summary>Bayar tunai</summary>
                                <form method="POST" action="{{ route('work-orders.payments.cash', $workOrder) }}">
                                    @csrf
                                    <label for="paid-amount-{{ $workOrder->id }}">Uang diterima</label>
                                    <div class="currency-input"><span aria-hidden="true">Rp</span><input id="paid-amount-{{ $workOrder->id }}" name="paid_amount" type="text" inputmode="numeric" autocomplete="off" data-rupiah-input data-cash-amount data-cash-total="{{ (int) $workOrder->grand_total }}" value="{{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}" required></div>
                                    <small>Total tagihan: Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</small>
                                    <output class="cash-change" data-cash-change aria-live="polite"></output>
                                    <button class="quick-status-button" type="submit">Catat pembayaran</button>
                                </form>
                            </details>
                        @endif
                    </div>
                </details>
            </div>
        </td>
        <td>Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</td>
        <td><a href="{{ route('work-orders.show', $workOrder) }}">Detail</a></td>
    </tr>
@empty
    <tr><td colspan="7" class="muted">{{ $search !== '' || $status !== '' || $paymentStatus !== '' ? 'Work order tidak ditemukan.' : 'Belum ada work order.' }}</td></tr>
@endforelse
</tbody></table>{{ $workOrders->links('components.pagination') }}</div>
@endsection
