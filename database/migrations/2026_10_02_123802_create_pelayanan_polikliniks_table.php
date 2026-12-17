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
        Schema::create('pelayanan_polikliniks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_poli', 100);
            $table->string('dokter_bertugas', 150);
            $table->integer('tarif_praktek')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelayanan_polikliniks');
    }
};
