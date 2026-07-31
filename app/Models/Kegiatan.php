<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    public $timestamps = false;

    protected $fillable = [
        'ekskul_id',
        'nama_kegiatan',
        'tanggal',
        'jam',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jam' => 'datetime:H:i',
        ];
    }

    public function ekstrakurikuler(): BelongsTo
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'kegiatan_id');
    }
}
