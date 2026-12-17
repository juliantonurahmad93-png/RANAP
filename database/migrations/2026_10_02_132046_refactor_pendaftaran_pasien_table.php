<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            // Hapus kolom data pasien yang sudah pindah ke tabel pasiens
            // Tapi pertahankan no_rm sebagai foreign key
            $table->dropUnique(['no_rm']); // hapus unique constraint dulu
        });

        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->dropColumn([
                'nama_lengkap',
                'nik',
                'no_bpjs',
                'tanggal_lahir',
                'jenis_kelamin',
                'alamat',
                'no_hp',
            ]);
        });

        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            // Tambahkan foreign key ke tabel pasiens via no_rm
            $table->string('no_rm', 30)->index()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_pasien', function (Blueprint $table) {
            $table->string('nama_lengkap', 150)->after('no_rm');
            $table->string('nik', 16)->nullable()->after('nama_lengkap');
            $table->string('no_bpjs', 20)->nullable()->after('nik');
            $table->date('tanggal_lahir')->nullable()->after('no_bpjs');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('jenis_kelamin');
            $table->string('no_hp', 20)->nullable()->after('alamat');
            $table->unique('no_rm');
        });
    }
};
