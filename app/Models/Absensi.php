<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    public const STATUS_HADIR = 'hadir';

    protected $table = 'absensi';

    public $timestamps = false;

    protected $fillable = [
        'kegiatan_id',
        'anggota_id',
        'status_hadir',
        'waktu_scan',
        'dicatat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'waktu_scan' => 'datetime',
        ];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(AnggotaEkskul::class, 'anggota_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
