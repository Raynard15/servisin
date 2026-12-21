@extends('layouts.app')
@section('title', 'Inventory Jasa')
@section('content')
<div class="page-title-row">
    <h1>Inventory Jasa</h1>
    <div class="actions" style="gap:8px">
        <form method="GET" action="{{ route('admin.services.index') }}">
            <label for="service-search" class="sr-only">Cari jasa</label>
            <input id="service-search" type="search" name="q" value="{{ $search }}" placeholder="Cari jasa..." aria-label="Cari jasa berdasarkan nama atau kode" style="width:190px;max-width:30vw;min-height:38px">
        </form>
        <a class="button primary" href="{{ route('admin.services.create') }}">Tambah jasa</a>
    </div>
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
            <tr><td colspan="4" class="muted">{{ $search !== '' ? 'Jasa tidak ditemukan.' : 'Belum ada jasa.' }}</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $services->links('components.pagination') }}
</div>
@endsection
