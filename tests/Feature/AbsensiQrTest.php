<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AbsensiQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_qr_code_is_permanent_per_siswa_across_accepted_ekskul_memberships(): void
    {
        [$pembina, $siswa, $ekskulA, $ekskulB] = $this->makePembinaSiswaAndTwoEkskul();

        $pendaftaranA = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskulA->id,
            'status' => Pendaftaran::STATUS_PENDING,
            'tanggal_daftar' => now()->toDateString(),
        ]);
        $pendaftaranB = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskulB->id,
            'status' => Pendaftaran::STATUS_PENDING,
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($pembina)->patch(route('pembina.pendaftaran.accept', $pendaftaranA))->assertRedirect();
        $this->actingAs($pembina)->patch(route('pembina.pendaftaran.accept', $pendaftaranB))->assertRedirect();

        $qrCodes = AnggotaEkskul::where('siswa_id', $siswa->id)->pluck('qr_code')->unique();

        $this->assertCount(1, $qrCodes);
        $this->assertStringStartsWith('SIM-EKSIS-', $qrCodes->first());
    }

    public function test_pembina_can_create_kegiatan_for_own_ekskul(): void
    {
        [$pembina, , $ekskul] = $this->makePembinaSiswaAndEkskul();

        $this->actingAs($pembina)
            ->post(route('pembina.kegiatan.store'), [
                'ekskul_id' => $ekskul->id,
                'nama_kegiatan' => 'Latihan Rutin',
                'tanggal' => '2026-07-24',
                'jam' => '15:00',
            ])
            ->assertRedirect(route('pembina.kegiatan.index'));

        $this->assertDatabaseHas('kegiatan', [
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan Rutin',
            'jam' => '15:00',
        ]);
        $this->assertSame('2026-07-24', Kegiatan::first()->tanggal->toDateString());
    }

    public function test_pembina_cannot_create_kegiatan_for_other_pembina_ekskul(): void
    {
        [, , $ekskul] = $this->makePembinaSiswaAndEkskul();
        $otherPembina = User::create([
            'name' => 'Pembina Lain',
            'email' => 'other-pembina@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);

        $this->actingAs($otherPembina)
            ->post(route('pembina.kegiatan.store'), [
                'ekskul_id' => $ekskul->id,
                'nama_kegiatan' => 'Latihan Rutin',
                'tanggal' => '2026-07-24',
                'jam' => '15:00',
            ])
            ->assertSessionHasErrors('ekskul_id');
    }

    public function test_sekretaris_scan_records_attendance_with_kegiatan_status_and_timestamp(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-24 16:30:45'));
        [, $siswa, $ekskul] = $this->makePembinaSiswaAndEkskul();
        $sekretaris = $this->makeSekretaris();
        $anggota = AnggotaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => 'SIM-EKSIS-QR-SISWA-2026001',
            'status_aktif' => true,
        ]);
        $kegiatan = Kegiatan::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan Rutin',
            'tanggal' => '2026-07-24',
            'jam' => '15:00',
        ]);

        $this->actingAs($sekretaris)
            ->postJson(route('sekretaris.absensi.store'), [
                'kegiatan_id' => $kegiatan->id,
                'qr_code' => $anggota->qr_code,
            ])
            ->assertOk()
            ->assertJsonPath('siswa', $siswa->name)
            ->assertJsonPath('ekskul', $ekskul->nama);

        $this->assertDatabaseHas('absensi', [
            'kegiatan_id' => $kegiatan->id,
            'anggota_id' => $anggota->id,
            'status_hadir' => Absensi::STATUS_HADIR,
            'waktu_scan' => '2026-07-24 16:30:45',
            'dicatat_oleh' => $sekretaris->id,
        ]);

        Carbon::setTestNow();
    }

    public function test_sekretaris_scan_page_keeps_manual_qr_input_fallback(): void
    {
        [, , $ekskul] = $this->makePembinaSiswaAndEkskul();
        $sekretaris = $this->makeSekretaris();

        Kegiatan::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan Rutin',
            'tanggal' => '2026-07-24',
            'jam' => '15:00',
        ]);

        $this->actingAs($sekretaris)
            ->get(route('sekretaris.absensi.index'))
            ->assertOk()
            ->assertSee('Mulai Scan Kamera')
            ->assertSee('Input QR Code Manual')
            ->assertSee('name="qr_code"', false);
    }

    public function test_sekretaris_cannot_scan_same_member_twice_for_same_kegiatan(): void
    {
        [, $siswa, $ekskul] = $this->makePembinaSiswaAndEkskul();
        $sekretaris = $this->makeSekretaris();
        $anggota = AnggotaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => 'SIM-EKSIS-QR-SISWA-2026001',
            'status_aktif' => true,
        ]);
        $kegiatan = Kegiatan::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan Rutin',
            'tanggal' => '2026-07-24',
            'jam' => '15:00',
        ]);

        Absensi::create([
            'kegiatan_id' => $kegiatan->id,
            'anggota_id' => $anggota->id,
            'status_hadir' => Absensi::STATUS_HADIR,
            'waktu_scan' => now(),
            'dicatat_oleh' => $sekretaris->id,
        ]);

        $this->actingAs($sekretaris)
            ->postJson(route('sekretaris.absensi.store'), [
                'kegiatan_id' => $kegiatan->id,
                'qr_code' => $anggota->qr_code,
            ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Absensi anggota ini sudah tercatat untuk kegiatan tersebut.');
    }

    public function test_scan_rejects_qr_that_is_not_member_of_kegiatan_ekskul(): void
    {
        [, $siswa, $ekskulA, $ekskulB] = $this->makePembinaSiswaAndTwoEkskul();
        $sekretaris = $this->makeSekretaris();
        $anggotaEkskulA = AnggotaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskulA->id,
            'qr_code' => 'SIM-EKSIS-QR-SISWA-2026001',
            'status_aktif' => true,
        ]);
        $kegiatanEkskulB = Kegiatan::create([
            'ekskul_id' => $ekskulB->id,
            'nama_kegiatan' => 'Latihan Rutin',
            'tanggal' => '2026-07-24',
            'jam' => '15:00',
        ]);

        $this->actingAs($sekretaris)
            ->postJson(route('sekretaris.absensi.store'), [
                'kegiatan_id' => $kegiatanEkskulB->id,
                'qr_code' => $anggotaEkskulA->qr_code,
            ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'QR Code tidak terdaftar sebagai anggota aktif untuk kegiatan ini.');
    }

    private function makePembinaSiswaAndEkskul(): array
    {
        $pembina = User::create([
            'name' => 'Pembina',
            'email' => 'pembina@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);
        $siswa = User::create([
            'name' => 'Siswa',
            'nis' => '2026001',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
        $ekskul = Ekstrakurikuler::create([
            'nama' => 'Pramuka',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Jumat',
            'lokasi' => 'Lapangan',
            'kuota' => 20,
        ]);

        return [$pembina, $siswa, $ekskul];
    }

    private function makePembinaSiswaAndTwoEkskul(): array
    {
        [$pembina, $siswa, $ekskulA] = $this->makePembinaSiswaAndEkskul();
        $ekskulB = Ekstrakurikuler::create([
            'nama' => 'Futsal',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Rabu',
            'lokasi' => 'GOR',
            'kuota' => 20,
        ]);

        return [$pembina, $siswa, $ekskulA, $ekskulB];
    }

    private function makeSekretaris(): User
    {
        return User::create([
            'name' => 'Sekretaris',
            'email' => 'sekretaris@example.test',
            'password' => bcrypt('password'),
            'role' => 'sekretaris',
        ]);
    }
}
