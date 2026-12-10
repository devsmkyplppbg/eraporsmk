<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Wali kelas yang diatur admin (bukan dari Dapodik). Satu baris per rombel supaya sinkron
     * Dapodik tidak menimpa wali pilihan sekolah.
     */
    public function up(): void
    {
        Schema::create('rombel_wali', function (Blueprint $table) {
            $table->uuid('rombongan_belajar_id')->primary();
            $table->uuid('guru_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rombel_wali');
    }
};
