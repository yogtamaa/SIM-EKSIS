<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\Kegiatan;
use App\Models\Notifikasi;
use App\Models\Pendaftaran;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_registration_creates_in_app_notification_for_pembina(): void
    {
        [$pembina, $siswa, $ekskul] = $this->makeUsersAndEkskul();

        $this->actingAs($siswa)
            ->post(route('siswa.pendaftaran.store', $ekskul))
            ->assertRedirect();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $pembina->id,
            'judul' => 'Pendaftaran Ekskul Baru',
            'dibaca' => false,
        ]);
    }

    public function test_pembina_validation_creates_registration_status_notification_for_student(): void
    {
        [$pembina, $siswa, $ekskul] = $this->makeUsersAndEkskul();
        $pendaftaran = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'status' => Pendaftaran::STATUS_PENDING,
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($pembina)
            ->patch(route('pembina.pendaftaran.accept', $pendaftaran))
            ->assertRedirect();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $siswa->id,
            'judul' => 'Status Pendaftaran Ekskul',
            'dibaca' => false,
        ]);
    }

    public function test_certificate_validation_creates_status_notification_for_student(): void
    {
        [, $siswa] = $this->makeUsersAndEkskul();
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'must_change_password' => false,
        ]);
        $sertifikat = Sertifikat::create([
            'siswa_id' => $siswa->id,
            'kategori' => 'Lomba',
            'tingkat_lomba' => 'Kota',
            'tahun' => 2026,
            'file_path' => 'sertifikat/dummy.pdf',
            'status' => Sertifikat::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.sertifikat.reject', $sertifikat), [
                'alasan_penolakan' => 'Berkas tidak jelas.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $siswa->id,
            'judul' => 'Status Sertifikat',
            'dibaca' => false,
        ]);
        $this->assertStringContainsString('Berkas tidak jelas', Notifikasi::where('user_id', $siswa->id)->first()->pesan);
    }

    public function test_kegiatan_creation_creates_reminder_notification_for_active_members(): void
    {
        [$pembina, $siswa, $ekskul] = $this->makeUsersAndEkskul();
        AnggotaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => 'SIM-EKSIS-QR-SISWA-2026001',
            'status_aktif' => true,
        ]);

        $this->actingAs($pembina)
            ->post(route('pembina.kegiatan.store'), [
                'ekskul_id' => $ekskul->id,
                'nama_kegiatan' => 'Latihan Rutin',
                'tanggal' => '2026-07-30',
                'jam' => '15:00',
            ])
            ->assertRedirect(route('pembina.kegiatan.index'));

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $siswa->id,
            'judul' => 'Pengingat Kegiatan',
            'dibaca' => false,
        ]);
    }

    public function test_dashboard_creates_inactive_warning_once_per_day(): void
    {
        [$pembina, $siswa, $ekskul] = $this->makeUsersAndEkskul(['batas_ketidakhadiran' => 2]);
        AnggotaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => 'SIM-EKSIS-QR-SISWA-2026001',
            'status_aktif' => true,
        ]);

        Kegiatan::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan 1',
            'tanggal' => '2026-07-29',
            'jam' => '15:00',
        ]);
        Kegiatan::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan 2',
            'tanggal' => '2026-07-30',
            'jam' => '15:00',
        ]);

        $this->actingAs($pembina)->get(route('pembina.dashboard'))->assertOk();
        $this->actingAs($pembina)->get(route('pembina.dashboard'))->assertOk();

        $this->assertDatabaseCount('notifikasi', 1);
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $siswa->id,
            'judul' => 'Peringatan Kurang Aktif',
        ]);
    }

    public function test_user_can_view_and_mark_notifications_as_read_but_sekretaris_cannot_access_it(): void
    {
        [, $siswa] = $this->makeUsersAndEkskul();
        $sekretaris = User::create([
            'name' => 'Sekretaris',
            'email' => 'sekretaris@example.test',
            'password' => bcrypt('password'),
            'role' => 'sekretaris',
            'must_change_password' => false,
        ]);
        $notifikasi = Notifikasi::create([
            'user_id' => $siswa->id,
            'judul' => 'Status Sertifikat',
            'pesan' => 'Sertifikat disetujui.',
            'dibaca' => false,
        ]);

        $this->actingAs($siswa)
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee('Status Sertifikat');

        $this->actingAs($siswa)
            ->patch(route('notifikasi.read', $notifikasi))
            ->assertRedirect();

        $this->assertDatabaseHas('notifikasi', [
            'id' => $notifikasi->id,
            'dibaca' => true,
        ]);

        $this->actingAs($sekretaris)
            ->get(route('notifikasi.index'))
            ->assertForbidden();
    }

    private function makeUsersAndEkskul(array $ekskulOverrides = []): array
    {
        $pembina = User::create([
            'name' => 'Pembina',
            'email' => 'pembina@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
            'must_change_password' => false,
        ]);
        $siswa = User::create([
            'name' => 'Siswa',
            'nis' => '2026001',
            'email' => 'siswa@example.test',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
        $ekskul = Ekstrakurikuler::create(array_merge([
            'nama' => 'Pramuka',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Jumat',
            'lokasi' => 'Lapangan',
            'kuota' => 20,
        ], $ekskulOverrides));

        return [$pembina, $siswa, $ekskul];
    }
}
