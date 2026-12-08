<?php

return [
    'name' => 'Fatie Dental Care',
    'whatsapp' => env('CLINIC_WHATSAPP', '6280000000000'), // format internasional tanpa +
    'address' => 'Jl. Alamat Klinik No. 00, Depok, Jawa Barat',
    'phone' => '0000-0000-0000',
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
];
