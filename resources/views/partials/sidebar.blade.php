@php
  $menu = [
    ['dashboard', 'dashboard', 'speedometer2', 'Dashboard', false],
    ['customers.*', 'customers.index', 'people', 'Pelanggan', false],
    ['transactions.*', 'transactions.index', 'receipt', 'Transaksi', false],
    ['payments.*', 'payments.index', 'wallet2', 'Pembayaran', false],
    ['reports.*', 'reports.index', 'file-earmark-bar-graph', 'Laporan', false],
    ['services.*', 'services.index', 'basket', 'Layanan', true],
    ['users.*', 'users.index', 'person-gear', 'Pengguna', true],
  ];
@endphp
<nav class="col-md-2 sidebar p-3 d-print-none">
  <h5 class="text-white mb-4"><i class="bi bi-droplet-fill"></i> SPEED LAUNDRY</h5>
  @foreach ($menu as [$pola, $rute, $ikon, $label, $adminSaja])
    @if (!$adminSaja || auth()->user()->role === 'admin')
      <a class="d-block p-2 rounded mb-1 text-decoration-none {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($rute) }}"><i class="bi bi-{{ $ikon }}"></i> {{ $label }}</a>
    @endif
  @endforeach
</nav>
