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
        Schema::create('jasa_layanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_layanan', 50)->unique();
            $table->string('nama_layanan', 150);
            $table->string('kategori', 100)->default('Umum');
            $table->integer('tarif')->default(0);
            $table->string('satuan', 50)->default('Per Tindakan');
            $table->text('keterangan')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jasa_layanans');
    }
};
