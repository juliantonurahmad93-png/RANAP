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
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            // Drop global unique index on no_antrian
            $table->dropUnique('pendaftaran_pasien_no_antrian_unique');

            // Add composite unique index for date and queue number
            $table->unique(['tanggal_kunjungan', 'no_antrian'], 'pendaftaran_tanggal_antrian_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->dropUnique('pendaftaran_tanggal_antrian_unique');
            $table->unique('no_antrian', 'pendaftaran_pasien_no_antrian_unique');
        });
    }
};
