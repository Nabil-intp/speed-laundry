@extends('layouts.app')
@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}">
  @csrf @if ($service->exists) @method('PUT') @endif
  @foreach (['nama' => 'Nama Layanan', 'jenis' => 'Jenis Layanan', 'harga_per_kg' => 'Harga per Kg (Rp)', 'estimasi' => 'Estimasi Waktu (mis. 2 hari)'] as $f => $l)
  <div class="mb-3"><label class="form-label">{{ $l }}</label>
    <input name="{{ $f }}" value="{{ old($f, $service->$f) }}" class="form-control @error($f) is-invalid @enderror">
    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  @endforeach
  <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control">{{ old('deskripsi', $service->deskripsi) }}</textarea></div>
  <button class="btn btn-primary">Simpan</button> <a href="{{ route('services.index') }}" class="btn btn-light">Batal</a>
</form></div></div>
@endsection
