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
        Schema::table('produks', function (Blueprint $table) {
            $table->string('no_halal')->nullable()->after('kategori');
            $table->string('no_pirt')->nullable()->after('no_halal');
            $table->string('no_bpom')->nullable()->after('no_pirt');
            $table->string('no_hki')->nullable()->after('no_bpom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['no_halal', 'no_pirt', 'no_bpom', 'no_hki']);
        });
    }
};
