<?php

namespace App\Services;

use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Support\Collection;

class KehadiranService
{
    public function ringkasanPembina(User $pembina): array
    {
        $ekskuls = $pembina->ekstrakurikulerDibina()
            ->with(['anggota.siswa', 'anggota.absensi', 'kegiatan.absensi'])
            ->orderBy('nama')
            ->get();

        $ringkasanEkskul = $ekskuls->map(fn (Ekstrakurikuler $ekskul) => $this->ringkasanEkskul($ekskul));
        $totalAnggota = $ringkasanEkskul->sum('jumlah_anggota');
        $totalKesempatan = $ringkasanEkskul->sum('total_kesempatan');
        $totalHadir = $ringkasanEkskul->sum('total_hadir');

        return [
            'ringkasanEkskul' => $ringkasanEkskul,
            'totalAnggota' => $totalAnggota,
            'rataRataKehadiran' => $totalKesempatan > 0 ? round(($totalHadir / $totalKesempatan) * 100, 1) : 0,
            'kurangAktif' => $ringkasanEkskul->flatMap(fn (array $item) => $item['kurang_aktif'])->values(),
        ];
    }

    public function ringkasanEkskul(Ekstrakurikuler $ekskul): array
    {
        $anggotaAktif = $ekskul->anggota->where('status_aktif', true)->values();
        $kegiatan = $ekskul->kegiatan
            ->sortByDesc(fn ($item) => $item->tanggal->format('Ymd') . $item->jam->format('Hi'))
            ->values();
        $jumlahKegiatan = $kegiatan->count();
        $jumlahAnggota = $anggotaAktif->count();
        $totalKesempatan = $jumlahAnggota * $jumlahKegiatan;
        $totalHadir = $kegiatan->sum(fn ($item) => $item->absensi->count());
        $batas = (int) ($ekskul->batas_ketidakhadiran ?: 3);
        $anggotaStats = $anggotaAktif->map(fn (AnggotaEkskul $anggota) => $this->ringkasanAnggota($anggota, $kegiatan, $batas, $ekskul));

        return [
            'ekskul' => $ekskul,
            'jumlah_anggota' => $jumlahAnggota,
            'jumlah_kegiatan' => $jumlahKegiatan,
            'total_kesempatan' => $totalKesempatan,
            'total_hadir' => $totalHadir,
            'persentase_kehadiran' => $totalKesempatan > 0 ? round(($totalHadir / $totalKesempatan) * 100, 1) : 0,
            'anggota_stats' => $anggotaStats,
            'kurang_aktif' => $anggotaStats->where('kurang_aktif', true)->values(),
        ];
    }

    private function ringkasanAnggota(AnggotaEkskul $anggota, Collection $kegiatan, int $batas, Ekstrakurikuler $ekskul): array
    {
        $hadirKegiatanIds = $anggota->absensi->pluck('kegiatan_id')->all();
        $hadir = $kegiatan->whereIn('id', $hadirKegiatanIds)->count();
        $absenBerturut = 0;

        foreach ($kegiatan as $item) {
            if (in_array($item->id, $hadirKegiatanIds, true)) {
                break;
            }

            $absenBerturut++;
        }

        $jumlahKegiatan = $kegiatan->count();

        return [
            'anggota' => $anggota,
            'siswa' => $anggota->siswa,
            'ekskul' => $ekskul,
            'hadir' => $hadir,
            'total_kegiatan' => $jumlahKegiatan,
            'persentase_kehadiran' => $jumlahKegiatan > 0 ? round(($hadir / $jumlahKegiatan) * 100, 1) : 0,
            'absen_berturut' => $absenBerturut,
            'batas_ketidakhadiran' => $batas,
            'kurang_aktif' => $jumlahKegiatan > 0 && $absenBerturut >= $batas,
        ];
    }
}
