<?php

// Pesan validasi Bahasa Indonesia (aturan yang umum dipakai)
return [
    'accepted' => ':Attribute harus disetujui.',
    'after_or_equal' => ':Attribute harus tanggal setelah atau sama dengan :date.',
    'alpha_dash' => ':Attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
    'before' => ':Attribute harus tanggal sebelum :date.',
    'boolean' => ':Attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Password salah.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'date_format' => ':Attribute tidak sesuai format :format.',
    'digits' => ':Attribute harus :digits digit.',
    'email' => ':Attribute harus alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'file' => ':Attribute harus berupa berkas.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus bilangan bulat.',
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'file' => ':Attribute maksimal :max kilobyte.',
        'string' => ':Attribute maksimal :max karakter.',
        'array' => ':Attribute maksimal :max item.',
    ],
    'mimes' => ':Attribute harus berkas bertipe: :values.',
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'file' => ':Attribute minimal :min kilobyte.',
        'string' => ':Attribute minimal :min karakter.',
        'array' => ':Attribute minimal :min item.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',

    'custom' => [
        'visit_time' => ['date_format' => 'Jam perawatan tidak valid (contoh: 09:30).'],
    ],

    'attributes' => [
        'name' => 'nama pasien',
        'phone' => 'nomor telepon',
        'visit_date' => 'tanggal kedatangan',
        'visit_time' => 'jam perawatan',
        'complaint' => 'keluhan',
        'diagnosis' => 'kategori diagnosa',
        'username' => 'username',
        'password' => 'password',
        'role' => 'peran',
    ],
];
