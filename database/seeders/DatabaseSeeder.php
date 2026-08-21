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
        // Seed Ekstrakurikuler

        Ekstrakurikuler::updateOrCreate(['nama' => 'Pramuka'], [
            'deskripsi' => 'Kegiatan kepramukaan dan pembinaan karakter.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Rabu, 15:00',
            'lokasi' => 'Lapangan Utama',
            'kuota' => 40,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Futsal'], [
            'deskripsi' => 'Latihan teknik dan kerja sama tim futsal.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Jumat, 15:30',
            'lokasi' => 'Tribun Kanan',
            'kuota' => 25,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Volly'], [
            'deskripsi' => 'Kegiatan olahraga bola voli untuk meningkatkan kemampuan teknik dan kerja sama tim.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Selasa, 15:30',
            'lokasi' => 'Lapangan Utama',
            'kuota' => 30,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'PIK-R'], [
            'deskripsi' => 'Kegiatan Pusat Informasi dan Konseling Remaja untuk meningkatkan pengetahuan dan keterampilan remaja.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Kamis, 15:00',
            'lokasi' => 'Ruang Konseling',
            'kuota' => 25,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Modern Dance'], [
            'deskripsi' => 'Kegiatan seni tari modern untuk mengembangkan kreativitas, ekspresi, dan kemampuan gerak siswa.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Kamis, 15:30',
            'lokasi' => 'Tribun Kanan',
            'kuota' => 30,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Tari Tradisional'], [
            'deskripsi' => 'Kegiatan seni tari tradisional untuk melestarikan budaya dan meningkatkan kreativitas siswa.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Selasa, 15:00',
            'lokasi' => 'Tribun Kiri',
            'kuota' => 30,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Silat'], [
            'deskripsi' => 'Kegiatan bela diri pencak silat untuk melatih kedisiplinan, ketangkasan, dan mental siswa.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Selasa, 15:30',
            'lokasi' => 'Tribun Kanan',
            'kuota' => 25,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Teater'], [
            'deskripsi' => 'Kegiatan seni peran dan teater untuk mengembangkan kreativitas, kepercayaan diri, dan kemampuan berkomunikasi.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Kamis, 15:00',
            'lokasi' => 'Auditorium',
            'kuota' => 25,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Ratoeh Jaroe'], [
            'deskripsi' => 'Kegiatan seni tari Ratoeh Jaroe untuk melestarikan budaya Aceh serta meningkatkan kekompakan dan kreativitas.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Selasa, 15:30',
            'lokasi' => 'Auditorium',
            'kuota' => 35,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Rohis'], [
            'deskripsi' => 'Kegiatan kerohanian Islam untuk meningkatkan pemahaman agama, akhlak, dan kegiatan keislaman siswa.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Senin, 13:00',
            'lokasi' => 'Masjid Al Huda',
            'kuota' => 40,
        ]);

        Ekstrakurikuler::updateOrCreate(['nama' => 'Rokris'], [
            'deskripsi' => 'Kegiatan kerohanian Kristen untuk membangun iman, karakter, dan kebersamaan siswa.',
            'pembina_id' => $pembina->id,
            'jadwal' => 'Senin, 13:00',
            'lokasi' => 'Ruang Kerohanian',
            'kuota' => 30,
        ]);
    }
}
