@extends('layouts.app')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
  @csrf @if ($user->exists) @method('PUT') @endif
  @foreach (['name' => 'Nama', 'email' => 'Email'] as $f => $l)
  <div class="mb-3"><label class="form-label">{{ $l }}</label><input name="{{ $f }}" value="{{ old($f, $user->$f) }}" class="form-control @error($f) is-invalid @enderror">
    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  @endforeach
  <div class="mb-3"><label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label class="form-label">Role</label>
    <select name="role" class="form-select">@foreach (['admin', 'kasir'] as $r)<option value="{{ $r }}" @selected(old('role', $user->role) == $r)>{{ ucfirst($r) }}</option>@endforeach</select></div>
  <button class="btn btn-primary">Simpan</button> <a href="{{ route('users.index') }}" class="btn btn-light">Batal</a>
</form></div></div>
@endsection
