<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nilai PKL per TP kini boleh desimal (mis. 85,5); sebelumnya smallint.
        Schema::table('nilai_pkl', function (Blueprint $table) {
            $table->decimal('nilai', 5, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('nilai_pkl', function (Blueprint $table) {
            $table->smallInteger('nilai')->change();
        });
    }
};
