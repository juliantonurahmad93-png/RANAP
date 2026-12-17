<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            // Ganti waktu_keluar dari time → datetime agar menyimpan tanggal + jam
            $table->dropColumn('waktu_keluar');
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->datetime('waktu_keluar')->nullable()->after('kasir_name');
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn('waktu_keluar');
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->time('waktu_keluar')->nullable()->after('kasir_name');
        });
    }
};
