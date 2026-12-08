<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_data', function (Blueprint $table) {
            $table->id();
            $table->text('complaint');
            $table->string('diagnosis');
            $table->timestamps();

            $table->index('diagnosis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_data');
    }
};
