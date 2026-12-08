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
];
