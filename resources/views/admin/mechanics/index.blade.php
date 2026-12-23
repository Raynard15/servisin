@extends('layouts.app')
@section('title', 'Data Mekanik')
@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:16px"><h1>Data Mekanik</h1><a class="button primary" href="{{ route('admin.mechanics.create') }}">Tambah mekanik</a></div>
<div class="card table-wrap"><table><thead><tr><th>Nama</th><th>Telepon</th><th>Akun login</th><th>Komisi</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($mechanics as $mechanic)
<tr><td>{{ $mechanic->name }}</td><td>{{ $mechanic->phone ?: '—' }}</td><td>{{ $mechanic->user?->email ?: 'Belum ditautkan' }}</td><td>{{ number_format((float) $mechanic->commission_rate, 2, ',', '.') }}%</td><td>{{ $mechanic->is_active ? 'Aktif' : 'Nonaktif' }}</td><td><a href="{{ route('admin.mechanics.edit', $mechanic) }}">Edit</a></td></tr>
@empty <tr><td colspan="6" class="muted">Belum ada data mekanik.</td></tr> @endforelse
</tbody></table>{{ $mechanics->links('components.pagination') }}</div>
@endsection
