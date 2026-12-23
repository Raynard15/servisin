@extends('layouts.app')
@section('title', $item->exists ? 'Edit Item Inventory' : 'Tambah Item Inventory')
@section('content')
<h1>{{ $item->exists ? 'Edit Item Inventory' : 'Tambah Item Inventory' }}</h1>
<form class="card" method="POST" action="{{ $item->exists ? route('admin.catalog-items.update', $item) : route('admin.catalog-items.store') }}">
    @csrf @if ($item->exists) @method('PUT') @endif
    <label for="code">Kode</label><input id="code" name="code" value="{{ old('code', $item->code) }}" maxlength="255" required>
    <label for="type">Jenis item</label><select id="type" name="type" required><option value="service" @selected(old('type', $item->type) === 'service')>Jasa</option><option value="part" @selected(old('type', $item->type) === 'part')>Sparepart</option></select>
    <label for="name">Nama</label><input id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="255" required>
    <label for="unit">Satuan (contoh: jasa, pcs, botol)</label><input id="unit" name="unit" value="{{ old('unit', $item->unit) }}" maxlength="255" required>
    <label for="cost_price">Harga modal</label><div class="currency-input"><span aria-hidden="true">Rp</span><input id="cost_price" name="cost_price" type="text" inputmode="numeric" data-number-format="rupiah" value="{{ number_format((float) old('cost_price', $item->cost_price ?? 0), 0, ',', '.') }}" required></div>
    <label for="selling_price">Harga jual</label><div class="currency-input"><span aria-hidden="true">Rp</span><input id="selling_price" name="selling_price" type="text" inputmode="numeric" data-number-format="rupiah" value="{{ number_format((float) old('selling_price', $item->selling_price ?? 0), 0, ',', '.') }}" required></div>
    @if (!$item->exists)
        <label for="stock">Stok awal sparepart</label><input id="stock" name="stock" type="text" inputmode="numeric" data-number-format="integer" value="{{ number_format((float) old('stock', 0), 0, ',', '.') }}" required>
    @elseif ($item->type === 'part')
        <p>Stok saat ini: <strong>{{ number_format((int) $item->stock, 0, ',', '.') }} {{ $item->unit }}</strong>. Perubahan stok dicatat melalui halaman kelola stok.</p>
    @endif
    <label for="min_stock">Batas minimum stok</label><input id="min_stock" name="min_stock" type="text" inputmode="numeric" data-number-format="integer" value="{{ number_format((float) old('min_stock', $item->min_stock ?? 5), 0, ',', '.') }}" required>
    <div class="check"><input type="hidden" name="is_active" value="0"><input id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $item->exists ? $item->is_active : true))><label for="is_active">Item aktif</label></div>
    <div class="actions"><button class="primary" type="submit">Simpan</button>@if ($item->exists && $item->type === 'part')<a class="button" href="{{ route('admin.catalog-items.stock', $item) }}">Kelola stok</a>@endif<a class="button" href="{{ route('admin.catalog-items.index') }}">Kembali</a></div>
</form>
@endsection
