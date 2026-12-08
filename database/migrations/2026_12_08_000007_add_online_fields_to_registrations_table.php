<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('source', 10)->default('admin')->after('admin_id');   // admin | online
            $table->string('booking_code', 20)->nullable()->unique()->after('source');
            $table->string('phone_normalized', 20)->nullable()->after('booking_code'); // untuk cek duplikat
            $table->string('ip_address', 45)->nullable()->after('phone_normalized');
            $table->timestamp('verified_at')->nullable()->after('status');        // dikonfirmasi admin
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->index(['phone_normalized', 'visit_date']);
        });

        // Pendaftaran lama (input admin) dianggap sudah terkonfirmasi
        DB::table('registrations')->update(['verified_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropIndex(['phone_normalized', 'visit_date']);
            $table->dropConstrainedForeignId('verified_by');
            $table->dropUnique(['booking_code']);
            $table->dropColumn(['source', 'booking_code', 'phone_normalized', 'ip_address', 'verified_at']);
        });
    }
};
