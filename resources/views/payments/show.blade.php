@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="card border-0 shadow-sm"><div class="card-body"><dl class="row mb-0">
  <dt class="col-sm-3">Transaksi</dt><dd class="col-sm-9">{{ $payment->transaction->kode }} ({{ $payment->transaction->customer->nama }})</dd>
  <dt class="col-sm-3">Total Tagihan</dt><dd class="col-sm-9">{{ $rp($payment->transaction->subtotal) }}</dd>
  <dt class="col-sm-3">Jumlah Dibayar</dt><dd class="col-sm-9">{{ $rp($payment->jumlah_dibayar) }}</dd>
  <dt class="col-sm-3">Sisa Pembayaran</dt><dd class="col-sm-9">{{ $rp($payment->transaction->sisa) }}</dd>
  <dt class="col-sm-3">Metode</dt><dd class="col-sm-9">{{ $payment->metode }}</dd>
  <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9">{{ \Carbon\Carbon::parse($payment->tanggal)->format('d/m/Y') }}</dd>
  <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $payment->status }}</dd></dl>
  <a href="{{ route('payments.index') }}" class="btn btn-light mt-3">Kembali</a></div></div>
@endsection
