# Fatie Dental Care — Tahap 1 (Landing Page, Login, Admin Klinik)

> **Status: proyek sudah terpasang dan siap jalan** (Laravel 13, PHP 8.3, MySQL XAMPP).
> Langkah 1–5 di bawah sudah dikerjakan; bagian ini hanya untuk referensi / pemasangan ulang.

## Menjalankan (sehari-hari)

1. Nyalakan **MySQL** di XAMPP Control Panel.
2. Di folder proyek:
   ```bash
   php artisan serve
   ```
3. Buka http://127.0.0.1:8000

> PHP bawaan XAMPP (8.0) terlalu lama untuk Laravel 13 — jalankan dengan `php artisan serve`
> (memakai PHP 8.3 di `C:\php83`), bukan lewat `localhost/Fatie_DentalCare_App`.

Reset seluruh data ke kondisi awal (HATI-HATI, semua data terhapus): `php artisan migrate:fresh --seed`

## Perbaikan yang sudah diterapkan

- Kerangka Laravel lengkap ditambahkan (vendor, bootstrap, artisan, .env, dst.) — paket asli hanya lapisan kode.
- `config/app.php`: zona waktu kini membaca `APP_TIMEZONE` (default `Asia/Jakarta`); sebelumnya terkunci `UTC`
  sehingga "antrean hari ini" bisa salah tanggal pukul 00:00–07:00 WIB.
- `app/Models/User.php`: `username` dan `role` ditambahkan ke atribut `#[Fillable]` (gaya Laravel 13).
- Pagination: view `pagination::default` tidak ada lagi di Laravel 13 → memakai markup `bootstrap-4` + gaya di `admin.css`.
- Pesan validasi Bahasa Indonesia: `lang/id/validation.php`.

---

Paket ini adalah **lapisan kode** yang ditimpa ke proyek Laravel baru. Ikuti urutannya.

## (Referensi) 1. Buat proyek Laravel baru

```bash
composer create-project laravel/laravel fatie-dental
cd fatie-dental
```

Cek versinya dengan `php artisan --version` (pastikan Laravel 13 dan versi PHP Anda memenuhi syarat).

## 2. Salin isi paket ini ke proyek

Salin folder `app`, `config`, `database`, `public`, `resources`, `routes` dari paket ini ke dalam proyek,
**timpa jika diminta**. File yang ditimpa: `routes/web.php` dan `database/seeders/DatabaseSeeder.php`.

## 3. Atur MySQL di `.env`

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fatie_dental
DB_USERNAME=root
DB_PASSWORD=
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
CLINIC_WHATSAPP=62812xxxxxxx
```

Buat database kosong `fatie_dental` di MySQL (phpMyAdmin atau `CREATE DATABASE fatie_dental;`).

## 4. Tambah dua kolom di model User

Buka `app/Models/User.php`, tambahkan `username` dan `role` ke `$fillable`:

```php
#[Fillable(['name', 'username', 'role', 'email', 'password'])]   // Laravel 13 (sudah diterapkan)
```

## 5. Migrasi, seed, jalankan

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun awal (ganti setelah dipakai!)

| Peran  | Username | Password   |
|--------|----------|------------|
| Admin  | admin    | admin123   |
| Dokter | dokter   | dokter123  |

## Isi tahap ini

- `/` landing page (sesuai desain), tombol WhatsApp mengikuti `CLINIC_WHATSAPP`
- `/login` login dengan pilihan peran (Admin Klinik / Dokter Gigi)
- `/admin` dashboard, pendaftaran pasien (otomatis klasifikasi Naive Bayes), data pasien (cari/ubah/hapus), data training (tambah/hapus/filter)
- `/dokter` baru halaman sementara

## Naive Bayes (untuk bab metode skripsi)

File: `app/Services/NaiveBayesClassifier.php`. Multinomial Naive Bayes + Laplace smoothing,
alur sama dengan activity diagram: preprocessing, hitung probabilitas, ambil nilai tertinggi, simpan.
Model dilatih ulang dari tabel `training_data` setiap ada pendaftaran, sehingga data latih baru langsung berpengaruh.

## Penting

- **Data latih bawaan (48 kalimat) hanyalah contoh.** Untuk skripsi, ganti dengan keluhan nyata dari klinik
  dan siapkan data uji terpisah untuk menghitung akurasi.
- Testimoni dan statistik di landing page masih contoh. Alamat/telepon ada di `config/clinic.php`.

## Tahap 2 — melengkapi sesuai folder `desaindanalur/` (sudah diterapkan)

Mengikuti use case, activity diagram, class diagram, dan mockup di `desaindanalur/`:

| Peran | Menu | Keterangan |
|---|---|---|
| Admin | Dashboard, Pendaftaran Pasien, Data Pasien, Data Training | sudah ada di tahap 1; pendaftaran kini mencatat **admin penginput** (`admin_id` = id_user_admin) dan bisa dibatalkan selama belum diperiksa |
| Admin | **Rekam Medis** | daftar rekam medis per periode + riwayat tiap pasien (tombol "Riwayat" di Data Pasien) dan **Cetak Riwayat** |
| Admin | **Laporan** | laporan medis per periode/status, rekap per kategori, **kesesuaian Naive Bayes vs tindakan final dokter**, Cetak (PDF via browser) & Ekspor CSV |
| Dokter | **Antrean Hari Ini** | kartu Pasien Hari Ini / Menunggu / Selesai / Pasien Berikutnya + tabel rekomendasi diagnosa NB, tombol **Periksa** |
| Dokter | **Periksa (Detail Rekam Medis)** | data pasien, riwayat kunjungan sebelumnya, keluhan & diagnosa NB, input **Tindakan Final** + catatan → status antrean menjadi **Selesai** |
| Dokter | **Riwayat Pasien**, **Rekam Medis** | cari pasien & lihat/cetak riwayat |

Tabel baru: `medical_records` (rekam medis: registration_id, doctor_id, final_action, doctor_notes).
Logo klinik: `public/images/logo-fatie.png` (dipotong dari `desaindanalur/logo sticker remove bg.png`), favicon `public/images/favicon.png`.
Telepon/WA klinik diambil dari logo (0822-9996-0559) — ubah di `.env` (`CLINIC_PHONE`, `CLINIC_WHATSAPP`) bila berbeda.

### Data demo (fiktif)
```bash
php artisan db:seed --class=DemoDataSeeder     # isi pasien, antrean hari ini, rekam medis contoh
php artisan migrate:fresh --seed               # kosongkan lagi (hanya akun + data latih)
```

## Belum dikerjakan

Pembayaran Midtrans (di luar use case pada desaindanalur).
