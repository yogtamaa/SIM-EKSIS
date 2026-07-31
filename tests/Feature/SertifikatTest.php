<?php

namespace Tests\Feature;

use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SertifikatTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_can_upload_certificate_with_pending_status(): void
    {
        Storage::fake('public');
        $siswa = $this->makeSiswa();

        $this->actingAs($siswa)
            ->post(route('siswa.sertifikat.store'), [
                'kategori' => 'Akademik',
                'tingkat_lomba' => 'Kota',
                'tahun' => 2026,
                'file' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $sertifikat = Sertifikat::first();

        $this->assertNotNull($sertifikat);
        $this->assertSame($siswa->id, $sertifikat->siswa_id);
        $this->assertSame(Sertifikat::STATUS_PENDING, $sertifikat->status);
        Storage::disk('public')->assertExists($sertifikat->file_path);
    }

    public function test_certificate_upload_only_accepts_pdf_jpg_and_png(): void
    {
        Storage::fake('public');
        $siswa = $this->makeSiswa();

        $this->actingAs($siswa)
            ->post(route('siswa.sertifikat.store'), [
                'kategori' => 'Akademik',
                'tingkat_lomba' => 'Kota',
                'tahun' => 2026,
                'file' => UploadedFile::fake()->create('sertifikat.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_admin_can_approve_certificate_and_it_appears_in_student_eportfolio(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $siswa = $this->makeSiswa();
        $sertifikat = $this->makeSertifikat($siswa);

        $this->actingAs($admin)
            ->patch(route('admin.sertifikat.approve', $sertifikat))
            ->assertRedirect();

        $this->assertDatabaseHas('sertifikat', [
            'id' => $sertifikat->id,
            'status' => Sertifikat::STATUS_DISETUJUI,
            'validator_id' => $admin->id,
            'alasan_penolakan' => null,
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.sertifikat.index'))
            ->assertOk()
            ->assertSee('E-Portofolio')
            ->assertSee('Akademik')
            ->assertSee('Disetujui');
    }

    public function test_admin_can_reject_certificate_with_reason_and_student_can_upload_again(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $siswa = $this->makeSiswa();
        $sertifikat = $this->makeSertifikat($siswa);

        $this->actingAs($admin)
            ->patch(route('admin.sertifikat.reject', $sertifikat), [
                'alasan_penolakan' => 'File tidak terbaca.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('sertifikat', [
            'id' => $sertifikat->id,
            'status' => Sertifikat::STATUS_DITOLAK,
            'alasan_penolakan' => 'File tidak terbaca.',
            'validator_id' => $admin->id,
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.sertifikat.index'))
            ->assertOk()
            ->assertSee('File tidak terbaca.')
            ->assertSee('Upload Sertifikat');

        $this->actingAs($siswa)
            ->post(route('siswa.sertifikat.store'), [
                'kategori' => 'Akademik',
                'tingkat_lomba' => 'Kota',
                'tahun' => 2026,
                'file' => UploadedFile::fake()->create('sertifikat-baru.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->assertSame(2, Sertifikat::where('siswa_id', $siswa->id)->count());
        $this->assertSame(1, Sertifikat::where('siswa_id', $siswa->id)->where('status', Sertifikat::STATUS_PENDING)->count());
    }

    public function test_reject_requires_reason(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $sertifikat = $this->makeSertifikat($this->makeSiswa());

        $this->actingAs($admin)
            ->patch(route('admin.sertifikat.reject', $sertifikat), [
                'alasan_penolakan' => '',
            ])
            ->assertSessionHasErrors('alasan_penolakan');
    }

    public function test_student_cannot_download_other_student_certificate(): void
    {
        Storage::fake('public');
        $owner = $this->makeSiswa('2026001', 'owner@example.test');
        $other = $this->makeSiswa('2026002', 'other@example.test');
        $sertifikat = $this->makeSertifikat($owner);

        $this->actingAs($other)
            ->get(route('siswa.sertifikat.download', $sertifikat))
            ->assertForbidden();
    }

    public function test_siswa_can_view_own_certificate_inline(): void
    {
        Storage::fake('public');
        $siswa = $this->makeSiswa();
        $sertifikat = $this->makeSertifikat($siswa);

        $this->actingAs($siswa)
            ->get(route('siswa.sertifikat.view', $sertifikat))
            ->assertOk();
    }

    public function test_siswa_cannot_view_other_siswa_certificate_inline(): void
    {
        Storage::fake('public');
        $owner = $this->makeSiswa('2026001', 'owner@example.test');
        $other = $this->makeSiswa('2026002', 'other@example.test');
        $sertifikat = $this->makeSertifikat($owner);

        $this->actingAs($other)
            ->get(route('siswa.sertifikat.view', $sertifikat))
            ->assertForbidden();
    }

    public function test_admin_can_view_any_certificate_inline(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $siswa = $this->makeSiswa();
        $sertifikat = $this->makeSertifikat($siswa);

        $this->actingAs($admin)
            ->get(route('admin.sertifikat.view', $sertifikat))
            ->assertOk();
    }

    public function test_admin_certificate_preview_modal_is_large_for_pdf_and_keeps_image_preview(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $siswa = $this->makeSiswa();

        $this->makeSertifikat($siswa);
        $imagePath = UploadedFile::fake()
            ->create('sertifikat.png', 100, 'image/png')
            ->store('sertifikat', 'public');

        Sertifikat::create([
            'siswa_id' => $siswa->id,
            'kategori' => 'Non-akademik',
            'tingkat_lomba' => 'Provinsi',
            'tahun' => 2026,
            'file_path' => $imagePath,
            'status' => Sertifikat::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.sertifikat.index'))
            ->assertOk()
            ->assertSee('Preview Berkas Sertifikat')
            ->assertSee('style="width: 90vw; height: 85vh; max-width: none;"', false)
            ->assertSee('style="flex: 1 1 auto; min-height: 0; overflow: hidden;"', false)
            ->assertSee('style="width: 100%; height: 100%;"', false)
            ->assertSee('object-contain')
            ->assertSee('Tutup');
    }

    private function makeAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    private function makeSiswa(string $nis = '2026001', string $email = 'siswa@example.test'): User
    {
        return User::create([
            'name' => 'Siswa',
            'email' => $email,
            'nis' => $nis,
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
    }

    private function makeSertifikat(User $siswa): Sertifikat
    {
        $path = UploadedFile::fake()
            ->create('sertifikat.pdf', 100, 'application/pdf')
            ->store('sertifikat', 'public');

        return Sertifikat::create([
            'siswa_id' => $siswa->id,
            'kategori' => 'Akademik',
            'tingkat_lomba' => 'Kota',
            'tahun' => 2026,
            'file_path' => $path,
            'status' => Sertifikat::STATUS_PENDING,
        ]);
    }
}
