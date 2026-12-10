@extends('layouts.app')
@section('title', 'Buat Work Order')
@section('content')
<h1>Buat Work Order</h1>
<form class="card" method="POST" action="{{ route('work-orders.store') }}">
    @csrf
    <label for="vehicle_id">Kendaraan</label>
    <select id="vehicle_id" name="vehicle_id" required>
        <option value="">Pilih kendaraan</option>
        @foreach ($vehicles as $vehicle)
            <option value="{{ $vehicle->id }}" @selected(old('vehicle_id') == $vehicle->id)>{{ $vehicle->plate_number }} - {{ $vehicle->owner_name }}</option>
        @endforeach
    </select>

    <label for="mechanic_id">Mekanik (opsional)</label>
    <select id="mechanic_id" name="mechanic_id">
        <option value="">Belum ditentukan</option>
        @foreach ($mechanics as $mechanic)
            <option value="{{ $mechanic->id }}" @selected(old('mechanic_id') == $mechanic->id)>{{ $mechanic->name }}</option>
        @endforeach
    </select>

    <label for="complaint">Keluhan</label>
    <input id="complaint" name="complaint" value="{{ old('complaint') }}" required>

    <label for="odometer">Odometer (km)</label>
    <input id="odometer" type="number" min="0" name="odometer" value="{{ old('odometer') }}">

    <label>Jasa dan sparepart</label>
    <div id="rows">
        @foreach (array_values(old('items', [[]])) as $i => $row)
            <div class="actions item-row" style="margin-bottom:8px">
                <select name="items[{{ $i }}][catalog_item_id]" required style="width:380px">
                    <option value="">Pilih item</option>
                    @foreach ($catalog as $item)
                        <option value="{{ $item->id }}" @selected(($row['catalog_item_id'] ?? '') == $item->id)>{{ $item->name }} - Rp {{ number_format($item->selling_price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
                <input type="number" name="items[{{ $i }}][qty]" value="{{ $row['qty'] ?? 1 }}" min="1" required aria-label="Jumlah" style="width:90px">
                <button type="button" onclick="removeRow(this)">Hapus</button>
            </div>
        @endforeach
    </div>
    <p><button type="button" onclick="addRow()">Tambah item</button></p>
    <button class="primary" type="submit">Simpan Work Order</button>
</form>
<script>
let nextIndex = document.querySelectorAll('.item-row').length;
function addRow() {
    const row = document.querySelector('.item-row').cloneNode(true);
    row.querySelectorAll('[name]').forEach(el => el.name = el.name.replace(/\d+/, nextIndex));
    row.querySelector('select').value = '';
    row.querySelector('input').value = 1;
    document.getElementById('rows').appendChild(row);
    nextIndex++;
}
function removeRow(button) {
    if (document.querySelectorAll('.item-row').length > 1) button.parentElement.remove();
}
</script>
@endsection
