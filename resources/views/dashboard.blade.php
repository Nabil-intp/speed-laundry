@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
  @foreach ([['Total Pelanggan', $stat['pelanggan'], 'people'], ['Total Transaksi', $stat['transaksi'], 'receipt'], ['Diproses', $stat['diproses'], 'hourglass-split'], ['Selesai', $stat['selesai'], 'check-circle'], ['Pendapatan', 'Rp ' . number_format($stat['pendapatan'], 0, ',', '.'), 'cash-stack'], ['Belum Dibayar', $stat['belum_bayar'], 'exclamation-circle']] as [$l, $v, $i])
  <div class="col-6 col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body d-flex justify-content-between">
    <div><div class="text-muted small">{{ $l }}</div><div class="fs-4 fw-bold">{{ $v }}</div></div><i class="bi bi-{{ $i }} fs-1 text-info"></i></div></div></div>
  @endforeach
</div>
<div class="row g-3">
  <div class="col-lg-7"><div class="card border-0 shadow-sm"><div class="card-body"><h6>Pendapatan Bulanan {{ now()->year }}</h6><canvas id="chart"></canvas></div></div></div>
  <div class="col-lg-5">
  <div class="card border-0 shadow-sm mb-3"><div class="card-body"><h6>Status Laundry</h6>
    @php $tot = max($perStatus->sum(), 1); $warna = ['Menunggu' => 'secondary', 'Diproses' => 'warning', 'Siap Diambil' => 'info', 'Selesai' => 'success']; @endphp
    @foreach ($warna as $st => $w)
      <div class="d-flex justify-content-between small"><span>{{ $st }}</span><b>{{ $perStatus[$st] ?? 0 }}</b></div>
      <div class="progress mb-2" style="height:8px"><div class="progress-bar bg-{{ $w }}" style="width:{{ round(($perStatus[$st] ?? 0) / $tot * 100) }}%"></div></div>
    @endforeach
  </div></div>
  <div class="card border-0 shadow-sm"><div class="card-body"><h6>Transaksi Terbaru</h6>
    <table class="table table-sm"><tbody>
    @forelse ($terbaru as $t)<tr><td>{{ $t->kode }}</td><td>{{ $t->customer->nama }}</td><td><span class="badge bg-info">{{ $t->status }}</span></td></tr>
    @empty<tr><td class="text-muted">Belum ada transaksi.</td></tr>@endforelse
    </tbody></table></div></div></div>
  </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const d = @json($bulanan);
new Chart(document.getElementById('chart'), {type:'bar', data:{labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
 datasets:[{label:'Pendapatan (Rp)', backgroundColor:'#0dcaf0', data:Array.from({length:12},(_,i)=>d[i+1]||0)}]}});
</script>
@endpush
