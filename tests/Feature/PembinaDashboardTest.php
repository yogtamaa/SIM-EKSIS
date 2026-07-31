<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembinaDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_attendance_summary_inactive_members_and_chart_data(): void
    {
        [$pembina, $ekskul, $anggotaAktif, $anggotaKurangAktif, $sekretaris] = $this->makeDashboardData();
        $kegiatan = $this->makeFourKegiatan($ekskul);

        foreach ($kegiatan as $item) {
            Absensi::create([
                'kegiatan_id' => $item->id,
                'anggota_id' => $anggotaAktif->id,
                'status_hadir' => Absensi::STATUS_HADIR,
                'waktu_scan' => now(),
                'dicatat_oleh' => $sekretaris->id,
            ]);
        }

        Absensi::create([
            'kegiatan_id' => $kegiatan->last()->id,
            'anggota_id' => $anggotaKurangAktif->id,
            'status_hadir' => Absensi::STATUS_HADIR,
            'waktu_scan' => now(),
            'dicatat_oleh' => $sekretaris->id,
        ]);

        $this->actingAs($pembina)
            ->get(route('pembina.dashboard'))
            ->assertOk()
            ->assertSee('Jumlah Anggota Aktif')
            ->assertSee('Rata-rata Kehadiran')
            ->assertSee('Kehadiran per Ekstrakurikuler')
            ->assertSee('Daftar Kurang Aktif')
            ->assertSee('Rekap Kehadiran Anggota')
            ->assertSee($anggotaKurangAktif->siswa->name)
            ->assertSee('Kurang Aktif')
            ->assertSee('62.5%');
    }

    public function test_pembina_can_update_absence_threshold_for_own_ekskul(): void
    {
        [$pembina, $ekskul] = $this->makePembinaAndEkskul();

        $this->actingAs($pembina)
            ->patch(route('pembina.ekstrakurikuler.batas.update', $ekskul), [
                'batas_ketidakhadiran' => 2,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ekstrakurikuler', [
            'id' => $ekskul->id,
            'batas_ketidakhadiran' => 2,
        ]);
    }

    public function test_pembina_cannot_update_absence_threshold_for_other_ekskul(): void
    {
        [, $ekskul] = $this->makePembinaAndEkskul();
        $otherPembina = User::create([
            'name' => 'Pembina Lain',
            'email' => 'other@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);

        $this->actingAs($otherPembina)
            ->patch(route('pembina.ekstrakurikuler.batas.update', $ekskul), [
                'batas_ketidakhadiran' => 2,
            ])
            ->assertForbidden();
    }

    private function makeDashboardData(): array
    {
        [$pembina, $ekskul] = $this->makePembinaAndEkskul();
        $siswaAktif = User::create([
            'name' => 'Siswa Aktif',
            'nis' => '2026001',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
        $siswaKurangAktif = User::create([
            'name' => 'Siswa Kurang Aktif',
            'nis' => '2026002',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
        $anggotaAktif = AnggotaEkskul::create([
            'siswa_id' => $siswaAktif->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => 'SIM-EKSIS-AKTIF',
            'status_aktif' => true,
        ]);
        $anggotaKurangAktif = AnggotaEkskul::create([
            'siswa_id' => $siswaKurangAktif->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => 'SIM-EKSIS-KURANG-AKTIF',
            'status_aktif' => true,
        ]);
        $sekretaris = User::create([
            'name' => 'Sekretaris',
            'email' => 'sekretaris@example.test',
            'password' => bcrypt('password'),
            'role' => 'sekretaris',
        ]);

        return [$pembina, $ekskul, $anggotaAktif, $anggotaKurangAktif, $sekretaris];
    }

    private function makePembinaAndEkskul(): array
    {
        $pembina = User::create([
            'name' => 'Pembina',
            'email' => 'pembina@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);
        $ekskul = Ekstrakurikuler::create([
            'nama' => 'Pramuka',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Jumat',
            'lokasi' => 'Lapangan',
            'kuota' => 20,
            'batas_ketidakhadiran' => 3,
        ]);

        return [$pembina, $ekskul];
    }

    private function makeFourKegiatan(Ekstrakurikuler $ekskul)
    {
        return collect([
            ['Latihan 1', '2026-07-01'],
            ['Latihan 2', '2026-07-08'],
            ['Latihan 3', '2026-07-15'],
            ['Latihan 4', '2026-07-22'],
        ])->map(fn (array $item) => Kegiatan::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => $item[0],
            'tanggal' => $item[1],
            'jam' => '15:00',
        ]));
    }
}
