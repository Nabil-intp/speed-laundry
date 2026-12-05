<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private array $pesan = [
        'name.required' => 'Nama wajib diisi.', 'email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan.', 'password.required' => 'Password wajib diisi.', 'password.min' => 'Password minimal 8 karakter.',
        'role.required' => 'Role wajib dipilih.',
    ];
    private function rules(?User $u = null): array
    {
        return ['name' => 'required|max:100', 'email' => ['required', 'email', Rule::unique('users')->ignore($u?->id)],
                'password' => [$u ? 'nullable' : 'required', 'min:8'], 'role' => 'required|in:admin,kasir'];
    }

    public function index() { return view('users.index', ['users' => User::latest()->paginate(10)]); }
    public function create() { return view('users.form', ['user' => new User(['role' => 'kasir'])]); }
    public function store(Request $r)
    {
        $d = $r->validate($this->rules(), $this->pesan);
        $d['password'] = Hash::make($d['password']);
        User::create($d);
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }
    public function edit(User $user) { return view('users.form', compact('user')); }
    public function update(Request $r, User $user)
    {
        $d = $r->validate($this->rules($user), $this->pesan);
        $d['password'] ? $d['password'] = Hash::make($d['password']) : $d = collect($d)->except('password')->all();
        $user->update($d);
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
