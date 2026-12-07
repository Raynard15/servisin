@extends('layouts.app')
@section('title', 'Data Kendaraan')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px"><h1>Data Kendaraan</h1><a class="button primary" href="{{ route('admin.vehicles.create') }}">Tambah kendaraan</a></div>
<div class="card table-wrap"><table><thead><tr><th>Nomor polisi</th><th>Kendaraan</th><th>Jenis</th><th>Pemilik</th><th>Telepon</th><th></th></tr></thead><tbody>
@forelse ($vehicles as $vehicle)<tr><td>{{ $vehicle->plate_number }}</td><td>{{ $vehicle->brand_model }}</td><td>{{ ucfirst($vehicle->vehicle_type) }}</td><td>{{ $vehicle->owner_name }}</td><td>{{ $vehicle->owner_phone ?: '—' }}</td><td><a href="{{ route('admin.vehicles.edit', $vehicle) }}">Edit</a></td></tr>
@empty <tr><td colspan="6" class="muted">Belum ada data kendaraan.</td></tr> @endforelse
</tbody></table>{{ $vehicles->links('pagination::simple-default') }}</div>
@endsection
