@extends('layouts.app')
@section('title', $payment->exists ? 'Edit Pembayaran' : 'Tambah Pembayaran')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ $payment->exists ? route('payments.update', $payment) : route('payments.store') }}">
  @csrf @if ($payment->exists) @method('PUT') @endif
  <div class="mb-3"><label class="form-label">Transaksi</label>
    <select name="transaction_id" class="form-select @error('transaction_id') is-invalid @enderror"><option value="">-- Pilih --</option>
    @foreach ($transactions as $t)<option value="{{ $t->id }}" @selected(old('transaction_id', $payment->transaction_id) == $t->id)>{{ $t->kode }} - {{ $t->customer->nama }} (tagihan Rp {{ number_format($t->subtotal, 0, ',', '.') }}, sisa Rp {{ number_format($t->sisa, 0, ',', '.') }})</option>@endforeach</select>
    @error('transaction_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label class="form-label">Jumlah Dibayar (Rp)</label>
    <input name="jumlah_dibayar" value="{{ old('jumlah_dibayar', $payment->jumlah_dibayar) }}" class="form-control @error('jumlah_dibayar') is-invalid @enderror">
    @error('jumlah_dibayar')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Metode</label>
    <select name="metode" class="form-select">@foreach (['Tunai', 'Transfer'] as $m)<option @selected(old('metode', $payment->metode) == $m)>{{ $m }}</option>@endforeach</select></div>
  <div class="col-md-6 mb-3"><label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" value="{{ old('tanggal', $payment->tanggal) }}" class="form-control @error('tanggal') is-invalid @enderror">
    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
  <p class="text-muted small">Status (DP/Lunas) dihitung otomatis dari total pembayaran.</p>
  <button class="btn btn-primary">Simpan</button> <a href="{{ route('payments.index') }}" class="btn btn-light">Batal</a>
</form></div></div>
@endsection
