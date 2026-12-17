<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah waktu_berobat di pendaftaran_pasien
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->time('waktu_berobat')->nullable()->after('tanggal_kunjungan');
        });

        // Tambah waktu_keluar di pembayarans
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->time('waktu_keluar')->nullable()->after('kasir_name');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->dropColumn('waktu_berobat');
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn('waktu_keluar');
        });
    }
};
