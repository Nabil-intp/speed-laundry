<?php
namespace App\Http\Controllers;
use App\Models\{Customer, Transaction, Payment};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stat = [
            'pelanggan' => Customer::count(),
            'transaksi' => Transaction::count(),
            'diproses'  => Transaction::where('status', 'Diproses')->count(),
            'selesai'   => Transaction::where('status', 'Selesai')->count(),
            'pendapatan' => Payment::sum('jumlah_dibayar'),
            'belum_bayar' => Transaction::doesntHave('payments')->count(),
        ];
        $terbaru = Transaction::with(['customer', 'service'])->latest()->take(5)->get();
        $bulanan = Payment::selectRaw('MONTH(tanggal) as bulan, SUM(jumlah_dibayar) as total')
            ->whereYear('tanggal', now()->year)->groupBy('bulan')->pluck('total', 'bulan');
        $perStatus = Transaction::select('status', DB::raw('COUNT(*) as n'))->groupBy('status')->pluck('n', 'status');
        return view('dashboard', compact('stat', 'terbaru', 'bulanan', 'perStatus'));
    }
}
