@extends('layouts.app')
@section('title', 'Detail Pelanggan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <dl class="row mb-0"><dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $customer->nama }}</dd>
  <dt class="col-sm-3">Telepon</dt><dd class="col-sm-9">{{ $customer->telepon }}</dd>
  <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $customer->alamat }}</dd>
  <dt class="col-sm-3">Jumlah Transaksi</dt><dd class="col-sm-9">{{ $customer->transactions()->count() }}</dd></dl>
  <a href="{{ route('customers.index') }}" class="btn btn-light mt-3">Kembali</a>
</div></div>
@endsection
