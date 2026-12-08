<?php

return [
    'name' => 'Fatie Dental Care',
    'whatsapp' => env('CLINIC_WHATSAPP', '6280000000000'), // format internasional tanpa +
    'address' => 'Jl. Alamat Klinik No. 00, Depok, Jawa Barat',
    'phone' => env('CLINIC_PHONE', '0822-9996-0559'),
    'hours' => 'Senin – Sabtu, 09:00 – 21:00 WIB',

    // Kategori diagnosa (label kelas Naive Bayes)
    'diagnoses' => [
        'Konsultasi & Pemeriksaan',
        'Penambalan Gigi',
        'Pencabutan Gigi',
        'Scaling',
        'Perawatan Saluran Akar',
        'Perawatan Gigi Anak',
    ],

    // Pendaftaran online pasien + aturan anti-spam
    'online' => [
        'enabled' => env('ONLINE_REGISTRATION', true),
        'open' => '09:00',                // jam buka
        'close' => '21:00',               // jam tutup (slot terakhir = close - slot_minutes)
        'closed_days' => [0],             // 0 = Minggu (Carbon dayOfWeek)
        'slot_minutes' => 30,             // durasi tiap slot
        'slot_capacity' => 2,             // maksimal pasien per slot (online + admin)
        'max_days_ahead' => 14,           // boleh daftar maksimal 14 hari ke depan
        'min_lead_minutes' => 60,         // untuk hari ini: minimal 1 jam sebelum slot
        'max_pending_per_phone' => 2,     // maksimal antrean aktif per nomor HP
        'max_per_ip_per_day' => 5,        // maksimal pendaftaran per alamat IP per hari
        'min_fill_seconds' => 5,          // form diisi < 5 detik = bot
    ],
];
