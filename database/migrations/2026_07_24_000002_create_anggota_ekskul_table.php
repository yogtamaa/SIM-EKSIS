<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota_ekskul', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ekskul_id')->constrained('ekstrakurikuler')->cascadeOnDelete();
            $table->string('qr_code')->unique();
            $table->boolean('status_aktif')->default(true);

            $table->unique(['siswa_id', 'ekskul_id']);
            $table->index(['ekskul_id', 'status_aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_ekskul');
    }
};
