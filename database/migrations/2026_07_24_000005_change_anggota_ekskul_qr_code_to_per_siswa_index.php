<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota_ekskul', function (Blueprint $table) {
            $table->dropUnique(['qr_code']);
            $table->index('qr_code');
        });
    }

    public function down(): void
    {
        Schema::table('anggota_ekskul', function (Blueprint $table) {
            $table->dropIndex(['qr_code']);
            $table->unique('qr_code');
        });
    }
};
