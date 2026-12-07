<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->foreignId('pembeli_id')->nullable()->after('id')->constrained('pembelis')->nullOnDelete();
            $table->string('nama_usaha_pemesan')->nullable()->after('nama_pemesan');
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pembeli_id');
            $table->dropColumn('nama_usaha_pemesan');
        });
    }
};
