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
        Schema::table('jasa_layanans', function (Blueprint $table) {
            $table->string('kategori', 100)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jasa_layanans', function (Blueprint $table) {
            $table->string('kategori', 100)->default('Umum')->change();
        });
    }
};
