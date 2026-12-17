<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->dropColumn('waktu_berobat');
        });

        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->datetime('waktu_berobat')->nullable()->after('tanggal_kunjungan');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->dropColumn('waktu_berobat');
        });

        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->time('waktu_berobat')->nullable()->after('tanggal_kunjungan');
        });
    }
};
