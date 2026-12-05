@extends('layouts.app')
@section('title', 'Data Layanan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="text-end mb-3"><a href="{{ route('services.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a></div>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Harga/kg</th><th>Estimasi</th><th>Deskripsi</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($services as $s)
    <tr><td>{{ $s->id }}</td><td>{{ $s->nama }}</td><td>{{ $s->jenis }}</td><td>Rp {{ number_format($s->harga_per_kg, 0, ',', '.') }}</td><td>{{ $s->estimasi }}</td><td>{{ $s->deskripsi }}</td>
      <td class="text-nowrap"><a href="{{ route('services.edit', $s) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
      <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapus" data-action="{{ route('services.destroy', $s) }}"><i class="bi bi-trash"></i></button></td></tr>
    @empty<tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>@endforelse
  </tbody></table></div>{{ $services->links() }}
</div></div>
@include('partials.hapus')
@endsection
