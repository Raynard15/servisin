@extends('layouts.app')
@section('title', 'Buat Work Order')
@section('content')
<h1>Buat Work Order</h1>
<form class="card" method="POST" action="{{ route('work-orders.store') }}">
    @csrf
    <label for="vehicle_id">Kendaraan</label>
    <select id="vehicle_id" name="vehicle_id" required><option value="">Pilih kendaraan</option>@foreach ($vehicles as $vehicle)<option value="{{ $vehicle->id }}" @selected((string) old('vehicle_id') === (string) $vehicle->id)>{{ $vehicle->plate_number }} — {{ $vehicle->brand_model }} ({{ $vehicle->owner_name }})</option>@endforeach</select>
    <label for="mechanic_id">Mekanik (opsional)</label>
    <select id="mechanic_id" name="mechanic_id"><option value="">Belum ditentukan</option>@foreach ($mechanics as $mechanic)<option value="{{ $mechanic->id }}" @selected((string) old('mechanic_id') === (string) $mechanic->id)>{{ $mechanic->name }} (komisi {{ number_format((float) $mechanic->commission_rate, 2, ',', '.') }}%)</option>@endforeach</select>
    <p class="muted" style="margin-top:6px">Komisi mekanik dihitung otomatis dari total jasa sesuai tarif mekanik. Sparepart tidak termasuk perhitungan.</p>
    <label for="complaint">Keluhan pelanggan</label><textarea id="complaint" name="complaint" rows="3" style="width:100%;max-width:560px;padding:10px;border:1px solid #cbd2dd;border-radius:8px;font:inherit">{{ old('complaint') }}</textarea>
    <label for="odometer">Kilometer kendaraan (opsional)</label><input id="odometer" name="odometer" type="number" min="0" step="1" value="{{ old('odometer') }}">

    <h2 style="font-size:1.2rem;margin:26px 0 8px">Jasa dan sparepart</h2>
    <p class="muted">Harga diambil dari katalog saat work order dibuat.</p>
    <div id="item-rows">
        @foreach (old('items', [['catalog_item_id' => '', 'qty' => 1]]) as $index => $oldItem)
            <div class="item-row" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e9edf2">
                <div style="flex:1;min-width:240px"><label>Item katalog</label><select class="catalog-select" name="items[{{ $index }}][catalog_item_id]" required><option value="">Pilih jasa/sparepart</option>@foreach ($catalogItems as $item)<option value="{{ $item->id }}" @selected((string) ($oldItem['catalog_item_id'] ?? '') === (string) $item->id)>{{ $item->code }} — {{ $item->name }} ({{ $item->type === 'service' ? 'Jasa' : 'Sparepart' }}, Rp {{ number_format((float) $item->selling_price, 0, ',', '.') }})</option>@endforeach</select></div>
                <div style="width:130px"><label>Jumlah</label><input name="items[{{ $index }}][qty]" type="number" min="1" max="100000" value="{{ $oldItem['qty'] ?? 1 }}" required></div>
                <button class="remove-row" type="button">Hapus</button>
            </div>
        @endforeach
    </div>
    <div class="actions" style="margin-top:14px"><button id="add-row" type="button">Tambah item</button></div>
    <div class="actions" style="margin-top:24px"><button class="primary" type="submit">Simpan Work Order</button><a class="button" href="{{ route('work-orders.index') }}">Kembali</a></div>
</form>
<script>
    const rows = document.getElementById('item-rows');
    let nextIndex = {{ count(old('items', [['catalog_item_id' => '', 'qty' => 1]])) }};
    document.getElementById('add-row').addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'item-row';
        row.style.cssText = 'display:flex;gap:10px;align-items:end;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e9edf2';
        row.innerHTML = `<div style="flex:1;min-width:240px"><label>Item katalog</label><select class="catalog-select" name="items[${nextIndex}][catalog_item_id]" required>${rows.querySelector('.catalog-select').innerHTML}</select></div><div style="width:130px"><label>Jumlah</label><input name="items[${nextIndex}][qty]" type="number" min="1" max="100000" value="1" required></div><button class="remove-row" type="button">Hapus</button>`;
        rows.appendChild(row);
        nextIndex++;
    });
    rows.addEventListener('click', event => {
        if (event.target.matches('.remove-row') && rows.querySelectorAll('.item-row').length > 1) event.target.closest('.item-row').remove();
    });
</script>
@endsection
