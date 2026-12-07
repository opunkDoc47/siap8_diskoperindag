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
        Schema::table('umkms', function (Blueprint $table) {
            $table->string('medsos_facebook')->nullable()->after('website');
            $table->string('medsos_instagram')->nullable()->after('medsos_facebook');
            $table->string('medsos_path')->nullable()->after('medsos_instagram');
            $table->string('medsos_twitter')->nullable()->after('medsos_path');
            $table->string('medsos_threads')->nullable()->after('medsos_twitter');
            $table->string('medsos_lainnya')->nullable()->after('medsos_threads');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn([
                'medsos_facebook',
                'medsos_instagram',
                'medsos_path',
                'medsos_twitter',
                'medsos_threads',
                'medsos_lainnya',
            ]);
        });
    }
};
