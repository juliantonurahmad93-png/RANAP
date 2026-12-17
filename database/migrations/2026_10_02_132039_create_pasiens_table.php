<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel pasiens (master data pasien)
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('no_rm', 30)->unique();
            $table->string('nama_lengkap', 150);
            $table->string('nik', 16)->nullable()->unique();
            $table->string('no_bpjs', 20)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();
        });

        // Migrasi data dari pendaftaran_pasien ke pasiens
        // Ambil data unik berdasarkan no_rm
        $existing = DB::table('pendaftaran_pasien')
            ->select('no_rm', 'nama_lengkap', 'nik', 'no_bpjs', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'no_hp', 'created_at', 'updated_at')
            ->orderBy('created_at', 'asc')
            ->get();

        $migrated = [];
        foreach ($existing as $row) {
            if (!in_array($row->no_rm, $migrated)) {
                $migrated[] = $row->no_rm;
                DB::table('pasiens')->insert([
                    'no_rm'          => $row->no_rm,
                    'nama_lengkap'   => $row->nama_lengkap,
                    'nik'            => $row->nik,
                    'no_bpjs'        => $row->no_bpjs,
                    'tanggal_lahir'  => $row->tanggal_lahir,
                    'jenis_kelamin'  => $row->jenis_kelamin,
                    'alamat'         => $row->alamat,
                    'no_hp'          => $row->no_hp,
                    'created_at'     => $row->created_at,
                    'updated_at'     => $row->updated_at,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
