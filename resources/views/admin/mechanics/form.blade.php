@extends('layouts.app')
@section('title', $mechanic->exists ? 'Edit Mekanik' : 'Tambah Mekanik')
@section('content')
<h1>{{ $mechanic->exists ? 'Edit Mekanik' : 'Tambah Mekanik' }}</h1>
<form class="card" method="POST" action="{{ $mechanic->exists ? route('admin.mechanics.update', $mechanic) : route('admin.mechanics.store') }}">
    @csrf @if ($mechanic->exists) @method('PUT') @endif
    <label for="name">Nama mekanik</label><input id="name" name="name" value="{{ old('name', $mechanic->name) }}" maxlength="255" required>
    <label for="phone">Nomor telepon</label><input id="phone" name="phone" value="{{ old('phone', $mechanic->phone) }}" maxlength="30">
    <label for="user_id">Akun login (opsional)</label><select id="user_id" name="user_id"><option value="">Belum ditautkan</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected((string) old('user_id', $mechanic->user_id) === (string) $user->id)>{{ $user->name }} — {{ $user->email }}</option>@endforeach</select>
    <label for="commission_rate">Komisi (%)</label><input id="commission_rate" name="commission_rate" type="number" min="0" max="100" step="0.01" value="{{ old('commission_rate', $mechanic->commission_rate ?? '20.00') }}" required>
    <div class="check"><input type="hidden" name="is_active" value="0"><input id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $mechanic->exists ? $mechanic->is_active : true))><label for="is_active">Mekanik aktif</label></div>
    <div class="actions"><button class="primary" type="submit">Simpan</button><a class="button" href="{{ route('admin.mechanics.index') }}">Kembali</a></div>
</form>
@endsection
