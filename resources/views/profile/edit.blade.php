@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<div class="card border-0 shadow-sm" style="max-width:600px"><div class="card-body">
<form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
  @foreach (['name' => 'Nama', 'email' => 'Email'] as $f => $l)
  <div class="mb-3"><label class="form-label">{{ $l }}</label><input name="{{ $f }}" value="{{ old($f, $user->$f) }}" class="form-control @error($f) is-invalid @enderror">
    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  @endforeach
  <div class="mb-3"><label class="form-label">Role</label><input class="form-control" value="{{ ucfirst($user->role) }}" disabled></div>
  <div class="mb-3"><label class="form-label">Password Baru (opsional)</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
  <button class="btn btn-primary">Simpan</button>
</form></div></div>
@endsection
