@extends('admin.layout')
@section('title', 'Pengguna')
@section('content')
<div class="top"><h1>Pengguna &amp; Izin</h1><a class="btn" href="{{ route('admin.users.create') }}">+ Tambah Pengguna</a></div>
<div class="panel tw"><table><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Izin</th><th>Status</th><th></th></tr></thead><tbody>
@foreach ($users as $u)
<tr><td><b>{{ $u->name }}</b>@if ($u->is(auth()->user())) <span style="color:var(--muted)">(Anda)</span>@endif</td>
<td>{{ $u->email }}</td>
<td><span class="badge {{ $u->isSuperAdmin() ? 'booking' : 'dihubungi' }}">{{ \App\Models\User::ROLES[$u->role]['label'] ?? $u->role }}</span></td>
<td style="color:var(--muted);font-size:13px">{{ $u->isSuperAdmin() ? 'Semua izin' : count($u->permissions ?? []).' dari '.count(\App\Models\User::PERMISSIONS) }}</td>
<td><span class="badge {{ $u->is_active ? 'booking' : 'tidak_lanjut' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
<td style="white-space:nowrap"><a class="btn ghost" href="{{ route('admin.users.edit', $u) }}">Edit</a>
@unless ($u->is(auth()->user()))
<form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="display:inline" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
@endunless</td></tr>
@endforeach
</tbody></table></div>
@endsection
