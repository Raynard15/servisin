@extends('layouts.app')
@section('title', 'Inventory Jasa dan Sparepart')
@section('content')
<div class="page-title-row">
    <h1>{{ $lowStockOnly ? 'Sparepart stok menipis' : 'Inventory Sparepart' }}</h1>
    <div class="actions" style="gap:8px">
        <form method="GET" action="{{ route('admin.catalog-items.index') }}">
            <label for="part-search" class="sr-only">Cari sparepart</label>
            <input id="part-search" type="search" name="q" value="{{ $search }}" placeholder="Cari sparepart..." aria-label="Cari sparepart berdasarkan nama atau kode" style="width:190px;max-width:30vw;min-height:38px">
            @if ($lowStockOnly)<input type="hidden" name="low_stock" value="1">@endif
        </form>
        @if ($lowStockOnly)<a class="button" href="{{ route('admin.catalog-items.index') }}">Hapus filter stok</a>@endif
        <a class="button primary" href="{{ route('admin.catalog-items.create') }}">Tambah item</a>
    </div>
</div>
<div class="card table-wrap"><table><thead><tr><th>Kode</th><th>Jenis</th><th>Nama</th><th>Harga jual</th><th>Stok</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($items as $item)
<tr>
    <td>{{ $item->code }}</td>
    <td>{{ $item->type === 'service' ? 'Jasa' : 'Sparepart' }}</td>
    <td>{{ $item->name }}</td>
    <td>Rp {{ number_format((float) $item->selling_price, 0, ',', '.') }}</td>
    <td>{{ $item->type === 'part' ? number_format((int) $item->stock, 0, ',', '.').' '.$item->unit : '-' }}</td>
    <td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
    <td>@if ($item->type === 'part')<a href="{{ route('admin.catalog-items.stock', $item) }}">Kelola stok</a>@else<a href="{{ route('admin.catalog-items.edit', $item) }}">Edit</a>@endif</td>
</tr>
@empty <tr><td colspan="7" class="muted">{{ $lowStockOnly ? 'Tidak ada sparepart aktif yang stoknya menipis.' : ($search !== '' ? 'Sparepart tidak ditemukan.' : 'Belum ada item inventory.') }}</td></tr> @endforelse
</tbody></table>{{ $items->links('components.pagination') }}</div>
@endsection
