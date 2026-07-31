# AGENTS.md — SIM-EKSIS

Instruksi standing untuk semua agent yang bekerja di project ini.
Baca dulu sebelum mengerjakan task apa pun. Referensi lengkap ada di `docs/SRS_SIM-EKSIS.docx`.

## Tentang project

SIM-EKSIS (Sistem Informasi Manajemen Ekstrakurikuler & Prestasi Siswa) — aplikasi web
digitalisasi absensi ekskul (menggantikan absen kertas), pendaftaran ekskul, monitoring
kehadiran, dan validasi prestasi siswa via sertifikat.

## Tech stack (JANGAN ganti tanpa persetujuan eksplisit)

- Backend: Laravel (PHP), arsitektur MVC + Eloquent ORM
- Database: MySQL
- Frontend: Blade + Tailwind CSS
- Auth: Laravel Breeze/Sanctum, role-based access control
- QR Code: simple-qrcode (generate) + html5-qrcode (scan via browser)
- Export laporan: barryvdh/laravel-dompdf (PDF), maatwebsite/excel (Excel)
- File storage: Laravel Storage (untuk sertifikat PDF/JPG/PNG)

Jangan ganti Laravel/MySQL ke stack lain, jangan nambah framework frontend (React/Vue) kecuali diminta eksplisit.

## Role & aktor (4 role, jangan nambah role baru tanpa diminta)

- **Admin/Kesiswaan**: impor siswa dari Excel, kelola master data ekskul, validasi sertifikat
- **Pembina**: validasi pendaftaran anggota, buat data kegiatan, atur batas ketidakhadiran, dashboard, input nilai akhir, ekspor laporan
- **Sekretaris Ekskul**: scan QR Code absensi — HANYA ini, jangan kasih akses menu lain ke role ini
- **Siswa**: daftar ekskul (maks 2), lihat QR pribadi, upload sertifikat, lihat e-portofolio

## Skema database (pakai struktur ini sebagai baseline, bukan bikin ulang dari nol)

- `user` (id, name, nis, email, password, role, must_change_password)
- `ekstrakurikuler` (id, nama, deskripsi, pembina_id→user, jadwal, lokasi, kuota)
- `pendaftaran` (id, siswa_id→user, ekskul_id→ekstrakurikuler, status, tanggal_daftar)
- `anggota_ekskul` (id, siswa_id→user, ekskul_id→ekstrakurikuler, qr_code, status_aktif)
- `kegiatan` (id, ekskul_id→ekstrakurikuler, nama_kegiatan, tanggal, jam)
- `absensi` (id, kegiatan_id→kegiatan, anggota_id→anggota_ekskul, status_hadir, waktu_scan, dicatat_oleh→user)
- `sertifikat` (id, siswa_id→user, kategori, tingkat_lomba, tahun, file_path, status, alasan_penolakan, validator_id→user)
- `nilai_akhir` (id, anggota_id→anggota_ekskul, nilai_kehadiran, nilai_prestasi, nilai_akhir, periode)
- `notifikasi` (id, user_id→user, judul, pesan, dibaca, created_at)

## Daftar fitur yang BOLEH dikerjakan (scope resmi v1.0)

1. Login & manajemen hak akses (4 role, NIS sebagai username awal, wajib ganti password saat login pertama)
2. Manajemen ekstrakurikuler (CRUD oleh Admin)
3. Pendaftaran ekskul (maks 2, status pending → validasi Pembina)
4. Absensi QR Code (QR permanen per siswa, Pembina bikin kegiatan dulu, Sekretaris scan)
5. Monitoring kehadiran & tanda "Kurang Aktif" (default 3x absen berturut-turut, bisa diubah Pembina)
6. Dashboard Pembina (jumlah anggota, % kehadiran, daftar kurang aktif, grafik)
7. Upload sertifikat prestasi (PDF/JPG/PNG + kategori + tingkat + tahun)
8. Validasi sertifikat oleh Kesiswaan (approve/reject + alasan)
9. E-Portofolio siswa (otomatis dari sertifikat approved)
10. Rekap nilai otomatis (kehadiran + prestasi) + ekspor PDF/Excel
11. Notifikasi in-app (bukan email/WA)

## EKSPLISIT DI LUAR SCOPE — JANGAN DIKERJAKAN kecuali diminta langsung

- WA Gateway / notifikasi WhatsApp
- Integrasi E-Rapor
- Registrasi mandiri siswa (data siswa HANYA via impor Excel oleh Admin)
- Aplikasi mobile native
- QR Code dinamis/per-sesi (QR harus permanen per siswa, bukan dibuat ulang tiap pertemuan)

## Aturan kerja untuk agent

1. **Jangan menambah fitur, tabel, atau endpoint di luar daftar di atas** meskipun menurutmu itu "praktik umum" atau "akan berguna". Kalau ada ide penambahan, tanyakan dulu, jangan langsung implementasi.
2. Kalau sebuah task ambigu atau bisa diinterpretasikan melebar dari daftar fitur, **berhenti dan konfirmasi** ke user sebelum lanjut, jangan menebak dengan menambah scope.
3. Ikuti skema database di atas sebagai baseline. Kalau butuh ubah struktur (nambah kolom/tabel), jelaskan alasannya dan minta konfirmasi dulu.
4. Semua kode ikut konvensi Laravel standar (Eloquent, Form Request untuk validasi, Policy untuk otorisasi per role).
5. Setiap fitur yang diimplementasi harus dicek ulang terhadap nomor requirement (FR-01 s/d FR-29) di SRS — sebutkan FR mana yang sedang dikerjakan di awal setiap task besar.
6. Jangan install package baru di luar yang disebut di Tech Stack tanpa konfirmasi.