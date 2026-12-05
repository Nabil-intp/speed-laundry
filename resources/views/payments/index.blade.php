@extends('layouts.app')
@section('title', 'Data Pembayaran')
@section('content')
@php $warna = ['DP' => 'warning', 'Lunas' => 'success', 'Belum Dibayar' => 'danger']; $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="text-end mb-3"><a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a></div>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>ID</th><th>Transaksi</th><th>Tagihan</th><th>Dibayar</th><th>Sisa</th><th>Metode</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($payments as $p)
    <tr><td>{{ $p->id }}</td><td>{{ $p->transaction->kode }}</td><td>{{ $rp($p->transaction->subtotal) }}</td><td>{{ $rp($p->jumlah_dibayar) }}</td><td>{{ $rp($p->transaction->sisa) }}</td>
      <td>{{ $p->metode }}</td><td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td><td><span class="badge bg-{{ $warna[$p->status] }}">{{ $p->status }}</span></td>
      <td class="text-nowrap"><a href="{{ route('payments.show', $p) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
        <a href="{{ route('payments.edit', $p) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapus" data-action="{{ route('payments.destroy', $p) }}"><i class="bi bi-trash"></i></button></td></tr>
    @empty<tr><td colspan="9" class="text-center text-muted">Belum ada pembayaran.</td></tr>@endforelse
  </tbody></table></div>{{ $payments->links() }}
</div></div>
@include('partials.hapus')
@endsection
