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
        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->string('nama_pemilik');
            $table->string('no_hp');
            $table->text('alamat');
            $table->enum('kecamatan', ['Pemenang', 'Tanjung', 'Gangga', 'Kayangan', 'Bayan']);
            $table->enum('sektor_usaha', ['Kuliner', 'Kerajinan', 'Tenun', 'Perikanan', 'Pertanian', 'Mutiara', 'Pariwisata', 'Lainnya']);
            $table->string('foto');
            $table->enum('status_verifikasi', ['belum diverifikasi', 'terverifikasi'])->default('belum diverifikasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
