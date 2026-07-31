<?php

namespace Tests\Feature;

use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendaftaranEkskulTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_can_view_catalog_and_create_pending_registration(): void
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
            'deskripsi' => 'Ekskul pramuka',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Jumat, 14:00',
            'lokasi' => 'Lapangan',
            'kuota' => 30,
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.pendaftaran.index'))
            ->assertOk()
            ->assertSee('Pramuka');

        $this->actingAs($siswa)
            ->post(route('siswa.pendaftaran.store', $ekskul))
            ->assertRedirect();

        $this->assertDatabaseHas('pendaftaran', [
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'status' => Pendaftaran::STATUS_PENDING,
        ]);
    }

    public function test_siswa_can_only_have_two_active_or_pending_choices(): void
    {
        $siswa = User::create([
            'name' => 'Siswa',
            'nis' => '2026001',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
        $ekskuls = collect(['Pramuka', 'Futsal', 'PMR'])->map(fn (string $nama) => Ekstrakurikuler::create([
            'nama' => $nama,
            'jadwal' => 'Jumat',
            'lokasi' => 'Sekolah',
            'kuota' => 20,
        ]));

        foreach ($ekskuls->take(2) as $ekskul) {
            Pendaftaran::create([
                'siswa_id' => $siswa->id,
                'ekskul_id' => $ekskul->id,
                'status' => Pendaftaran::STATUS_PENDING,
                'tanggal_daftar' => now()->toDateString(),
            ]);
        }

        $this->actingAs($siswa)
            ->post(route('siswa.pendaftaran.store', $ekskuls->last()))
            ->assertSessionHasErrors('ekskul');
    }

    public function test_pembina_accepts_registration_and_member_with_qr_is_created(): void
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
        $pendaftaran = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'status' => Pendaftaran::STATUS_PENDING,
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($pembina)
            ->patch(route('pembina.pendaftaran.accept', $pendaftaran))
            ->assertRedirect();

        $this->assertDatabaseHas('pendaftaran', [
            'id' => $pendaftaran->id,
            'status' => Pendaftaran::STATUS_DITERIMA,
        ]);
        $this->assertDatabaseHas('anggota_ekskul', [
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'status_aktif' => true,
        ]);
        $this->assertNotNull(AnggotaEkskul::first()->qr_code);
    }

    public function test_siswa_active_qr_is_rendered_as_svg_image_not_plain_text(): void
    {
        $siswa = User::create([
            'name' => 'Siswa',
            'nis' => '2026001',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
        $ekskul = Ekstrakurikuler::create([
            'nama' => 'Pramuka',
            'jadwal' => 'Jumat',
            'lokasi' => 'Lapangan',
            'kuota' => 20,
        ]);
        $qrCode = 'SIM-EKSIS-QR-SISWA-2026001';

        AnggotaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => $qrCode,
            'status_aktif' => true,
        ]);

        $response = $this->actingAs($siswa)->get(route('siswa.pendaftaran.index'));

        $response->assertOk();
        $response->assertSee('<svg', false);
        $response->assertSee('QR Code Aktif');
        $response->assertDontSee('<div class="mt-2 text-xs break-all font-mono text-gray-700 bg-gray-50 p-3 rounded border">', false);
    }

    public function test_pembina_cannot_validate_other_pembina_registration(): void
    {
        $owner = User::create([
            'name' => 'Pembina Pemilik',
            'email' => 'owner@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);
        $other = User::create([
            'name' => 'Pembina Lain',
            'email' => 'other@example.test',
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
            'pembina_id' => $owner->id,
            'jadwal' => 'Jumat',
            'lokasi' => 'Lapangan',
            'kuota' => 20,
        ]);
        $pendaftaran = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'status' => Pendaftaran::STATUS_PENDING,
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($other)
            ->patch(route('pembina.pendaftaran.accept', $pendaftaran))
            ->assertForbidden();
    }
}
