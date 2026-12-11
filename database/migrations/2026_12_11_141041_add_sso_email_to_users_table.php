<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('sso_email')->nullable()->unique()->after('email');
        });
        DB::table('users')->whereNull('sso_email')
            ->whereRaw("lower(email) NOT LIKE '%@yepelepe.web.id' AND lower(email) NOT LIKE '%@erapor-smk.net'")
            ->update(['sso_email' => DB::raw('email')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_sso_email_unique');
            $table->dropColumn('sso_email');
        });
    }
};
