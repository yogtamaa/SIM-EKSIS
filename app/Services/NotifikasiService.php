<?php

namespace App\Services;

use App\Models\Kegiatan;
use App\Models\Notifikasi;
use App\Models\Pendaftaran;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Support\Collection;

class NotifikasiService
{
    public function buat(User $user, string $judul, string $pesan): Notifikasi
    {
        return Notifikasi::create([
            'user_id' => $user->id,
            'judul' => $judul,
            'pesan' => $pesan,
            'dibaca' => false,
        ]);
    }

    public function buatSekaliHari(User $user, string $judul, string $pesan): Notifikasi
    {
        $notifikasi = Notifikasi::query()
            ->where('user_id', $user->id)
            ->where('judul', $judul)
            ->where('pesan', $pesan)
            ->whereDate('created_at', now()->toDateString())
            ->first();

        return $notifikasi ?? $this->buat($user, $judul, $pesan);
    }

    public function pendaftaranDikirim(Pendaftaran $pendaftaran): void
    {
        $pendaftaran->loadMissing(['siswa', 'ekstrakurikuler.pembina']);

        if ($pendaftaran->ekstrakurikuler->pembina) {
            $this->buat(
                $pendaftaran->ekstrakurikuler->pembina,
                'Pendaftaran Ekskul Baru',
                $pendaftaran->siswa->name . ' mendaftar ke ' . $pendaftaran->ekstrakurikuler->nama . ' dan menunggu validasi.'
            );
        }
    }

    public function pendaftaranDivalidasi(Pendaftaran $pendaftaran): void
    {
        $pendaftaran->loadMissing(['siswa', 'ekstrakurikuler']);

        $status = $pendaftaran->status === Pendaftaran::STATUS_DITERIMA ? 'diterima' : 'ditolak';

        $this->buat(
            $pendaftaran->siswa,
            'Status Pendaftaran Ekskul',
            'Pendaftaran Anda ke ' . $pendaftaran->ekstrakurikuler->nama . ' telah ' . $status . '.'
        );
    }

    public function sertifikatDivalidasi(Sertifikat $sertifikat): void
    {
        $sertifikat->loadMissing('siswa');

        $status = $sertifikat->status === Sertifikat::STATUS_DISETUJUI ? 'disetujui' : 'ditolak';
        $pesan = 'Sertifikat ' . $sertifikat->kategori . ' tahun ' . $sertifikat->tahun . ' telah ' . $status . '.';

        if ($sertifikat->status === Sertifikat::STATUS_DITOLAK && $sertifikat->alasan_penolakan) {
            $pesan .= ' Alasan: ' . $sertifikat->alasan_penolakan;
        }

        $this->buat($sertifikat->siswa, 'Status Sertifikat', $pesan);
    }

    public function kegiatanDibuat(Kegiatan $kegiatan): void
    {
        $kegiatan->loadMissing(['ekstrakurikuler.anggota.siswa']);

        $kegiatan->ekstrakurikuler->anggota
            ->where('status_aktif', true)
            ->each(function ($anggota) use ($kegiatan): void {
                $this->buat(
                    $anggota->siswa,
                    'Pengingat Kegiatan',
                    'Kegiatan ' . $kegiatan->nama_kegiatan . ' untuk ' . $kegiatan->ekstrakurikuler->nama . ' dijadwalkan pada ' . $kegiatan->tanggal->format('d/m/Y') . ' pukul ' . $kegiatan->jam->format('H:i') . '.'
                );
            });
    }

    public function peringatanKurangAktif(Collection $kurangAktif): void
    {
        $kurangAktif->each(function (array $item): void {
            $this->buatSekaliHari(
                $item['siswa'],
                'Peringatan Kurang Aktif',
                'Anda tercatat absen ' . $item['absen_berturut'] . ' kali berturut-turut di ' . $item['ekskul']->nama . '. Batas saat ini ' . $item['batas_ketidakhadiran'] . ' kali.'
            );
        });
    }
}
