<?php
namespace App\Http\Controllers;
use App\Models\{Transaction, Payment};
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari'], ['sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.']);
        $dari = $r->dari ?: now()->startOfMonth()->toDateString();
        $sampai = $r->sampai ?: now()->toDateString();
        $transactions = Transaction::with(['customer', 'service'])->whereBetween('tanggal_masuk', [$dari, $sampai])->orderBy('tanggal_masuk')->get();
        $payments = Payment::with('transaction')->whereBetween('tanggal', [$dari, $sampai])->orderBy('tanggal')->get();
        $perStatus = $transactions->groupBy('status')->map->count();
        return view('reports.index', compact('dari', 'sampai', 'transactions', 'payments', 'perStatus'));
    }
}
