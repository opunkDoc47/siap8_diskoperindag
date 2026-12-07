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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['Lokal', 'Nasional', 'Internasional'])->default('Lokal');
            $table->string('location');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('tenant_quota')->default(0);
            $table->unsignedInteger('tenant_registered')->default(0);
            $table->enum('status', ['Pendaftaran Dibuka', 'Berjalan', 'Selesai', 'Dibatalkan'])
                ->default('Pendaftaran Dibuka');
            $table->unsignedInteger('visitor_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
