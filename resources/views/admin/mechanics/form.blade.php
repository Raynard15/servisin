@extends('layouts.app')
@section('title', $mechanic->exists ? 'Edit Mekanik' : 'Tambah Mekanik')
@section('content')
<h1>{{ $mechanic->exists ? 'Edit Mekanik' : 'Tambah Mekanik' }}</h1>
<form class="card" method="POST" action="{{ $mechanic->exists ? route('admin.mechanics.update', $mechanic) : route('admin.mechanics.store') }}">
    @csrf @if ($mechanic->exists) @method('PUT') @endif
    <label for="name">Nama mekanik</label><input id="name" name="name" value="{{ old('name', $mechanic->name) }}" maxlength="255" required>
    <label for="phone">Nomor telepon</label><input id="phone" name="phone" value="{{ old('phone', $mechanic->phone) }}" maxlength="30">
    <label for="user_id">Akun login (opsional)</label><select id="user_id" name="user_id"><option value="">Belum ditautkan</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected((string) old('user_id', $mechanic->user_id) === (string) $user->id)>{{ $user->name }} — {{ $user->email }}</option>@endforeach</select>
    <h2>Akun login mekanik</h2>
    <label for="account_name">Nama akun</label><input id="account_name" name="account_name" value="{{ old('account_name', $mechanic->user?->name) }}" maxlength="255">
    <label for="account_email">Email akun</label><input id="account_email" name="account_email" type="email" value="{{ old('account_email', $mechanic->user?->email) }}" maxlength="255" autocomplete="off">
    <label for="account_password">Password (minimal 8 karakter; kosongkan saat mengedit agar tidak berubah)</label><input id="account_password" name="account_password" type="password" minlength="8" autocomplete="new-password">
    <label for="commission_rate">Komisi (%)</label><input id="commission_rate" name="commission_rate" type="text" inputmode="decimal" data-number-format="decimal" value="{{ number_format((float) old('commission_rate', $mechanic->commission_rate ?? 20), 2, ',', '.') }}" required>
    <div class="check"><input type="hidden" name="is_active" value="0"><input id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $mechanic->exists ? $mechanic->is_active : true))><label for="is_active">Mekanik aktif</label></div>
    <div class="actions"><button class="primary" type="submit">Simpan</button><a class="button" href="{{ route('admin.mechanics.index') }}">Kembali</a></div>
</form>
@endsection
