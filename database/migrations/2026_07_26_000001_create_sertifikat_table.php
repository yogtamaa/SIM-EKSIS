<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->string('kategori');
            $table->string('tingkat_lomba');
            $table->year('tahun');
            $table->string('file_path');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('validator_id')->nullable()->constrained('users')->nullOnDelete();

            $table->index(['siswa_id', 'status']);
            $table->index(['status', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikat');
    }
};
