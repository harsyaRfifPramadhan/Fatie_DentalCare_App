<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Class diagram: Pendaftaran.id_user_admin (admin yang menginput pendaftaran)
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('admin_id')->nullable()->after('patient_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('admin_id');
        });
    }
};
