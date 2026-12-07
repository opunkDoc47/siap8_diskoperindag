<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('katalogs', function (Blueprint $table) {
            $table->id();
            
            // Foreign key terhubung ke tabel umkms
            $table->foreignId('umkm_id')
                  ->constrained('umkms')
                  ->onDelete('cascade');

            $table->string('judul');
            
            // Kategori disesuaikan dengan sektor_usaha pada tabel umkms
            $table->enum('kategori', [
                'Kuliner', 
                'Kerajinan', 
                'Tenun', 
                'Perikanan', 
                'Pertanian', 
                'Mutiara', 
                'Pariwisata', 
                'Lainnya'
            ]);

            $table->unsignedInteger('jumlah_produk')->default(0);
            $table->enum('status', ['publik', 'draft'])->default('draft');
            $table->string('cover_image')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            // Indexing
            $table->index('kategori');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalogs');
    }
};