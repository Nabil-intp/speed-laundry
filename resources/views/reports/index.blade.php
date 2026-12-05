@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); $fmt = fn ($d) => \Carbon\Carbon::parse($d)->format('d/m/Y'); @endphp
<form class="row g-2 mb-4 d-print-none">
  <div class="col-auto"><input type="date" name="dari" value="{{ $dari }}" class="form-control"></div>
  <div class="col-auto"><input type="date" name="sampai" value="{{ $sampai }}" class="form-control @error('sampai') is-invalid @enderror">@error('sampai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="col-auto"><button class="btn btn-primary">Tampilkan</button> <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button></div>
</form>
<h5 class="mb-3">SPEED LAUNDRY — Laporan {{ $fmt($dari) }} s/d {{ $fmt($sampai) }}</h5>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Total Pendapatan Periode</div><div class="fs-4 fw-bold">{{ $rp($payments->sum('jumlah_dibayar')) }}</div></div></div></div>
  <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Jumlah Transaksi</div><div class="fs-4 fw-bold">{{ $transactions->count() }}</div></div></div></div>
  <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Per Status</div>
    @foreach (['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'] as $s)<div>{{ $s }}: <b>{{ $perStatus[$s] ?? 0 }}</b></div>@endforeach</div></div></div>
</div>
<h6>Laporan Transaksi</h6>
<table class="table table-sm table-bordered bg-white mb-4"><thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Subtotal</th><th>Status</th></tr></thead><tbody>
@forelse ($transactions as $t)<tr><td>{{ $t->kode }}</td><td>{{ $fmt($t->tanggal_masuk) }}</td><td>{{ $t->customer->nama }}</td><td>{{ $t->service->nama }}</td><td>{{ $t->berat + 0 }} kg</td><td>{{ $rp($t->subtotal) }}</td><td>{{ $t->status }}</td></tr>
@empty<tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>@endforelse</tbody></table>
<h6>Laporan Pembayaran / Pendapatan</h6>
<table class="table table-sm table-bordered bg-white"><thead><tr><th>Tanggal</th><th>Transaksi</th><th>Metode</th><th>Status</th><th>Jumlah</th></tr></thead><tbody>
@forelse ($payments as $p)<tr><td>{{ $fmt($p->tanggal) }}</td><td>{{ $p->transaction->kode }}</td><td>{{ $p->metode }}</td><td>{{ $p->status }}</td><td>{{ $rp($p->jumlah_dibayar) }}</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted">Tidak ada data.</td></tr>@endforelse
<tr class="fw-bold"><td colspan="4" class="text-end">Total</td><td>{{ $rp($payments->sum('jumlah_dibayar')) }}</td></tr></tbody></table>
@endsection
