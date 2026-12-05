<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['admin', 'kasir'])->default('kasir');
        });
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('telepon', 20);
            $t->text('alamat');
            $t->timestamps();
        });
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('jenis');
            $t->unsignedInteger('harga_per_kg');
            $t->string('estimasi');
            $t->text('deskripsi')->nullable();
            $t->timestamps();
        });
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->foreignId('customer_id')->constrained()->restrictOnDelete();
            $t->foreignId('service_id')->constrained()->restrictOnDelete();
            $t->decimal('berat', 8, 2);
            $t->unsignedInteger('harga');
            $t->unsignedBigInteger('subtotal');
            $t->date('tanggal_masuk');
            $t->date('tanggal_selesai');
            $t->enum('status', ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'])->default('Menunggu');
            $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('jumlah_dibayar');
            $t->enum('metode', ['Tunai', 'Transfer']);
            $t->date('tanggal');
            $t->enum('status', ['Belum Dibayar', 'DP', 'Lunas'])->default('Belum Dibayar');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('services');
        Schema::dropIfExists('customers');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
