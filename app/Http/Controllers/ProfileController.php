<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit() { return view('profile.edit', ['user' => auth()->user()]); }
    public function update(Request $r)
    {
        $u = $r->user();
        $d = $r->validate(
            ['name' => 'required|max:100', 'email' => ['required', 'email', Rule::unique('users')->ignore($u->id)], 'password' => 'nullable|min:8|confirmed'],
            ['name.required' => 'Nama wajib diisi.', 'email.unique' => 'Email sudah digunakan.', 'password.min' => 'Password minimal 8 karakter.', 'password.confirmed' => 'Konfirmasi password tidak cocok.']
        );
        $d['password'] ? $d['password'] = Hash::make($d['password']) : $d = collect($d)->except('password')->all();
        $u->update($d); // role tidak bisa diubah dari profil
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
