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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 50)->unique();
            $table->unsignedBigInteger('pendaftaran_pasien_id');
            $table->string('no_rm', 50);
            $table->string('nama_pasien', 150);
            $table->integer('total_poli')->default(0);
            $table->integer('total_obat')->default(0);
            $table->integer('total_layanan_tambahan')->default(0);
            $table->integer('subtotal')->default(0);
            $table->integer('diskon')->default(0);
            $table->integer('total_bayar')->default(0);
            $table->integer('jumlah_dibayar')->default(0);
            $table->integer('kembalian')->default(0);
            $table->string('metode_pembayaran', 50)->default('Cash');
            $table->string('status_pembayaran', 50)->default('Lunas');
            $table->string('kasir_name', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembayaran_id')->constrained('pembayarans')->onDelete('cascade');
            $table->string('jenis_item', 50); // 'poli', 'obat', 'layanan_tambahan'
            $table->string('nama_item', 150);
            $table->integer('harga')->default(0);
            $table->integer('jumlah')->default(1);
            $table->integer('subtotal')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_details');
        Schema::dropIfExists('pembayarans');
    }
};
