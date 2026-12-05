@extends('layouts.app')
@section('title', $transaction->exists ? 'Edit Transaksi' : 'Tambah Transaksi')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}">
  @csrf @if ($transaction->exists) @method('PUT') @endif
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Pelanggan</label>
      <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror"><option value="">-- Pilih --</option>
      @foreach ($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id', $transaction->customer_id) == $c->id)>{{ $c->nama }}</option>@endforeach</select>
      @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-6"><label class="form-label">Layanan</label>
      <select name="service_id" id="service" class="form-select @error('service_id') is-invalid @enderror"><option value="">-- Pilih --</option>
      @foreach ($services as $s)<option value="{{ $s->id }}" data-harga="{{ $s->harga_per_kg }}" @selected(old('service_id', $transaction->service_id) == $s->id)>{{ $s->nama }} (Rp {{ number_format($s->harga_per_kg, 0, ',', '.') }}/kg)</option>@endforeach</select>
      @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-4"><label class="form-label">Berat (kg)</label>
      <input name="berat" id="berat" value="{{ old('berat', $transaction->berat) }}" class="form-control @error('berat') is-invalid @enderror">
      @error('berat')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-4"><label class="form-label">Tanggal Masuk</label>
      <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $transaction->tanggal_masuk) }}" class="form-control @error('tanggal_masuk') is-invalid @enderror">
      @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-4"><label class="form-label">Estimasi Selesai</label>
      <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $transaction->tanggal_selesai) }}" class="form-control @error('tanggal_selesai') is-invalid @enderror">
      @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-6"><label class="form-label">Status</label>
      <select name="status" class="form-select">@foreach ($statuses as $s)<option @selected(old('status', $transaction->status) == $s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Perkiraan Subtotal</label><div class="form-control bg-light" id="subtotal">Rp 0</div></div>
  </div>
  <button class="btn btn-primary mt-3">Simpan</button> <a href="{{ route('transactions.index') }}" class="btn btn-light mt-3">Batal</a>
</form></div></div>
@endsection
@push('scripts')
<script>
const hit = () => { const h = document.querySelector('#service option:checked').dataset.harga || 0, b = parseFloat(document.getElementById('berat').value.replace(',', '.')) || 0;
  document.getElementById('subtotal').textContent = 'Rp ' + Math.round(h * b).toLocaleString('id-ID'); };
['service', 'berat'].forEach(i => document.getElementById(i).addEventListener('input', hit)); hit();
</script>
@endpush

