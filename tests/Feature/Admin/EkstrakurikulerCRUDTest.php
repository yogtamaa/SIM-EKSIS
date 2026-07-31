<?php

namespace Tests\Feature\Admin;

use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EkstrakurikulerCRUDTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $pembina;
    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        // Create users for testing
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@eksis.local',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->pembina = User::create([
            'name' => 'Pembina User',
            'email' => 'pembina@eksis.local',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);

        $this->siswa = User::create([
            'name' => 'Siswa User',
            'email' => 'siswa@eksis.local',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);
    }

    /**
     * Test admin can access extracurricular listing.
     */
    public function test_admin_can_access_listing(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.ekstrakurikuler.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Ekstrakurikuler');
        $response->assertSee('Tambah Ekskul');
        $response->assertSee(route('admin.ekstrakurikuler.create'), false);
    }

    public function test_admin_can_access_create_form_with_fr_06_fields(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.ekstrakurikuler.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah Ekstrakurikuler');
        $response->assertSee('name="nama"', false);
        $response->assertSee('name="deskripsi"', false);
        $response->assertSee('name="pembina_id"', false);
        $response->assertSee($this->pembina->name);
        $response->assertSee('name="jadwal"', false);
        $response->assertSee('name="lokasi"', false);
        $response->assertSee('name="kuota"', false);
    }

    /**
     * Test non-admin cannot access extracurricular listing.
     */
    public function test_non_admin_cannot_access_listing(): void
    {
        $response = $this->actingAs($this->siswa)->get(route('admin.ekstrakurikuler.index'));
        $response->assertStatus(403);
    }

    /**
     * Test admin can create extracurricular.
     */
    public function test_admin_can_create_ekstrakurikuler(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.ekstrakurikuler.store'), [
            'nama' => 'Pramuka',
            'deskripsi' => 'Kegiatan Kepramukaan',
            'pembina_id' => $this->pembina->id,
            'jadwal' => 'Jumat, 14:00',
            'lokasi' => 'Lapangan Utama',
            'kuota' => 40,
        ]);

        $response->assertRedirect(route('admin.ekstrakurikuler.index'));
        $this->assertDatabaseHas('ekstrakurikuler', [
            'nama' => 'Pramuka',
            'pembina_id' => $this->pembina->id,
            'kuota' => 40,
        ]);
    }

    /**
     * Test validation rules for creating extracurricular.
     */
    public function test_validation_rules_on_create(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.ekstrakurikuler.store'), [
            'nama' => '', // required
            'pembina_id' => $this->siswa->id, // must be a pembina user
            'jadwal' => 'Jumat, 14:00',
            'lokasi' => 'Lapangan Utama',
            'kuota' => -5, // must be >= 1
        ]);

        $response->assertSessionHasErrors(['nama', 'pembina_id', 'kuota']);
    }

    /**
     * Test admin can edit extracurricular.
     */
    public function test_admin_can_update_ekstrakurikuler(): void
    {
        $ekskul = Ekstrakurikuler::create([
            'nama' => 'Pramuka Lama',
            'deskripsi' => 'Deskripsi',
            'jadwal' => 'Jumat, 14:00',
            'lokasi' => 'Lapangan',
            'kuota' => 30,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.ekstrakurikuler.update', $ekskul), [
            'nama' => 'Pramuka Baru',
            'deskripsi' => 'Deskripsi Baru',
            'pembina_id' => $this->pembina->id,
            'jadwal' => 'Sabtu, 08:00',
            'lokasi' => 'Aula',
            'kuota' => 50,
        ]);

        $response->assertRedirect(route('admin.ekstrakurikuler.index'));
        $this->assertDatabaseHas('ekstrakurikuler', [
            'id' => $ekskul->id,
            'nama' => 'Pramuka Baru',
            'kuota' => 50,
        ]);
    }

    /**
     * Test admin can delete extracurricular.
     */
    public function test_admin_can_delete_ekstrakurikuler(): void
    {
        $ekskul = Ekstrakurikuler::create([
            'nama' => 'Pramuka Delete',
            'deskripsi' => 'Deskripsi',
            'jadwal' => 'Jumat, 14:00',
            'lokasi' => 'Lapangan',
            'kuota' => 30,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.ekstrakurikuler.destroy', $ekskul));

        $response->assertRedirect(route('admin.ekstrakurikuler.index'));
        $this->assertDatabaseMissing('ekstrakurikuler', [
            'id' => $ekskul->id,
        ]);
    }
}
