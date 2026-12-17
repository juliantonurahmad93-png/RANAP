<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_pasien', function (Blueprint $table) {
            $table->id();
            $table->string('no_antrian', 20)->unique();
            $table->string('no_rm', 30)->unique();
            $table->string('nama_lengkap', 150);
            $table->string('nik', 16)->nullable();
            $table->string('no_bpjs', 20)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->enum('jenis_kunjungan', ['Baru', 'Lama'])->default('Baru');
            $table->string('poli_tujuan', 100);
            $table->text('keluhan_utama')->nullable();
            $table->enum('status_bpjs', ['BPJS Aktif', 'Non-BPJS (Umum)', 'BPJS Belum Sinkron'])->default('Non-BPJS (Umum)');
            $table->enum('status_antrean', ['Menunggu', 'Dipanggil', 'Selesai', 'UGD'])->default('Menunggu');
            $table->date('tanggal_kunjungan')->default(now());
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_pasien');
    }
};
