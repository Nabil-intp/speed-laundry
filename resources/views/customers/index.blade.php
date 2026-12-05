@extends('layouts.app')
@section('title', 'Data Pelanggan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / telepon"><button class="btn btn-outline-primary">Cari</button></form>
    <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
  </div>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>ID</th><th>Nama</th><th>Telepon</th><th>Alamat</th><th>Terdaftar</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($customers as $c)
    <tr><td>{{ $c->id }}</td><td>{{ $c->nama }}</td><td>{{ $c->telepon }}</td><td>{{ $c->alamat }}</td><td>{{ $c->created_at->format('d/m/Y') }}</td>
      <td class="text-nowrap">
        <a href="{{ route('customers.show', $c) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
        <a href="{{ route('customers.edit', $c) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapus" data-action="{{ route('customers.destroy', $c) }}"><i class="bi bi-trash"></i></button>
      </td></tr>
    @empty<tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>@endforelse
  </tbody></table></div>
  {{ $customers->links() }}
</div></div>
@include('partials.hapus')
@endsection
