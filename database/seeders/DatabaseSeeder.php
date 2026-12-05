<?php
namespace Database\Seeders;
use App\Models\{User, Service};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@speedlaundry.test', 'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Kasir', 'email' => 'kasir@speedlaundry.test', 'password' => Hash::make('password'), 'role' => 'kasir']);
        foreach ([['Cuci Kering', 'Reguler', 6000, '2 hari'], ['Cuci Setrika', 'Reguler', 8000, '3 hari'], ['Setrika Saja', 'Reguler', 5000, '1 hari'], ['Laundry Express', 'Express', 12000, '6 jam'], ['Laundry Bed Cover', 'Khusus', 25000, '3 hari']] as [$n, $j, $h, $e]) {
            Service::create(['nama' => $n, 'jenis' => $j, 'harga_per_kg' => $h, 'estimasi' => $e]);
        }
    }
}
