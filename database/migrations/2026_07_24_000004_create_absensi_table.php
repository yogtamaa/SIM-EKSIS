<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->cascadeOnDelete();
            $table->foreignId('anggota_id')->constrained('anggota_ekskul')->cascadeOnDelete();
            $table->string('status_hadir')->default('hadir');
            $table->timestamp('waktu_scan');
            $table->foreignId('dicatat_oleh')->constrained('users')->cascadeOnDelete();

            $table->unique(['kegiatan_id', 'anggota_id']);
            $table->index(['kegiatan_id', 'waktu_scan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
