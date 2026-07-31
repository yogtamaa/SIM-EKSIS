<?php

namespace Database\Seeders;

use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin / Kesiswaan
        $admin = User::updateOrCreate(['email' => 'admin@eksis.local'], [
            'name' => 'Admin Kesiswaan',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'must_change_password' => false,
        ]);

        // Seed Pembina
        $pembina = User::updateOrCreate(['email' => 'pembina@eksis.local'], [
            'name' => 'Pembina Ekskul',
            'password' => bcrypt('password'),
            'role' => 'pembina',
            'must_change_password' => false,
        ]);

        // Seed Sekretaris
        User::updateOrCreate(['email' => 'sekretaris@eksis.local'], [
            'name' => 'Sekretaris Ekskul',
            'password' => bcrypt('password'),
            'role' => 'sekretaris',
            'must_change_password' => false,
        ]);

        // Seed Siswa (Must Change Password)
        User::updateOrCreate(['nis' => '12345'], [
            'name' => 'Siswa Contoh',
            'email' => 'siswa@eksis.local',
            'password' => bcrypt('12345'), // password awal siswa = NIS
            'role' => 'siswa',
            'must_change_password' => true,
        ]);

        // Seed Siswa (Already Changed Password)
        User::updateOrCreate(['nis' => '54321'], [
            'name' => 'Siswa Aktif',
            'email' => 'siswa_aktif@eksis.local',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'must_change_password' => false,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Pramuka'], [
            'deskripsi' => 'Kegiatan kepramukaan dan pembinaan karakter.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Jumat, 14:00',
            'lokasi' => 'Lapangan Utama',
            'kuota' => 40,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Futsal'], [
            'deskripsi' => 'Latihan teknik dan kerja sama tim futsal.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Rabu, 15:30',
            'lokasi' => 'GOR Sekolah',
            'kuota' => 25,
        ]);
    }
}
