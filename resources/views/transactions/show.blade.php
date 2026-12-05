@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <dl class="row mb-0">
    <dt class="col-sm-3">Kode</dt><dd class="col-sm-9">{{ $transaction->kode }}</dd>
    <dt class="col-sm-3">Pelanggan</dt><dd class="col-sm-9">{{ $transaction->customer->nama }}</dd>
    <dt class="col-sm-3">Layanan</dt><dd class="col-sm-9">{{ $transaction->service->nama }}</dd>
    <dt class="col-sm-3">Berat</dt><dd class="col-sm-9">{{ $transaction->berat + 0 }} kg × Rp {{ number_format($transaction->harga, 0, ',', '.') }}</dd>
    <dt class="col-sm-3">Subtotal</dt><dd class="col-sm-9">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $transaction->status }}</dd>
    <dt class="col-sm-3">Sudah Dibayar</dt><dd class="col-sm-9">Rp {{ number_format($transaction->payments->sum('jumlah_dibayar'), 0, ',', '.') }} (sisa Rp {{ number_format($transaction->sisa, 0, ',', '.') }})</dd>
  </dl>
  <a href="{{ route('transactions.index') }}" class="btn btn-light mt-3">Kembali</a>
</div></div>
@endsection
