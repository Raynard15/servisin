@extends('layouts.app')
@section('title', 'Work Order')
@section('content')
<h1>Work Order</h1>
<p><a class="button primary" href="{{ route('work-orders.create') }}">Buat Work Order</a></p>
<div class="card table-wrap">
    <table>
        <tr><th>Nomor</th><th>Kendaraan</th><th>Mekanik</th><th>Status</th><th>Total</th></tr>
        @forelse ($orders as $order)
            <tr>
                <td><a href="{{ route('work-orders.show', $order) }}">{{ $order->wo_number }}</a></td>
                <td>{{ $order->vehicle->plate_number }}</td>
                <td>{{ $order->mechanic?->name ?? '-' }}</td>
                <td>{{ $order->status }}</td>
                <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada Work Order.</td></tr>
        @endforelse
    </table>
</div>
{{ $orders->links('pagination::simple-default') }}
@endsection
