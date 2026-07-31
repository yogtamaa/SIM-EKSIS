<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $table = 'ekstrakurikuler';

    protected $fillable = [
        'nama',
        'deskripsi',
        'pembina_id',
        'jadwal',
        'lokasi',
        'kuota',
        'batas_ketidakhadiran',
    ];

    /**
     * Get the pembina (coach) associated with this extracurricular.
     */
    public function pembina(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembina_id');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'ekskul_id');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaEkskul::class, 'ekskul_id');
    }

    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'ekskul_id');
    }
}
