# Referensi Requirement — SIM-EKSIS

Sumber kebenaran nomor FR/NFR untuk semua agent. File ini format plain text/markdown
supaya bisa dibaca akurat (jangan andalkan parsing dari SRS_SIM-EKSIS.docx untuk
pemetaan nomor — docx berisiko salah baca).

## Kebutuhan Fungsional

### 3.1 Login & Manajemen Hak Akses
- FR-01: 4 peran pengguna (Admin/Kesiswaan, Pembina, Sekretaris Ekskul, Siswa) dengan menu sesuai hak akses
- FR-02: Admin impor data siswa dari Excel
- FR-03: Username & password awal siswa = NIS
- FR-04: Siswa wajib ganti password saat login pertama

### 3.2 Manajemen Ekstrakurikuler
- FR-05: Admin CRUD data ekstrakurikuler
- FR-06: Admin menentukan pembina, jadwal, lokasi, kuota, deskripsi per ekskul

### 3.3 Pendaftaran Ekstrakurikuler
- FR-07: Siswa melihat katalog ekskul
- FR-08: Siswa memilih maksimal 2 ekskul
- FR-09: Status pendaftaran awal Pending sampai divalidasi Pembina
- FR-10: Pembina menerima/menolak pendaftaran
- FR-11: Jika diterima, siswa otomatis jadi anggota + QR Code aktif

### 3.4 Absensi Berbasis QR Code
- FR-12: QR Code permanen per akun siswa
- FR-13: Pembina membuat data kegiatan sebelum sesi absensi
- FR-14: Sekretaris scan QR anggota yang hadir
- FR-15: Sistem simpan tanggal/jam/kegiatan/status hadir otomatis saat scan

### 3.5 Monitoring Kehadiran & Peringatan
- FR-16: Sistem menghitung akumulasi kehadiran per anggota per ekskul
- FR-17: Sistem tandai "Kurang Aktif" jika absen berturut-turut > batas (default 3x, bisa diubah Pembina)

### 3.6 Dashboard Pembina
- FR-18: Dashboard: jumlah anggota, kehadiran per kegiatan, % kehadiran, daftar kurang aktif, grafik

### 3.7 Sertifikat Prestasi & Validasi
- FR-19: Siswa upload sertifikat (PDF/JPG/PNG) + kategori + tingkat + tahun
- FR-20: Status awal sertifikat Pending
- FR-21: Kesiswaan approve/reject sertifikat
- FR-22: Sertifikat disetujui otomatis masuk E-Portofolio
- FR-23: Sertifikat ditolak disertai alasan, siswa bisa upload ulang

### 3.8 E-Portofolio Siswa
- FR-24: Halaman portofolio berisi prestasi tervalidasi
- FR-25: Data portofolio dipakai untuk keperluan sekolah/SNBP

### 3.9 Rekap Otomatis & Ekspor Laporan
- FR-26: Pembina input nilai akhir per anggota
- FR-27: Sistem gabungkan nilai + kehadiran + prestasi jadi laporan otomatis
- FR-28: Laporan diekspor ke PDF/Excel

### 3.10 Notifikasi Sistem
- FR-29: Notifikasi in-app untuk status pendaftaran, status sertifikat, peringatan kurang aktif, pengingat kegiatan

## Kebutuhan Non-Fungsional
- NFR-01 Usability: scanner QR mobile-friendly untuk sekretaris
- NFR-02 Performance: absensi tersimpan < 2 detik
- NFR-03 Security: password hash, role-based access control
- NFR-04 Reliability: data absensi/sertifikat tidak boleh hilang
- NFR-05 Maintainability: struktur MVC, mudah ditambah modul (WA Gateway, E-Rapor nanti)
- NFR-06 Compatibility: bisa diakses browser desktop & mobile

## Urutan pengerjaan yang disarankan (dependency order)
1. FR-01–04 (Login & Hak Akses) — ✅ selesai
2. FR-05–06 (Manajemen Ekstrakurikuler) — fondasi tabel `ekstrakurikuler`
3. FR-07–11 (Pendaftaran Ekstrakurikuler) — butuh tabel ekskul dari langkah 2
4. FR-12–15 (Absensi QR Code) — butuh anggota_ekskuls dari langkah 3
5. FR-16–18 (Monitoring & Dashboard Pembina) — butuh data absensi dari langkah 4
6. FR-19–25 (Sertifikat & E-Portofolio) — independen, bisa paralel kapan saja
7. FR-26–28 (Rekap & Ekspor) — butuh nilai dari semua langkah sebelumnya
8. FR-29 (Notifikasi) — sebaiknya terakhir, terintegrasi ke semua event di atas