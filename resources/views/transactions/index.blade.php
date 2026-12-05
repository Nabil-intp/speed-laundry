@extends('layouts.app')
@section('title', 'Data Transaksi')
@section('content')
@php $warna = ['Menunggu' => 'secondary', 'Diproses' => 'warning', 'Siap Diambil' => 'info', 'Selesai' => 'success']; @endphp
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form class="d-flex gap-2"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Kode transaksi">
      <select name="status" class="form-select"><option value="">Semua status</option>@foreach ($statuses as $s)<option @selected(request('status') == $s)>{{ $s }}</option>@endforeach</select>
      <button class="btn btn-outline-primary">Cari</button></form>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
  </div>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Subtotal</th><th>Masuk</th><th>Estimasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($transactions as $t)
    <tr><td>{{ $t->kode }}</td><td>{{ $t->customer->nama }}</td><td>{{ $t->service->nama }}</td><td>{{ $t->berat + 0 }} kg</td>
      <td>Rp {{ number_format($t->subtotal, 0, ',', '.') }}</td><td>{{ \Carbon\Carbon::parse($t->tanggal_masuk)->format('d/m/Y') }}</td><td>{{ \Carbon\Carbon::parse($t->tanggal_selesai)->format('d/m/Y') }}</td>
      <td><span class="badge bg-{{ $warna[$t->status] }}">{{ $t->status }}</span></td>
      <td class="text-nowrap"><a href="{{ route('transactions.show', $t) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
        <a href="{{ route('transactions.edit', $t) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapus" data-action="{{ route('transactions.destroy', $t) }}"><i class="bi bi-trash"></i></button></td></tr>
    @empty<tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr>@endforelse
  </tbody></table></div>{{ $transactions->links() }}
</div></div>
@include('partials.hapus')
@endsection
