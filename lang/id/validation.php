<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Baris Bahasa Validasi (Validation Language Lines)
    |--------------------------------------------------------------------------
    */

    'accepted' => 'Isian :attribute harus diterima.',
    'active_url' => 'Isian :attribute bukan URL yang sah.',
    'after' => 'Isian :attribute harus berupa tanggal setelah :date.',
    'after_or_equal' => 'Isian :attribute harus berupa tanggal setelah atau sama dengan :date.',
    'alpha' => 'Isian :attribute hanya boleh berisi huruf.',
    'alpha_dash' => 'Isian :attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
    'alpha_num' => 'Isian :attribute hanya boleh berisi huruf dan angka.',
    'array' => 'Isian :attribute harus berupa sebuah array.',
    'before' => 'Isian :attribute harus berupa tanggal sebelum :date.',
    'between' => [
        'numeric' => 'Isian :attribute harus bernilai antara :min dan :max.',
        'file' => 'Ukuran berkas :attribute harus antara :min dan :max kilobita.',
        'string' => 'Isian :attribute harus berisi antara :min dan :max karakter.',
        'array' => 'Isian :attribute harus memiliki antara :min dan :max item.',
    ],
    'boolean' => 'Isian :attribute harus bernilai true atau false.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => 'Isian :attribute bukan tanggal yang valid.',
    'date_format' => 'Isian :attribute tidak cocok dengan format :format.',
    'different' => 'Isian :attribute dan :other harus berbeda.',
    'digits' => 'Isian :attribute harus berisi :digits digit.',
    'digits_between' => 'Isian :attribute harus bernilai antara :min dan :max digit.',
    'email' => 'Isian :attribute harus berupa alamat email yang valid.',
    'exists' => 'Data :attribute yang dipilih tidak terdaftar di database kami.',
    'filled' => 'Isian :attribute wajib diisi.',
    'image' => 'Isian :attribute harus berupa gambar.',
    'in' => 'Isian :attribute yang dipilih tidak valid.',
    'integer' => 'Isian :attribute harus berupa bilangan bulat.',
    'max' => [
        'numeric' => 'Isian :attribute tidak boleh lebih dari :max.',
        'file' => 'Ukuran berkas :attribute tidak boleh lebih dari :max kilobita.',
        'string' => 'Isian :attribute tidak boleh lebih dari :max karakter.',
        'array' => 'Isian :attribute tidak boleh memiliki lebih dari :max item.',
    ],
    'min' => [
        'numeric' => 'Isian :attribute minimal harus bernilai :min.',
        'file' => 'Ukuran berkas :attribute minimal harus :min kilobita.',
        'string' => 'Isian :attribute minimal harus berisi :min karakter.',
        'array' => 'Isian :attribute minimal harus memiliki :min item.',
    ],
    'not_in' => 'Isian :attribute yang dipilih tidak valid.',
    'numeric' => 'Isian :attribute harus berupa angka.',
    'password' => 'Kata sandi salah.',
    'required' => 'Kolom :attribute wajib diisi.',
    'same' => 'Isian :attribute dan :other harus sama.',
    'string' => 'Isian :attribute harus berupa teks.',
    'unique' => 'Isian :attribute sudah terdaftar di database kami, silakan gunakan yang lain.',
    'url' => 'Format isian :attribute tidak valid.',

    'attributes' => [
        'name' => 'Nama Lengkap',
        'email' => 'Alamat Email',
        'password' => 'Kata Sandi',
        'password_confirmation' => 'Konfirmasi Kata Sandi',
        'phone' => 'Nomor Telepon',
        'nik' => 'NIK (Nomor Induk Kependudukan)',
        'polyclinic_id' => 'Poliklinik',
        'doctor_id' => 'Dokter Spesialis',
        'visit_date' => 'Tanggal Kunjungan',
        'complaint' => 'Keluhan Medis',
        'payment_method' => 'Metode Pembayaran',
        'sip_number' => 'Nomor SIP Dokter',
        'specialization' => 'Spesialisasi',
        'room_name' => 'Nama Ruang / Kamar',
        'room_class' => 'Kelas Kamar',
        'total_beds' => 'Total Tempat Tidur',
        'occupied_beds' => 'Tempat Tidur Terisi',
        'price_per_night' => 'Tarif Per Malam',
        'code' => 'Kode Poliklinik',
    ],

];
