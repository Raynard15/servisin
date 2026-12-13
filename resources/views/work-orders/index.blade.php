@extends('layouts.app')
@section('title', 'Work Order')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px"><h1>Work Order</h1>@if (in_array(auth()->user()->role, ['admin', 'kasir'], true))<a class="button primary" href="{{ route('work-orders.create') }}">Buat work order</a>@endif</div>
<div class="card table-wrap"><table><thead><tr><th>Nomor</th><th>Kendaraan</th><th>Pemilik</th><th>Mekanik</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>
@forelse ($workOrders as $workOrder)
<tr><td>{{ $workOrder->wo_number }}</td><td>{{ $workOrder->vehicle->plate_number }} — {{ $workOrder->vehicle->brand_model }}</td><td>{{ $workOrder->vehicle->owner_name }}</td><td>{{ $workOrder->mechanic?->name ?: 'Belum ditentukan' }}</td><td>{{ str_replace('_', ' ', ucfirst($workOrder->status)) }}</td><td>Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</td><td><a href="{{ route('work-orders.show', $workOrder) }}">Detail</a></td></tr>
@empty <tr><td colspan="7" class="muted">Belum ada work order.</td></tr> @endforelse
</tbody></table>{{ $workOrders->links('pagination::simple-default') }}</div>
@endsection
