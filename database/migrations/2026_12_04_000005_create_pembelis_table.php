<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->enum('jenis_usaha', ['Restoran', 'Hotel', 'Villa / Resort', 'Kafe', 'Catering', 'Toko / Retail', 'Lainnya'])->default('Restoran');
            $table->string('nama_pic');
            $table->string('no_hp');
            $table->string('email')->unique();
            $table->text('alamat');
            $table->string('kecamatan')->default('Pemenang');
            $table->string('password');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelis');
    }
};
