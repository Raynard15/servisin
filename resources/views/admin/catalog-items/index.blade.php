@extends('layouts.app')
@section('title', 'Inventory Jasa dan Sparepart')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px"><h1>Inventory Jasa dan Sparepart</h1><a class="button primary" href="{{ route('admin.catalog-items.create') }}">Tambah item</a></div>
<div class="card table-wrap"><table><thead><tr><th>Kode</th><th>Jenis</th><th>Nama</th><th>Harga jual</th><th>Stok</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($items as $item)
<tr>
    <td>{{ $item->code }}</td>
    <td>{{ $item->type === 'service' ? 'Jasa' : 'Sparepart' }}</td>
    <td>{{ $item->name }}</td>
    <td>Rp {{ number_format((float) $item->selling_price, 0, ',', '.') }}</td>
    <td>{{ $item->type === 'part' ? $item->stock.' '.$item->unit : '-' }}</td>
    <td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
    <td>@if ($item->type === 'part')<a href="{{ route('admin.catalog-items.stock', $item) }}">Kelola stok</a>@else<a href="{{ route('admin.catalog-items.edit', $item) }}">Edit</a>@endif</td>
</tr>
@empty <tr><td colspan="7" class="muted">Belum ada item inventory.</td></tr> @endforelse
</tbody></table>{{ $items->links('components.pagination') }}</div>
@endsection
