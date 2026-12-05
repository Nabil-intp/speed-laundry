<div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
  <h4 class="mb-0">@yield('title')</h4>
  <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-2">@csrf
    <a href="{{ route('profile.edit') }}" class="text-muted small text-decoration-none"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</a>
    <button class="btn btn-sm btn-outline-primary">Keluar</button>
  </form>
</div>
