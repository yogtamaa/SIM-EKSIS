<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiAkhir extends Model
{
    protected $table = 'nilai_akhir';

    public $timestamps = false;

    protected $fillable = [
        'anggota_id',
        'nilai_kehadiran',
        'nilai_prestasi',
        'nilai_akhir',
        'periode',
    ];

    protected function casts(): array
    {
        return [
            'nilai_kehadiran' => 'decimal:2',
            'nilai_prestasi' => 'decimal:2',
            'nilai_akhir' => 'decimal:2',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(AnggotaEkskul::class, 'anggota_id');
    }
}
