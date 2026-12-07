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
        Schema::table('akun_umkm', function (Blueprint $table) {
            $table->string('email')->nullable()->unique()->after('umkm_id');
            $table->string('username')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('akun_umkm', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->string('username')->nullable(false)->change();
        });
    }
};
