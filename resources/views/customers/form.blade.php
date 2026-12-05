@extends('layouts.app')
@section('title', $customer->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}">
  @csrf @if ($customer->exists) @method('PUT') @endif
  @foreach (['nama' => 'Nama', 'telepon' => 'Nomor Telepon'] as $f => $l)
  <div class="mb-3"><label class="form-label">{{ $l }}</label>
    <input name="{{ $f }}" value="{{ old($f, $customer->$f) }}" class="form-control @error($f) is-invalid @enderror">
    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  @endforeach
  <div class="mb-3"><label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $customer->alamat) }}</textarea>
    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <button class="btn btn-primary">Simpan</button> <a href="{{ route('customers.index') }}" class="btn btn-light">Batal</a>
</form></div></div>
@endsection
