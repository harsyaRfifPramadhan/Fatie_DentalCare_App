<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Class diagram: rekam medis (id_rm, id_pendaftaran, id_user_dokter, tindakan_final, catatan_dokter)
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->constrained()->cascadeOnDelete(); // relasi 1–1
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('final_action');            // tindakan final dokter
            $table->text('doctor_notes')->nullable();  // catatan dokter
            $table->timestamps();

            $table->index('final_action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
