@extends('layouts.app')
@section('title', $service->exists ? 'Edit Jasa' : 'Tambah Jasa')
@section('content')
<h1>{{ $service->exists ? 'Edit Jasa' : 'Tambah Jasa' }}</h1>
<form class="card" method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
    @csrf
    @if ($service->exists) @method('PUT') @endif
    <label for="code">Kode</label>
    <input id="code" name="code" value="{{ old('code', $service->code) }}" maxlength="255" required>
    <label for="name">Nama jasa</label>
    <input id="name" name="name" value="{{ old('name', $service->name) }}" maxlength="255" required>
    <label for="selling_price">Harga jasa</label>
    <div class="currency-input"><span aria-hidden="true">Rp</span><input id="selling_price" name="selling_price" type="text" inputmode="numeric" data-number-format="rupiah" value="{{ number_format((float) old('selling_price', $service->selling_price ?? 0), 0, ',', '.') }}" required></div>
    <div class="actions">
        <button class="primary" type="submit">Simpan</button>
        <a class="button" href="{{ route('admin.services.index') }}">Kembali</a>
    </div>
</form>
@endsection
