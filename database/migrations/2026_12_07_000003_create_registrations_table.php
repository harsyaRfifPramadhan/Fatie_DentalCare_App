<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->date('visit_date');
            $table->time('visit_time');
            $table->text('complaint');                       // teks keluhan asli
            $table->text('complaint_clean')->nullable();     // hasil preprocessing
            $table->string('predicted_diagnosis')->nullable(); // diagnosa awal (Naive Bayes)
            $table->decimal('confidence', 5, 2)->nullable();   // persen, mis. 96.40
            $table->string('status', 20)->default('menunggu'); // menunggu | selesai
            $table->timestamps();

            $table->index(['visit_date', 'visit_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
