@extends('admin.layout')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
@php
  $self = $user->exists && $user->is(auth()->user());
  $presets = collect(\App\Models\User::ROLES)->map(fn ($r) => $r['permissions']);
  $current = old('permissions', $user->permissions ?? []);
@endphp
<div class="top"><h1>{{ $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1><a class="btn ghost" href="{{ route('admin.users.index') }}">Kembali</a></div>
<form class="panel" method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" id="userform">
  @csrf @if ($user->exists) @method('PUT') @endif
  <div class="grid2" style="margin-bottom:16px">
    <label class="field">Nama<input name="name" value="{{ old('name', $user->name) }}" required></label>
    <label class="field">Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
    <label class="field">Kata sandi @if ($user->exists)<small style="font-weight:400">kosongkan jika tidak diubah</small>@endif
      <input type="password" name="password" autocomplete="new-password" minlength="8" @required(! $user->exists)></label>
    <label class="field">Peran
      <select name="role" id="role" @disabled($self)>
        @foreach (\App\Models\User::ROLES as $k => $r)<option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $r['label'] }}</option>@endforeach
      </select>@if ($self)<input type="hidden" name="role" value="super_admin">@endif</label>
  </div>

  <div class="field" style="margin-bottom:20px">Izin akses <small style="font-weight:400;color:var(--muted)">Memilih peran mengisi izin bawaan; Anda tetap bisa menyesuaikannya. Master selalu memiliki semua izin.</small>
    <div class="perms">
      @foreach (\App\Models\User::PERMISSIONS as $k => $label)
        <label class="check"><input type="checkbox" name="permissions[]" value="{{ $k }}" @checked(in_array($k, $current))> {{ $label }}</label>
      @endforeach
    </div>
  </div>
  <label class="check" style="margin-bottom:22px"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) @disabled($self)> Akun aktif (bisa login)</label>
  @if ($self)<input type="hidden" name="is_active" value="1">@endif
  <button class="btn" type="submit">Simpan</button>
</form>
<script>
  const presets = @json($presets), role = document.getElementById('role');
  role.addEventListener('change', () => document.querySelectorAll('input[name="permissions[]"]').forEach((c) => {
    c.checked = presets[role.value].includes(c.value);
  }));
</script>
@endsection
