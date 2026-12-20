@extends('layouts.app')
@section('title', 'Inventory Jasa')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px">
    <h1>Inventory Jasa</h1>
    <a class="button primary" href="{{ route('admin.services.create') }}">Tambah jasa</a>
</div>
<div class="card table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Nama jasa</th><th>Harga jasa</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($services as $service)
            <tr>
                <td>{{ $service->code }}</td>
                <td>{{ $service->name }}</td>
                <td>Rp {{ number_format((float) $service->selling_price, 0, ',', '.') }}</td>
                <td><a href="{{ route('admin.services.edit', $service) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">Belum ada jasa.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $services->links('components.pagination') }}
</div>
@endsection
