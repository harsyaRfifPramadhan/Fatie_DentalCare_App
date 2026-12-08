<?php

namespace Database\Seeders;

use App\Models\TrainingData;
use Illuminate\Database\Seeder;

/**
 * Data latih awal untuk Naive Bayes.
 * CATATAN SKRIPSI: ini hanya data contoh agar sistem bisa langsung dicoba.
 * Ganti/tambah dengan data keluhan nyata dari Fatie Dental Care
 * melalui menu "Data Training" agar akurasi bisa dipertanggungjawabkan.
 */
class TrainingDataSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Penambalan Gigi' => [
                'Gigi berlubang ngilu saat minum dingin',
                'Ada lubang kecil di gigi geraham dan ngilu saat makan manis',
                'Gigi bolong dan sering tersangkut makanan',
                'Tambalan gigi lama lepas dan gigi terasa ngilu',
                'Gigi berlubang hitam di bagian atas',
                'Gigi ngilu kena air es dan ada lubang',
                'Gigi depan patah sedikit ingin ditambal',
                'Lubang di gigi makin besar dan ngilu saat makan es krim',
            ],
            'Pencabutan Gigi' => [
                'Gigi patah terasa nyeri dan berdarah',
                'Gigi bungsu tumbuh miring sakit dan bengkak',
                'Gigi goyang parah ingin dicabut',
                'Sisa akar gigi masih ada dan sakit',
                'Gigi geraham sakit sekali dan sudah tidak bisa ditambal',
                'Gigi susu tidak mau lepas dan goyang ingin dicabut',
                'Gigi bungsu nyeri pipi bengkak susah membuka mulut',
                'Gigi rusak parah patah tinggal akar nyeri berdarah',
            ],
            'Scaling' => [
                'Karang gigi banyak gusi bengkak',
                'Gusi berdarah saat menyikat gigi dan ada karang gigi',
                'Bau mulut dan karang gigi menumpuk',
                'Gigi kuning berplak ingin dibersihkan',
                'Gusi merah bengkak dan mudah berdarah karang gigi tebal',
                'Napas bau dan gigi kotor ingin scaling',
                'Karang gigi menumpuk gusi bengkak bengkak',
                'Plak gigi tebal gusi sering berdarah dan bau mulut',
            ],
            'Perawatan Saluran Akar' => [
                'Gigi sakit berdenyut terutama malam hari',
                'Nyeri gigi menjalar ke telinga dan kepala berdenyut',
                'Gigi berlubang dalam sakit berdenyut tidak hilang dengan obat',
                'Gigi sakit sekali saat kena panas dan berdenyut',
                'Gusi bernanah dan gigi berlubang besar sakit berdenyut',
                'Sakit gigi terus menerus sampai tidak bisa tidur',
                'Gigi hitam berlubang dalam nyeri hebat menjalar ke kepala',
                'Pernah ditambal tapi sekarang sakit berdenyut dan gusi bengkak bernanah',
            ],
            'Perawatan Gigi Anak' => [
                'Anak saya gigi susunya berlubang hitam',
                'Anak tidak mau makan karena gigi susu sakit',
                'Gigi anak ompong goyang dan sakit usia lima tahun',
                'Anak takut ke dokter gigi gigi susu berlubang',
                'Gigi anak hitam dan sering menangis saat makan',
                'Anak umur enam tahun gigi tumbuh berantakan ingin diperiksa',
                'Gigi susu anak patah karena jatuh',
                'Anak balita gigi keropos hitam karena minum susu botol',
            ],
            'Konsultasi & Pemeriksaan' => [
                'Ingin periksa gigi rutin enam bulan sekali',
                'Konsultasi pemasangan behel dan kawat gigi',
                'Ingin cek kondisi gigi secara menyeluruh',
                'Ingin konsultasi memutihkan gigi',
                'Kontrol rutin gigi tidak ada keluhan',
                'Gigi terlihat berantakan ingin konsultasi merapikan',
                'Periksa gigi sebelum menikah',
                'Konsultasi gigi tidak rata dan ingin tahu perawatannya',
            ],
        ];

        foreach ($data as $diagnosis => $complaints) {
            foreach ($complaints as $complaint) {
                TrainingData::firstOrCreate(
                    ['complaint' => $complaint, 'diagnosis' => $diagnosis]
                );
            }
        }
    }
}
