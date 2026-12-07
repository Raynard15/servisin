@extends('layouts.app')
@section('title', $vehicle->exists ? 'Edit Kendaraan' : 'Tambah Kendaraan')
@section('content')
<h1>{{ $vehicle->exists ? 'Edit Kendaraan' : 'Tambah Kendaraan' }}</h1>
<form class="card" method="POST" action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}">
    @csrf @if ($vehicle->exists) @method('PUT') @endif
    <label for="plate_number">Nomor polisi</label><input id="plate_number" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" maxlength="255" required>
    <label for="brand_model">Merek dan model</label><input id="brand_model" name="brand_model" value="{{ old('brand_model', $vehicle->brand_model) }}" maxlength="255" required>
    <label for="vehicle_type">Jenis kendaraan</label><select id="vehicle_type" name="vehicle_type" required><option value="motor" @selected(old('vehicle_type', $vehicle->vehicle_type) === 'motor')>Motor</option><option value="mobil" @selected(old('vehicle_type', $vehicle->vehicle_type) === 'mobil')>Mobil</option></select>
    <label for="owner_name">Nama pemilik</label><input id="owner_name" name="owner_name" value="{{ old('owner_name', $vehicle->owner_name) }}" maxlength="255" required>
    <label for="owner_phone">Telepon pemilik</label><input id="owner_phone" name="owner_phone" value="{{ old('owner_phone', $vehicle->owner_phone) }}" maxlength="30">
    <div class="actions" style="margin-top:20px"><button class="primary" type="submit">Simpan</button><a class="button" href="{{ route('admin.vehicles.index') }}">Kembali</a></div>
</form>
@endsection
