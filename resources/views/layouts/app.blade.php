<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'SPEED LAUNDRY') - SPEED LAUNDRY</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>body{background:#f4f7fb}.sidebar{min-height:100vh;background:#0d6efd}.sidebar a{color:#e7f1ff}.sidebar a.active,.sidebar a:hover{background:#0a58ca;color:#fff}</style>
</head>
<body>
<div class="container-fluid"><div class="row">
  @include('partials.sidebar')
  <main class="col-md-10 p-4 d-flex flex-column" style="min-height:100vh">
    @include('partials.navbar')
    <div class="flex-grow-1">
      @foreach (['success' => 'success', 'error' => 'danger'] as $k => $c)
        @if (session($k))<div class="alert alert-{{ $c }} alert-dismissible fade show">{{ session($k) }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
      @endforeach
      @yield('content')
    </div>
    @include('partials.footer')
  </main>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body></html>
