<?php

namespace App\Services;

use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\NilaiAkhir;
use App\Models\Sertifikat;
use Illuminate\Support\Collection;

class NilaiAkhirService
{
    public function laporan(Ekstrakurikuler $ekskul, string $periode): Collection
    {
        $ekskul->loadMissing([
            'anggota.siswa.sertifikat',
            'anggota.absensi',
            'anggota.nilaiAkhir',
            'kegiatan',
        ]);

        $kegiatanIds = $ekskul->kegiatan->pluck('id');
        $totalKegiatan = $kegiatanIds->count();

        return $ekskul->anggota
            ->where('status_aktif', true)
            ->sortBy(fn (AnggotaEkskul $anggota) => $anggota->siswa->name)
            ->values()
            ->map(function (AnggotaEkskul $anggota) use ($kegiatanIds, $totalKegiatan, $periode) {
                $nilai = $anggota->nilaiAkhir->firstWhere('periode', $periode);
                $calculated = $this->hitungNilai($anggota, $kegiatanIds, $totalKegiatan);

                return [
                    'anggota' => $anggota,
                    'siswa' => $anggota->siswa,
                    'nilai_kehadiran' => $nilai?->nilai_kehadiran !== null ? (float) $nilai->nilai_kehadiran : $calculated['nilai_kehadiran'],
                    'nilai_prestasi' => $nilai?->nilai_prestasi !== null ? (float) $nilai->nilai_prestasi : $calculated['nilai_prestasi'],
                    'nilai_akhir' => $nilai?->nilai_akhir !== null ? (float) $nilai->nilai_akhir : $calculated['nilai_akhir'],
                    'jumlah_hadir' => $calculated['jumlah_hadir'],
                    'total_kegiatan' => $totalKegiatan,
                    'jumlah_prestasi' => $calculated['jumlah_prestasi'],
                    'sudah_disimpan' => $nilai !== null,
                ];
            });
    }

    public function simpan(Ekstrakurikuler $ekskul, string $periode, array $nilaiPrestasiInput = []): Collection
    {
        $ekskul->loadMissing(['anggota.siswa.sertifikat', 'anggota.absensi', 'kegiatan']);

        $kegiatanIds = $ekskul->kegiatan->pluck('id');
        $totalKegiatan = $kegiatanIds->count();

        return $ekskul->anggota
            ->where('status_aktif', true)
            ->values()
            ->map(function (AnggotaEkskul $anggota) use ($kegiatanIds, $totalKegiatan, $periode, $nilaiPrestasiInput) {
                $nilaiPrestasi = $nilaiPrestasiInput[$anggota->id] ?? null;
                $nilai = $this->hitungNilai(
                    $anggota,
                    $kegiatanIds,
                    $totalKegiatan,
                    $nilaiPrestasi !== null && $nilaiPrestasi !== '' ? (float) $nilaiPrestasi : null
                );

                return NilaiAkhir::updateOrCreate(
                    [
                        'anggota_id' => $anggota->id,
                        'periode' => $periode,
                    ],
                    [
                        'nilai_kehadiran' => $nilai['nilai_kehadiran'],
                        'nilai_prestasi' => $nilai['nilai_prestasi'],
                        'nilai_akhir' => $nilai['nilai_akhir'],
                    ]
                );
            });
    }

    private function hitungNilai(AnggotaEkskul $anggota, Collection $kegiatanIds, int $totalKegiatan, ?float $nilaiPrestasiInput = null): array
    {
        $jumlahHadir = $anggota->absensi
            ->whereIn('kegiatan_id', $kegiatanIds)
            ->count();
        $jumlahPrestasi = $anggota->siswa->sertifikat
            ->where('status', Sertifikat::STATUS_DISETUJUI)
            ->count();

        $nilaiKehadiran = $totalKegiatan > 0 ? round(($jumlahHadir / $totalKegiatan) * 100, 2) : 0;
        $nilaiPrestasi = $nilaiPrestasiInput ?? min(100, $jumlahPrestasi * 20);

        return [
            'nilai_kehadiran' => $nilaiKehadiran,
            'nilai_prestasi' => $nilaiPrestasi,
            'nilai_akhir' => round(($nilaiKehadiran * 0.7) + ($nilaiPrestasi * 0.3), 2),
            'jumlah_hadir' => $jumlahHadir,
            'jumlah_prestasi' => $jumlahPrestasi,
        ];
    }
}
