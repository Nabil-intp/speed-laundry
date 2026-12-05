<?php
namespace App\Http\Controllers;
use App\Models\{Payment, Transaction};
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    private array $pesan = [
        'transaction_id.required' => 'Transaksi wajib dipilih.', 'transaction_id.exists' => 'Transaksi tidak ditemukan.',
        'jumlah_dibayar.required' => 'Jumlah dibayar wajib diisi.', 'jumlah_dibayar.numeric' => 'Jumlah dibayar harus berupa angka.',
        'jumlah_dibayar.min' => 'Jumlah dibayar harus lebih dari 0.', 'metode.required' => 'Metode pembayaran wajib dipilih.',
        'tanggal.required' => 'Tanggal pembayaran wajib diisi.',
    ];
    private function rules(): array
    {
        return ['transaction_id' => 'required|exists:transactions,id', 'jumlah_dibayar' => 'required|numeric|min:1',
                'metode' => 'required|in:Tunai,Transfer', 'tanggal' => 'required|date'];
    }
    // Pastikan tidak melebihi sisa tagihan, lalu hitung ulang status semua pembayaran transaksi.
    private function simpan(array $d, ?Payment $payment = null): void
    {
        $trx = Transaction::with('payments')->findOrFail($d['transaction_id']);
        $lain = $trx->payments->where('id', '!=', $payment?->id)->sum('jumlah_dibayar');
        if ($lain + $d['jumlah_dibayar'] > $trx->subtotal) {
            throw ValidationException::withMessages(['jumlah_dibayar' => 'Jumlah melebihi sisa tagihan (Rp ' . number_format($trx->subtotal - $lain, 0, ',', '.') . ').']);
        }
        $d['status'] = 'DP';
        $payment ? $payment->update($d) : Payment::create($d);
        $total = $trx->payments()->sum('jumlah_dibayar');
        $trx->payments()->update(['status' => $total >= $trx->subtotal ? 'Lunas' : 'DP']);
    }
    private function opsi(): array
    {
        return ['transactions' => Transaction::with(['customer', 'payments'])->latest()->get()];
    }

    public function index()
    {
        $payments = Payment::with('transaction.payments')->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }
    public function create() { return view('payments.form', $this->opsi() + ['payment' => new Payment(['tanggal' => today()->toDateString(), 'metode' => 'Tunai'])]); }
    public function store(Request $r)
    {
        $this->simpan($r->validate($this->rules(), $this->pesan));
        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }
    public function show(Payment $payment)
    {
        $payment->load('transaction.customer', 'transaction.payments');
        return view('payments.show', compact('payment'));
    }
    public function edit(Payment $payment) { return view('payments.form', $this->opsi() + compact('payment')); }
    public function update(Request $r, Payment $payment)
    {
        $this->simpan($r->validate($this->rules(), $this->pesan), $payment);
        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }
    public function destroy(Payment $payment)
    {
        $trx = $payment->transaction;
        $payment->delete();
        $total = $trx->payments()->sum('jumlah_dibayar');
        $trx->payments()->update(['status' => $total >= $trx->subtotal ? 'Lunas' : 'DP']);
        return back()->with('success', 'Pembayaran berhasil dihapus.');
    }
}
