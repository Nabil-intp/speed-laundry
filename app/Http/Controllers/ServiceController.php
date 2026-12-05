<?php
namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    private function rules(): array
    {
        return ['nama' => 'required|max:100', 'jenis' => 'required|max:50', 'harga_per_kg' => 'required|numeric|min:1', 'estimasi' => 'required|max:50', 'deskripsi' => 'nullable'];
    }
    private array $pesan = [
        'nama.required' => 'Nama layanan wajib diisi.', 'jenis.required' => 'Jenis layanan wajib diisi.',
        'harga_per_kg.required' => 'Harga wajib diisi.', 'harga_per_kg.numeric' => 'Harga harus berupa angka.',
        'harga_per_kg.min' => 'Harga harus lebih dari 0.', 'estimasi.required' => 'Estimasi waktu wajib diisi.',
    ];

    public function index() { return view('services.index', ['services' => Service::latest()->paginate(10)]); }
    public function create() { return view('services.form', ['service' => new Service]); }
    public function store(Request $r)
    {
        Service::create($r->validate($this->rules(), $this->pesan));
        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }
    public function edit(Service $service) { return view('services.form', compact('service')); }
    public function update(Request $r, Service $service)
    {
        $service->update($r->validate($this->rules(), $this->pesan));
        return redirect()->route('services.index')->with('success', 'Layanan berhasil diperbarui.');
    }
    public function destroy(Service $service)
    {
        if ($service->transactions()->exists()) {
            return back()->with('error', 'Layanan sudah dipakai transaksi dan tidak bisa dihapus.');
        }
        $service->delete();
        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
