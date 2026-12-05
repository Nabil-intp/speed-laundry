@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="text-end mb-3"><a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a></div>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr></thead><tbody>
    @foreach ($users as $u)
    <tr><td>{{ $u->id }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="badge bg-{{ $u->role == 'admin' ? 'primary' : 'info' }}">{{ ucfirst($u->role) }}</span></td><td>{{ $u->created_at->format('d/m/Y') }}</td>
      <td class="text-nowrap"><a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapus" data-action="{{ route('users.destroy', $u) }}"><i class="bi bi-trash"></i></button></td></tr>
    @endforeach
  </tbody></table></div>{{ $users->links() }}
</div></div>
@include('partials.hapus')
@endsection
