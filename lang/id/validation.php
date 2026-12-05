<?php
return [
    'required' => ':attribute wajib diisi.',
    'email' => 'Format :attribute tidak valid.',
    'unique' => ':attribute sudah digunakan.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'numeric' => ':attribute harus berupa angka.',
    'date' => ':attribute bukan tanggal yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'regex' => 'Format :attribute tidak valid.',
    'after_or_equal' => ':attribute harus sama dengan atau setelah :date.',
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.'],
    'attributes' => [
        'name' => 'Nama', 'nama' => 'Nama', 'email' => 'Email', 'password' => 'Password', 'role' => 'Role',
        'telepon' => 'Nomor telepon', 'alamat' => 'Alamat', 'jenis' => 'Jenis layanan', 'harga_per_kg' => 'Harga',
        'estimasi' => 'Estimasi waktu', 'customer_id' => 'Pelanggan', 'service_id' => 'Layanan', 'berat' => 'Berat',
        'tanggal_masuk' => 'Tanggal masuk', 'tanggal_selesai' => 'Tanggal selesai', 'status' => 'Status',
        'transaction_id' => 'Transaksi', 'jumlah_dibayar' => 'Jumlah dibayar', 'metode' => 'Metode pembayaran',
        'tanggal' => 'Tanggal', 'dari' => 'Tanggal awal', 'sampai' => 'Tanggal akhir',
    ],
];
