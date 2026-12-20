@extends('layouts.app')
@section('title', 'Buat Work Order')
@section('content')
<h1>Buat Work Order</h1>
<form class="card" method="POST" action="{{ route('work-orders.store') }}">
    @csrf
    <label for="vehicle_mode">Kendaraan pelanggan</label>
    <select id="vehicle_mode" name="vehicle_mode" required>
        <option value="existing" @selected(old('vehicle_mode', 'existing') === 'existing')>Pilih kendaraan terdaftar</option>
        <option value="new" @selected(old('vehicle_mode') === 'new')>Daftarkan kendaraan baru</option>
    </select>
    <div id="existing-vehicle-panel">
        <label for="vehicle_id">Nomor polisi / model</label>
        <select id="vehicle_id" name="vehicle_id"><option value="">Pilih kendaraan</option>@foreach ($vehicles as $vehicle)<option value="{{ $vehicle->id }}" @selected((string) old('vehicle_id') === (string) $vehicle->id)>{{ $vehicle->plate_number }} — {{ $vehicle->brand_model }} ({{ $vehicle->owner_name }})</option>@endforeach</select>
    </div>
    <fieldset id="new-vehicle-panel" class="card" style="margin:14px 0;padding:16px" hidden>
        <legend>Data kendaraan dan pelanggan</legend>
        <label for="plate_number">Nomor polisi</label><input id="plate_number" name="plate_number" value="{{ old('plate_number') }}" maxlength="255">
        <label for="brand_model">Merek dan model</label><input id="brand_model" name="brand_model" value="{{ old('brand_model') }}" maxlength="255">
        <label for="vehicle_type">Jenis kendaraan</label><select id="vehicle_type" name="vehicle_type"><option value="motor" @selected(old('vehicle_type', 'motor') === 'motor')>Motor</option><option value="mobil" @selected(old('vehicle_type') === 'mobil')>Mobil</option></select>
        <label for="owner_name">Nama pemilik</label><input id="owner_name" name="owner_name" value="{{ old('owner_name') }}" maxlength="255">
        <label for="owner_phone">Nomor telepon (opsional)</label><input id="owner_phone" name="owner_phone" value="{{ old('owner_phone') }}" maxlength="30" inputmode="tel">
    </fieldset>
    <label for="mechanic_id">Mekanik (opsional)</label>
    <select id="mechanic_id" name="mechanic_id"><option value="">Belum ditentukan</option>@foreach ($mechanics as $mechanic)<option value="{{ $mechanic->id }}" @selected((string) old('mechanic_id') === (string) $mechanic->id)>{{ $mechanic->name }}</option>@endforeach</select>
    <label for="complaint">Keluhan pelanggan</label><textarea id="complaint" name="complaint" rows="3" style="width:100%;max-width:560px;padding:10px;border:1px solid #cbd2dd;border-radius:8px;font:inherit">{{ old('complaint') }}</textarea>
    <label for="odometer">Kilometer kendaraan (opsional)</label><input id="odometer" name="odometer" type="number" min="0" step="1" value="{{ old('odometer') }}">

    <h2 style="font-size:1.2rem;margin:26px 0 8px">Jasa dan sparepart</h2>
    <p class="muted">Harga diambil dari inventory saat work order dibuat.</p>
    <div id="item-rows">
        @foreach (old('items', [['catalog_item_id' => '', 'qty' => 1]]) as $index => $oldItem)
            <div class="item-row" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e9edf2">
                <div style="flex:1;min-width:240px"><label>Item inventory</label><select class="catalog-select" name="items[{{ $index }}][catalog_item_id]" required><option value="">Pilih jasa/sparepart</option>@foreach ($catalogItems as $item)<option value="{{ $item->id }}" @selected((string) ($oldItem['catalog_item_id'] ?? '') === (string) $item->id)>{{ $item->code }} — {{ $item->name }} ({{ $item->type === 'service' ? 'Jasa' : 'Sparepart' }}@if ($item->type === 'part'), stok {{ $item->stock }} {{ $item->unit }}@endif, Rp {{ number_format((float) $item->selling_price, 0, ',', '.') }})</option>@endforeach</select></div>
                <div style="width:130px"><label>Jumlah</label><input name="items[{{ $index }}][qty]" type="number" min="1" max="100000" value="{{ $oldItem['qty'] ?? 1 }}" required></div>
                <button class="remove-row" type="button">Hapus</button>
            </div>
        @endforeach
    </div>
    <div class="actions" style="margin-top:14px"><button id="add-row" type="button">Tambah item</button></div>
    <div class="actions" style="margin-top:24px"><button class="primary" type="submit">Simpan Work Order</button><a class="button" href="{{ route('work-orders.index') }}">Kembali</a></div>
</form>
<script>
    const vehicleMode = document.getElementById('vehicle_mode');
    const existingVehiclePanel = document.getElementById('existing-vehicle-panel');
    const newVehiclePanel = document.getElementById('new-vehicle-panel');
    const vehicleId = document.getElementById('vehicle_id');
    const newVehicleFields = newVehiclePanel.querySelectorAll('input, select');
    function syncVehicleMode() {
        const creatingNew = vehicleMode.value === 'new';
        existingVehiclePanel.hidden = creatingNew;
        newVehiclePanel.hidden = !creatingNew;
        vehicleId.required = !creatingNew;
        vehicleId.disabled = creatingNew;
        newVehicleFields.forEach(field => {
            field.required = creatingNew && field.id !== 'owner_phone';
            field.disabled = !creatingNew;
        });
    }
    vehicleMode.addEventListener('change', syncVehicleMode);
    syncVehicleMode();
    const rows = document.getElementById('item-rows');
    let nextIndex = {{ count(old('items', [['catalog_item_id' => '', 'qty' => 1]])) }};
    document.getElementById('add-row').addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'item-row';
        row.style.cssText = 'display:flex;gap:10px;align-items:end;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e9edf2';
        row.innerHTML = `<div style="flex:1;min-width:240px"><label>Item inventory</label><select class="catalog-select" name="items[${nextIndex}][catalog_item_id]" required>${rows.querySelector('.catalog-select').innerHTML}</select></div><div style="width:130px"><label>Jumlah</label><input name="items[${nextIndex}][qty]" type="number" min="1" max="100000" value="1" required></div><button class="remove-row" type="button">Hapus</button>`;
        rows.appendChild(row);
        nextIndex++;
    });
    rows.addEventListener('click', event => {
        if (event.target.matches('.remove-row') && rows.querySelectorAll('.item-row').length > 1) event.target.closest('.item-row').remove();
    });
</script>
@endsection
