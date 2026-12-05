<?php
namespace App\Http\Controllers;
use App\Models\{Transaction, Customer, Service};
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    const STATUS = ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'];

    private function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id', 'service_id' => 'required|exists:services,id',
            'berat' => 'required|numeric|min:0.1|max:999', 'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_masuk', 'status' => 'required|in:' . implode(',', self::STATUS),
        ];
    }
    private array $pesan = [
        'customer_id.required' => 'Pelanggan wajib dipilih.', 'service_id.required' => 'Layanan wajib dipilih.',
        'berat.required' => 'Berat wajib diisi.', 'berat.numeric' => 'Berat harus berupa angka.', 'berat.min' => 'Berat minimal 0,1 kg.',
        'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.', 'tanggal_selesai.required' => 'Tanggal estimasi selesai wajib diisi.',
        'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal masuk.',
    ];

    private function kode(): string
    {
        $n = Transaction::whereDate('created_at', today())->count() + 1;
        return 'TRX-' . now()->format('Ymd') . '-' . str_pad($n, 4, '0', STR_PAD_LEFT);
    }
    private function hitung(array $d): array
    {
        $d['harga'] = Service::findOrFail($d['service_id'])->harga_per_kg;
        $d['subtotal'] = (int) round($d['berat'] * $d['harga']);
        return $d;
    }
    private function opsi(): array
    {
        return ['customers' => Customer::orderBy('nama')->get(), 'services' => Service::orderBy('nama')->get(), 'statuses' => self::STATUS];
    }

    public function index(Request $r)
    {
        $transactions = Transaction::with(['customer', 'service'])
            ->when($r->q, fn ($q, $s) => $q->where('kode', 'like', "%$s%"))
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10)->withQueryString();
        return view('transactions.index', ['transactions' => $transactions, 'statuses' => self::STATUS]);
    }
    public function create() { return view('transactions.form', $this->opsi() + ['transaction' => new Transaction(['status' => 'Menunggu', 'tanggal_masuk' => today()->toDateString()])]); }
    public function store(Request $r)
    {
        $d = $this->hitung($r->validate($this->rules(), $this->pesan));
        $d['kode'] = $this->kode();
        Transaction::create($d);
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }
    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'service', 'payments']);
        return view('transactions.show', compact('transaction'));
    }
    public function edit(Transaction $transaction) { return view('transactions.form', $this->opsi() + compact('transaction')); }
    public function update(Request $r, Transaction $transaction)
    {
        $transaction->update($this->hitung($r->validate($this->rules(), $this->pesan)));
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }
    public function destroy(Transaction $transaction)
    {
        $transaction->delete(); // pembayaran ikut terhapus (cascade)
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }
}
