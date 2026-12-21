@extends('layouts.app')
@section('title', 'Data Kendaraan')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px">
    <h1>Data Kendaraan</h1>
    <div class="actions" style="gap:8px">
        <form method="GET" action="{{ route('admin.vehicles.index') }}" style="display:flex;align-items:center;gap:6px">
            <label for="vehicle-search" class="sr-only">Cari kendaraan</label>
            <input id="vehicle-search" type="search" name="q" value="{{ $search }}" placeholder="Cari kendaraan..." aria-label="Cari nomor polisi, kendaraan, pemilik, atau telepon" style="width:200px;max-width:35vw;min-height:38px">
        </form>
        <a class="button primary" href="{{ route('admin.vehicles.create') }}">Tambah kendaraan</a>
    </div>
</div>
<div class="card table-wrap"><table><thead><tr><th>Nomor polisi</th><th>Kendaraan</th><th>Jenis</th><th>Pemilik</th><th>Telepon</th><th></th></tr></thead><tbody>
@forelse ($vehicles as $vehicle)<tr><td>{{ $vehicle->plate_number }}</td><td>{{ $vehicle->brand_model }}</td><td>{{ ucfirst($vehicle->vehicle_type) }}</td><td>{{ $vehicle->owner_name }}</td><td>{{ $vehicle->owner_phone ?: '—' }}</td><td><a href="{{ route('admin.vehicles.edit', $vehicle) }}">Edit</a></td></tr>
@empty <tr><td colspan="6" class="muted">{{ $search !== '' ? 'Kendaraan tidak ditemukan.' : 'Belum ada data kendaraan.' }}</td></tr> @endforelse
</tbody></table>{{ $vehicles->links('components.pagination') }}</div>
@endsection
