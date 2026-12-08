<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun awal. WAJIB diganti passwordnya setelah login pertama.
        User::unguarded(function () {
            User::updateOrCreate(['username' => 'admin'], [
                'name' => 'Admin Klinik',
                'email' => 'admin@fatiedental.test',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]);

            User::updateOrCreate(['username' => 'dokter'], [
                'name' => 'drg. Fatie',
                'email' => 'dokter@fatiedental.test',
                'role' => 'dokter',
                'password' => Hash::make('dokter123'),
            ]);
        });

        $this->call(TrainingDataSeeder::class);
    }
}
