<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private function rules(): array
    {
        return ['nama' => 'required|max:100', 'telepon' => ['required', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'], 'alamat' => 'required'];
    }
    private array $pesan = [
        'nama.required' => 'Nama wajib diisi.',
        'telepon.required' => 'Nomor telepon wajib diisi.',
        'telepon.regex' => 'Format nomor telepon tidak valid (contoh: 08123456789).',
        'alamat.required' => 'Alamat wajib diisi.',
    ];

    public function index(Request $request)
    {
        $customers = Customer::when($request->q, fn ($q, $s) => $q->where('nama', 'like', "%$s%")->orWhere('telepon', 'like', "%$s%"))
            ->latest()->paginate(10)->withQueryString();
        return view('customers.index', compact('customers'));
    }
    public function create() { return view('customers.form', ['customer' => new Customer]); }
    public function store(Request $request)
    {
        Customer::create($request->validate($this->rules(), $this->pesan));
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }
    public function show(Customer $customer) { return view('customers.show', compact('customer')); }
    public function edit(Customer $customer) { return view('customers.form', compact('customer')); }
    public function update(Request $request, Customer $customer)
    {
        $customer->update($request->validate($this->rules(), $this->pesan));
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }
    public function destroy(Customer $customer)
    {
        if ($customer->transactions()->exists()) {
            return back()->with('error', 'Pelanggan memiliki transaksi dan tidak bisa dihapus.');
        }
        $customer->delete();
        return back()->with('success', 'Pelanggan berhasil dihapus.');
    }
}
