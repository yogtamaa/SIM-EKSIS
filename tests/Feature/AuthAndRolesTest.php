<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRolesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test role-based redirection from dashboard.
     */
    public function test_user_redirected_to_correct_dashboard_based_on_role(): void
    {
        // 1. Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@eksis.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'must_change_password' => false,
        ]);
        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertRedirect('/admin/dashboard');

        // 2. Pembina
        $pembina = User::create([
            'name' => 'Pembina User',
            'email' => 'pembina@eksis.local',
            'password' => Hash::make('password'),
            'role' => 'pembina',
            'must_change_password' => false,
        ]);
        $response = $this->actingAs($pembina)->get('/dashboard');
        $response->assertRedirect('/pembina/dashboard');

        // 3. Sekretaris
        $sekretaris = User::create([
            'name' => 'Sekretaris User',
            'email' => 'sekretaris@eksis.local',
            'password' => Hash::make('password'),
            'role' => 'sekretaris',
            'must_change_password' => false,
        ]);
        $response = $this->actingAs($sekretaris)->get('/dashboard');
        $response->assertRedirect('/sekretaris/dashboard');

        // 4. Siswa with no forced change
        $siswa = User::create([
            'name' => 'Siswa User',
            'email' => 'siswa@eksis.local',
            'nis' => '12345',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);
        $response = $this->actingAs($siswa)->get('/dashboard');
        $response->assertRedirect('/siswa/dashboard');
    }

    /**
     * Test student is forced to change password.
     */
    public function test_student_must_change_password_on_first_login(): void
    {
        $siswa = User::create([
            'name' => 'New Student',
            'nis' => '2026001',
            'password' => Hash::make('2026001'),
            'role' => 'siswa',
            'must_change_password' => true,
        ]);

        // Attempting to access dashboard should redirect to change-password
        $response = $this->actingAs($siswa)->get('/dashboard');
        $response->assertRedirect('/change-password');

        // Attempting to access student dashboard directly should also redirect to change-password
        $response = $this->actingAs($siswa)->get('/siswa/dashboard');
        $response->assertRedirect('/change-password');

        // Submit password change form
        $response = $this->actingAs($siswa)->put('/change-password', [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect('/dashboard');
        
        // Assert password changed and must_change_password is false
        $siswa->refresh();
        $this->assertTrue(Hash::check('newpassword123', $siswa->password));
        $this->assertFalse($siswa->must_change_password);

        // Now dashboard access should redirect to student dashboard
        $response = $this->actingAs($siswa)->get('/dashboard');
        $response->assertRedirect('/siswa/dashboard');
    }

    /**
     * Test role authorization restriction.
     */
    public function test_role_access_boundaries(): void
    {
        $siswa = User::create([
            'name' => 'Siswa User',
            'nis' => '12345',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);

        // Student tries to access admin dashboard -> forbidden
        $response = $this->actingAs($siswa)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    /**
     * Test Excel Import.
     */
    public function test_admin_can_import_siswa_from_excel(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@eksis.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'must_change_password' => false,
        ]);

        // Path to generated test file
        $filePath = 'c:/Yoga/VS biru/laravel/SIM-Eksis/siswa_import_sample.xlsx';
        
        if (file_exists($filePath)) {
            $file = new UploadedFile($filePath, 'siswa_import_sample.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

            $response = $this->actingAs($admin)->post('/admin/siswa/import', [
                'file' => $file,
            ]);

            $response->assertRedirect();
            $response->assertSessionHas('success');

            // Assert users were inserted
            $this->assertDatabaseHas('users', [
                'nis' => '2026001',
                'name' => 'Ahmad Fauzi',
                'role' => 'siswa',
                'must_change_password' => 1,
            ]);
            $this->assertDatabaseHas('users', [
                'nis' => '2026002',
                'name' => 'Dewi Lestari',
                'role' => 'siswa',
                'must_change_password' => 1,
            ]);
        }
    }
}
