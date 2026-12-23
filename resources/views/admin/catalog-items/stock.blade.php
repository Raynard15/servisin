@extends('layouts.app')
@section('title', 'Kelola Stok Inventory')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px">
    <div><h1 style="margin-bottom:6px">Kelola stok: {{ $item->name }}</h1><p class="muted" style="margin:0">{{ $item->code }} · Stok saat ini: <strong>{{ number_format((int) $item->stock, 0, ',', '.') }} {{ $item->unit }}</strong></p></div>
    <a class="button" href="{{ route('admin.catalog-items.index') }}">Kembali ke inventory</a>
</div>

<form class="card" method="POST" action="{{ route('admin.catalog-items.stock-movements.store', $item) }}" style="margin-bottom:18px">
    @csrf
    <h2 style="margin-top:0">Catat stok masuk atau keluar</h2>
    <label for="movement_type">Jenis pergerakan</label><select id="movement_type" name="type" required><option value="in" @selected(old('type') === 'in')>Stok masuk</option><option value="out" @selected(old('type') === 'out')>Stok keluar / penyesuaian</option></select>
    <label for="quantity">Jumlah ({{ $item->unit }})</label><input id="quantity" name="quantity" type="text" inputmode="numeric" data-number-format="integer" value="{{ old('quantity') !== null ? number_format((float) old('quantity'), 0, ',', '.') : '' }}" required>
    <label for="note">Alasan / catatan</label><textarea id="note" name="note" maxlength="1000" rows="3" required>{{ old('note') }}</textarea>
    <div class="actions"><button class="primary" type="submit">Simpan pergerakan</button></div>
</form>

<section class="card table-wrap" style="margin-bottom:18px">
    <h2 style="margin-top:0">Riwayat pergerakan stok</h2>
    <table><thead><tr><th>Waktu</th><th>Pergerakan</th><th>Jumlah</th><th>Saldo</th><th>Catatan / WO</th><th>Oleh</th></tr></thead><tbody>
    @forelse ($movements as $movement)
        <tr><td>{{ $movement->created_at?->format('d/m/Y H:i') }}</td><td>{{ ['in' => 'Masuk', 'out' => 'Keluar', 'work_order_out' => 'Dipakai WO', 'work_order_return' => 'Dikembalikan WO'][$movement->type] ?? $movement->type }}</td><td>{{ number_format((int) $movement->quantity, 0, ',', '.') }} {{ $item->unit }}</td><td>{{ number_format((int) $movement->stock_before, 0, ',', '.') }} → {{ number_format((int) $movement->stock_after, 0, ',', '.') }}</td><td>{{ $movement->workOrder?->wo_number ? $movement->workOrder->wo_number.' · ' : '' }}{{ $movement->note ?: '—' }}</td><td>{{ $movement->user?->name ?: 'Sistem inventory' }}</td></tr>
    @empty <tr><td colspan="6" class="muted">Belum ada pergerakan stok.</td></tr> @endforelse
    </tbody></table>{{ $movements->links('components.pagination') }}
</section>

<form class="card" method="POST" action="{{ route('admin.catalog-items.update', $item) }}">
    @csrf @method('PUT')
    <input type="hidden" name="return_to" value="stock">
    <h2 style="margin-top:0">Edit data sparepart</h2>
    <input type="hidden" name="type" value="part">
    <label for="code">Kode</label><input id="code" name="code" value="{{ old('code', $item->code) }}" maxlength="255" required>
    <label for="name">Nama sparepart</label><input id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="255" required>
    <label for="unit">Satuan</label><input id="unit" name="unit" value="{{ old('unit', $item->unit) }}" maxlength="255" required>
    <label for="cost_price">Harga modal</label><div class="currency-input"><span aria-hidden="true">Rp</span><input id="cost_price" name="cost_price" type="text" inputmode="numeric" data-number-format="rupiah" value="{{ number_format((float) old('cost_price', $item->cost_price), 0, ',', '.') }}" required></div>
    <label for="selling_price">Harga jual</label><div class="currency-input"><span aria-hidden="true">Rp</span><input id="selling_price" name="selling_price" type="text" inputmode="numeric" data-number-format="rupiah" value="{{ number_format((float) old('selling_price', $item->selling_price), 0, ',', '.') }}" required></div>
    <label for="min_stock">Batas minimum stok</label><input id="min_stock" name="min_stock" type="text" inputmode="numeric" data-number-format="integer" value="{{ number_format((float) old('min_stock', $item->min_stock), 0, ',', '.') }}" required>
    <div class="check"><input type="hidden" name="is_active" value="0"><input id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $item->is_active))><label for="is_active">Item aktif</label></div>
    <div class="actions"><button class="primary" type="submit">Simpan data inventory</button></div>
</form>
@endsection
