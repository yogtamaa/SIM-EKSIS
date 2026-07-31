<?php

namespace Tests\Feature;

use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortofolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_portfolio_shows_only_approved_certificates(): void
    {
        Storage::fake('public');
        $siswa = $this->makeSiswa();

        $this->makeSertifikat($siswa, 'Olimpiade Matematika', Sertifikat::STATUS_DISETUJUI);
        $this->makeSertifikat($siswa, 'Lomba Pending', Sertifikat::STATUS_PENDING);
        $this->makeSertifikat($siswa, 'Lomba Ditolak', Sertifikat::STATUS_DITOLAK);

        $this->actingAs($siswa)
            ->get(route('siswa.portofolio.index'))
            ->assertOk()
            ->assertSee('E-Portofolio Siswa')
            ->assertSee('Olimpiade Matematika')
            ->assertDontSee('Lomba Pending')
            ->assertDontSee('Lomba Ditolak');
    }

    public function test_admin_can_view_validated_student_portfolio_for_school_use(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $siswaWithPortfolio = $this->makeSiswa('2026001', 'siswa1@example.test', 'Siswa Berprestasi');
        $siswaWithoutApproved = $this->makeSiswa('2026002', 'siswa2@example.test', 'Siswa Pending');

        $this->makeSertifikat($siswaWithPortfolio, 'Juara Debat', Sertifikat::STATUS_DISETUJUI);
        $this->makeSertifikat($siswaWithoutApproved, 'Belum Valid', Sertifikat::STATUS_PENDING);

        $this->actingAs($admin)
            ->get(route('admin.portofolio.index'))
            ->assertOk()
            ->assertSee('Portofolio Prestasi Siswa')
            ->assertSee('Siswa Berprestasi')
            ->assertDontSee('Siswa Pending');

        $this->actingAs($admin)
            ->get(route('admin.portofolio.show', $siswaWithPortfolio))
            ->assertOk()
            ->assertSee('Siswa Berprestasi')
            ->assertSee('Juara Debat')
            ->assertSee('Prestasi tervalidasi');
    }

    public function test_non_student_cannot_be_opened_as_portfolio_subject(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get(route('admin.portofolio.show', $admin))
            ->assertNotFound();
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

    private function makeSiswa(string $nis = '2026001', string $email = 'siswa@example.test', string $name = 'Siswa'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'nis' => $nis,
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
    }

    private function makeSertifikat(User $siswa, string $kategori, string $status): Sertifikat
    {
        return Sertifikat::create([
            'siswa_id' => $siswa->id,
            'kategori' => $kategori,
            'tingkat_lomba' => 'Kota',
            'tahun' => 2026,
            'file_path' => 'sertifikat/dummy.pdf',
            'status' => $status,
        ]);
    }
}
