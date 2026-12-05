# SPEED LAUNDRY (Tahap 1) — Laravel 11 + MySQL

Paket ini adalah file yang **ditimpa/ditambahkan** ke instalasi Laravel baru.

## Instalasi
1. Siapkan PHP >= 8.2, Composer, MySQL (XAMPP/Laragon boleh).
2. `composer create-project laravel/laravel speed-laundry` lalu `cd speed-laundry`
3. Salin isi folder paket ini (app, database, resources, routes) ke proyek, timpa jika diminta.
4. Buat database MySQL kosong: `speed_laundry`.
5. Salin `.env.example` ke `.env`, lalu atur `DB_CONNECTION=mysql`, `DB_DATABASE=speed_laundry`, `DB_USERNAME`, `DB_PASSWORD` (jangan upload `.env` ke GitHub).
6. Edit `app/Models/User.php`: tambahkan `'role'` ke `$fillable`.
7. Edit `bootstrap/app.php`, di dalam `->withMiddleware(...)`:
   `$middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);`
8. `php artisan key:generate`
9. `php artisan migrate --seed`
10. `php artisan serve` → buka http://127.0.0.1:8000

## Akun awal
- Admin: admin@speedlaundry.test / password
- Kasir: kasir@speedlaundry.test / password
(Segera ganti password setelah login.)

## Status
Semua tahap selesai: 5 modul CRUD, dashboard, laporan + cetak, profil, role, validasi bahasa Indonesia.
Langkah akhir: uji manual semua fitur, lalu upload ke GitHub tanpa .env.

## Cara penggunaan singkat
- **Admin**: semua menu. **Kasir**: Pelanggan, Transaksi, Pembayaran, Laporan, Profil.
- Alur: tambah Pelanggan → (Admin) atur Layanan → buat Transaksi → catat Pembayaran (status DP/Lunas otomatis) → ubah status pengerjaan → lihat Laporan dan cetak.
- Upload ke GitHub: pastikan `.env` ada di `.gitignore` (default Laravel sudah).

## Pengaturan akhir
1. Di `.env` lokal: `APP_NAME="SPEED LAUNDRY"`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_TIMEZONE` boleh diatur ke `Asia/Jakarta` di `config/app.php`.
2. File `lang/id/validation.php` sudah disediakan (pesan validasi bahasa Indonesia).
3. `.env.example` bawaan Laravel berisi nilai kosong/default; **jangan** mengisinya dengan password asli. `.env` sudah masuk `.gitignore` bawaan Laravel.
4. Cek sebelum push: `git status` tidak boleh menampilkan `.env`.

## Struktur view
`layouts/app` (halaman utama) memakai `partials/sidebar`, `partials/navbar`, `partials/footer`; `layouts/auth` dipakai halaman login; `partials/hapus` adalah modal konfirmasi hapus yang dipakai semua modul.

## Daftar uji manual
Login admin dan kasir → CRUD tiap modul → hitung subtotal → catat DP lalu pelunasan → cek status di dashboard → laporan + cetak → akses `/users` sebagai kasir (harus 403).
