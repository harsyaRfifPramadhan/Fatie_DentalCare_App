<?php

namespace Database\Seeders;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Registration;
use App\Models\TrainingData;
use App\Models\User;
use App\Services\NaiveBayesClassifier;
use App\Services\OnlineRegistrationGuard;
use Illuminate\Database\Seeder;

/**
 * DATA DEMO FIKTIF untuk mencoba alur sistem (antrean dokter, rekam medis, laporan).
 * Jalankan: php artisan db:seed --class=DemoDataSeeder
 * Hapus semua data demo: php artisan migrate:fresh --seed
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $nb = (new NaiveBayesClassifier())->train(TrainingData::all());
        $admin = User::where('role', 'admin')->first();
        $doctor = User::where('role', 'dokter')->first();
        $today = now()->startOfDay();

        // [nama, telepon, hari lalu, jam, keluhan, tindakan final (null = masih menunggu), catatan]
        $visits = [
            ['Rudi Hartono', '0812-3456-7890', 330, '10:00', 'Gigi berlubang ngilu saat minum dingin', 'Penambalan Gigi', 'Tambal komposit gigi 36'],
            ['Rudi Hartono', '0812-3456-7890', 175, '14:00', 'Karang gigi menumpuk, gusi bengkak', 'Scaling', 'Kontrol 6 bulan lagi'],
            ['Siti Aminah', '0813-2222-1111', 40, '11:00', 'Gusi berdarah saat sikat gigi dan bau mulut', 'Scaling', 'Scaling RA/RB'],
            ['Budi Santoso', '0815-7777-8888', 20, '16:00', 'Ingin periksa gigi rutin', 'Konsultasi & Pemeriksaan', 'Kondisi baik'],
            ['Dewi Lestari', '0857-1234-0000', 6, '13:00', 'Anak saya gigi susunya berlubang hitam', 'Perawatan Gigi Anak', 'Aplikasi fluor, edukasi orang tua'],
            ['Andi Wijaya', '0819-5555-4444', 3, '19:00', 'Gigi sakit berdenyut sampai tidak bisa tidur', 'Perawatan Saluran Akar', 'PSA kunjungan 1, kontrol 1 minggu'],
            ['Andi Wijaya', '0819-5555-4444', 2, '10:30', 'Gigi bungsu tumbuh miring sakit dan bengkak', 'Pencabutan Gigi', 'Rujuk odontektomi'],
            // antrean hari ini (seperti mockup)
            ['Budi Santoso', '0815-7777-8888', 0, '09:00', 'Gigi berlubang ngilu saat minum dingin', 'Penambalan Gigi', 'Tambal gigi 46'],
            ['Siti Aminah', '0813-2222-1111', 0, '10:00', 'Karang gigi banyak, gusi bengkak', 'Scaling', 'Scaling ulang, sikat gigi 2x sehari'],
            ['Rudi Hartono', '0812-3456-7890', 0, '11:30', 'Gigi patah terasa nyeri dan berdarah', null, null],
            ['Lina Marlina', '0821-9090-8080', 0, '13:00', 'Bau mulut dan karang gigi', null, null],
        ];

        foreach ($visits as [$name, $phone, $daysAgo, $time, $complaint, $final, $notes]) {
            $patient = Patient::firstOrCreate(['name' => $name, 'phone' => $phone]);
            if ($patient->wasRecentlyCreated) {
                $patient->forceFill(['created_at' => $today->copy()->subDays(max($daysAgo, 1))])->save();
            }
            $res = $nb->classify($complaint);
            $reg = Registration::create([
                'patient_id' => $patient->id,
                'admin_id' => $admin?->id,
                'source' => 'admin',
                'phone_normalized' => OnlineRegistrationGuard::normalizePhone($phone),
                'verified_at' => now(),
                'verified_by' => $admin?->id,
                'visit_date' => $today->copy()->subDays($daysAgo)->toDateString(),
                'visit_time' => $time,
                'complaint' => $complaint,
                'complaint_clean' => $res['clean'],
                'predicted_diagnosis' => $res['diagnosis'],
                'confidence' => $res['confidence'],
                'status' => $final ? 'selesai' : 'menunggu',
            ]);
            if ($final) {
                MedicalRecord::create([
                    'registration_id' => $reg->id, 'doctor_id' => $doctor?->id,
                    'final_action' => $final, 'doctor_notes' => $notes,
                ]);
            }
        }
    }
}
