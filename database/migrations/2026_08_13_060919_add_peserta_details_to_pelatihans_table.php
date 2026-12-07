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
        Schema::table('pelatihans', function (Blueprint $table) {
            $table->integer('jumlah_peserta')->nullable()->after('status');
            $table->string('daftar_hadir')->nullable()->after('jumlah_peserta');
        });

        Schema::create('pelatihan_umkm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelatihan_id')->constrained('pelatihans')->onDelete('cascade');
            $table->foreignId('umkm_id')->constrained('umkms')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelatihan_umkm');

        Schema::table('pelatihans', function (Blueprint $table) {
            $table->dropColumn(['jumlah_peserta', 'daftar_hadir']);
        });
    }
};
