<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelis', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('id');
        });

        // Buat kolom profil & password nullable agar login Google 1-klik bisa langsung membuat akun
        DB::statement("ALTER TABLE pembelis MODIFY COLUMN nama_usaha VARCHAR(255) NULL");
        DB::statement("ALTER TABLE pembelis MODIFY COLUMN no_hp VARCHAR(255) NULL");
        DB::statement("ALTER TABLE pembelis MODIFY COLUMN alamat TEXT NULL");
        DB::statement("ALTER TABLE pembelis MODIFY COLUMN password VARCHAR(255) NULL");
    }

    public function down(): void
    {
        Schema::table('pembelis', function (Blueprint $table) {
            $table->dropColumn('google_id');
        });
    }
};
