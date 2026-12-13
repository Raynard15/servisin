@extends('layouts.app')
@section('title', $order->wo_number)
@section('content')
<h1>{{ $order->wo_number }}</h1>
<div class="card">
    <p>Kendaraan: {{ $order->vehicle->plate_number }} ({{ $order->vehicle->brand_model }}), {{ $order->vehicle->owner_name }}</p>
    <p>Mekanik: {{ $order->mechanic?->name ?? '-' }}</p>
    <p>Dibuat oleh: {{ $order->cashier?->name ?? '-' }}</p>
    <p>Keluhan: {{ $order->complaint }}</p>
    <p>Odometer: {{ $order->odometer ?? '-' }}</p>
    <p>Status: {{ $order->status }}, pembayaran: {{ $order->payment_status }}</p>
    <div class="table-wrap">
        <table>
            <tr><th>Item</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
            @foreach ($order->items as $line)
                <tr>
                    <td>{{ $line->catalogItem->name }}</td>
                    <td>{{ $line->qty }}</td>
                    <td>Rp {{ number_format($line->unit_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($line->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
    </div>
    <p>Total jasa: Rp {{ number_format($order->total_service, 0, ',', '.') }}</p>
    <p>Total sparepart: Rp {{ number_format($order->total_part, 0, ',', '.') }}</p>
    <p><strong>Grand total: Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong></p>
</div>
<p><a href="{{ route('work-orders.index') }}">Kembali ke daftar</a></p>
@endsection
