# SPEED LAUNDRY

Aplikasi web manajemen laundry berbasis Laravel dan MySQL. Dibuat sebagai Tugas Pengganti UTS mata kuliah Pemrograman Web.

## Deskripsi
SPEED LAUNDRY membantu pengelolaan usaha laundry: pencatatan pelanggan, layanan dan harga, transaksi, pembayaran, pemantauan status pengerjaan, serta laporan pendapatan.

## Fitur Utama
- Login dan logout (Laravel authentication), password di-hash, dua role: **Admin** dan **Kasir**.
- Dashboard dengan statistik, status laundry, transaksi terbaru, dan grafik pendapatan bulanan dari data asli database.
- CRUD **Pelanggan** (cari, pagination), **Layanan** (Admin), **Transaksi** (kode otomatis, subtotal otomatis, cari kode, filter status), **Pembayaran** (status DP/Lunas otomatis, sisa tagihan), **Pengguna** (Admin).
- Laporan transaksi dan pembayaran dengan filter tanggal dan tampilan cetak.
- Profil pengguna, modal konfirmasi hapus, validasi form berbahasa Indonesia.
- Keamanan: CSRF, middleware `auth`, middleware `role`, validasi input, Eloquent ORM.

## Teknologi
Laravel (PHP 8.3), MySQL, Blade, Bootstrap 5, Bootstrap Icons, Chart.js.

## Tabel dan Relasi
`users`, `customers`, `services`, `transactions`, `payments`.
Customer 1-N Transaction, Service 1-N Transaction, Transaction 1-N Payment.

## Cara Menjalankan
1. Pasang PHP 8.2+, Composer, dan MySQL (mis. XAMPP).
2. Clone repository lalu masuk ke foldernya:
   ```
   git clone <link-repository>
   cd <nama-folder>
   composer install
   ```
3. Salin `.env.example` menjadi `.env`, lalu atur database:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=speed_laundry
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database kosong `speed_laundry` di phpMyAdmin.
5. Jalankan:
   ```
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000`.

## Akun Awal (dari seeder)
| Role  | Email                    | Password |
|-------|--------------------------|----------|
| Admin | admin@speedlaundry.test  | password |
| Kasir | kasir@speedlaundry.test  | password |

Ganti password setelah login pertama (menu Profil). Akun ini hanya untuk pengembangan lokal.

## Hak Akses
- **Admin**: seluruh menu.
- **Kasir**: Pelanggan, Transaksi, Pembayaran, Laporan, Profil.

## Anggota Kelompok
| Nama | NIM | Kelas |
|------|-----|-------|
| [Nabil Ma'ruf Basalamah] | [10124086] | [IF-3] |
| [Defrian] | [10124107] | [IF-3] |
