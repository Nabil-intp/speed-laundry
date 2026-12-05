@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
<form method="POST" action="{{ route('login') }}">@csrf
  <div class="mb-3"><label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autofocus>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label class="form-label">Password</label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="r"><label class="form-check-label" for="r">Ingat saya</label></div>
  <button class="btn btn-primary w-100">Masuk</button>
</form>
@endsection
