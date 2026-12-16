<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Hapus unique constraint lama (sesuaikan nama jika berbeda)
            $table->dropUnique('attendances_user_id_attendance_date_unique');
            // Buat unique baru yang mencakup company_id
            $table->unique(['user_id', 'attendance_date', 'company_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_user_id_attendance_date_company_id_unique');
            $table->unique(['user_id', 'attendance_date']);
        });
    }
};
