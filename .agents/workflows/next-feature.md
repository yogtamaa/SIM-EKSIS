---
description: 
---

# Workflow: next-feature

Dipakai setiap kali mau lanjut mengerjakan fitur baru dari SRS SIM-EKSIS.
Command: `/next-feature FR-XX FR-YY ...`

Tujuan workflow ini: memaksa agent verifikasi ke sumber kebenaran (AGENTS.md + SRS)
SEBELUM menulis kode, bukan menebak dari memori/pola umum framework lain.

## Langkah wajib (jangan skip / jangan urutkan ulang)

### 1. Verifikasi konteks dulu, jangan langsung koding
- Baca ulang `AGENTS.md` di root project.
- Baca bagian requirement terkait di `docs/SRS_SIM-EKSIS.docx` untuk nomor FR yang diberikan.
- Cek kode yang sudah ada di project (bukan asumsi dari nol) — jalankan `list_dir` / baca migration & model yang sudah dibuat sebelumnya.
- **STOP** kalau nomor FR yang diminta belum jelas cakupannya di SRS. Tanyakan ke user, jangan menebak scope.

### 2. Tulis ulang scope sebelum eksekusi (self-check anti-halusinasi)
Sebelum menulis kode apa pun, tampilkan ke user ringkasan singkat:
- Nomor FR yang dikerjakan + satu kalimat deskripsi tiap FR (dikutip ulang dari SRS, bukan dikarang)
- Tabel database yang akan dipakai/disentuh — HARUS persis nama & kolom yang ada di AGENTS.md
- Daftar file yang akan dibuat/diubah
- Kalau ada kebutuhan yang tidak eksplisit disebut di SRS untuk FR ini (misal: perlu tabel baru, perlu kolom tambahan, perlu package baru), **tandai sebagai ASUMSI dan minta konfirmasi user** sebelum lanjut — jangan langsung implementasi asumsi tersebut.

### 3. Batasan scope selama eksekusi
- Jangan implementasi FR lain di luar yang diminta di command ini, walaupun terasa "related" atau "sekalian aja".
- Jangan membuat tabel, kolom, endpoint, atau role baru yang tidak ada di AGENTS.md tanpa konfirmasi eksplisit.
- Jangan mengganti/refactor kode fitur FR sebelumnya kecuali benar-benar dibutuhkan untuk integrasi — kalau iya, jelaskan alasannya dulu sebelum eksekusi, jangan diam-diam diubah.
- Jangan install package/dependency baru di luar daftar Tech Stack di AGENTS.md tanpa konfirmasi.
- Kalau kode yang sudah ada ternyata bertentangan dengan AGENTS.md (misal skema tabel beda), **stop dan laporkan konfliknya** ke user — jangan pilih sendiri mana yang benar.

### 4. Setelah kode selesai — verifikasi balik ke requirement (grounding check)
Sebelum melapor "selesai", cocokkan ulang satu per satu:
- [ ] Setiap FR yang diminta di command ini sudah diimplementasi — sebutkan barisnya
- [ ] Tidak ada fitur di luar FR yang diminta yang ikut ditambahkan
- [ ] Skema tabel yang dipakai cocok dengan AGENTS.md (sebutkan diff kalau ada)
- [ ] Role/akses yang diterapkan sesuai daftar role di AGENTS.md (tidak menambah role baru)
- [ ] Tidak ada bagian "Di Luar Scope" di AGENTS.md yang ikut ke-trigger (WA Gateway, E-Rapor, registrasi mandiri siswa, QR dinamis, mobile app)

### 5. Laporan akhir ke user
Tampilkan dalam format ini, jangan naratif panjang:
- **FR dikerjakan:** daftar nomor + status (selesai/blocked/butuh konfirmasi)
- **File dibuat/diubah:** list path file
- **Migration/tabel:** apa yang dibuat, sesuai/tidak dengan AGENTS.md
- **Asumsi yang diambil:** kalau ada — beserta alasan kenapa perlu, tunggu approval user
- **Cara test manual:** langkah singkat untuk user verifikasi sendiri (termasuk seeder/akun contoh kalau relevan)
- **FR berikutnya yang direkomendasikan:** sebut nomor FR selanjutnya sesuai urutan di SRS, TAPI jangan dikerjakan sebelum user minta

## Aturan tambahan anti-halusinasi

- Kalau tidak yakin dengan detail suatu requirement, **kutip bagian SRS yang relevan** di laporan, jangan mengarang detail yang "terdengar masuk akal" untuk sistem sekolah pada umumnya.
- Kalau butuh membuat keputusan teknis yang tidak diatur di AGENTS.md/SRS (misal: format validasi Excel, pesan error tertentu), pilih opsi paling sederhana dan **sebutkan eksplisit** bahwa itu keputusan implementasi, bukan requirement dari dokumen.
- Dilarang menyebut suatu fitur "sudah sesuai requirement" tanpa menyebut nomor FR spesifik yang dirujuk.