<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->integer('stok')->default(0)->after('harga');
        });

        // Ubah kolom kategori dari ENUM menjadi VARCHAR agar mendukung kategori kustom Off-taker
        DB::statement("ALTER TABLE produks MODIFY COLUMN kategori VARCHAR(255) NOT NULL");
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('stok');
        });
    }
};
