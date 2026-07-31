<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\AnggotaEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\Kegiatan;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NilaiAkhirTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_can_preview_final_score_report_for_own_ekskul(): void
    {
        [$pembina, $ekskul, $anggota] = $this->makeNilaiData();

        $this->actingAs($pembina)
            ->get(route('pembina.nilai-akhir.index', [
                'ekskul_id' => $ekskul->id,
                'periode' => '2026/2027 Ganjil',
            ]))
            ->assertOk()
            ->assertSee('Rekap Nilai Akhir')
            ->assertSee('Siswa Nilai')
            ->assertSee('name="nilai_prestasi[' . $anggota->id . ']"', false)
            ->assertSee('64.50');
    }

    public function test_pembina_can_store_auto_calculated_final_scores_with_per_member_input(): void
    {
        [$pembina, $ekskul, $anggota] = $this->makeNilaiData();

        $this->actingAs($pembina)
            ->post(route('pembina.nilai-akhir.store'), [
                'ekskul_id' => $ekskul->id,
                'periode' => '2026/2027 Ganjil',
                'nilai_prestasi' => [
                    $anggota->id => 80,
                ],
            ])
            ->assertRedirect(route('pembina.nilai-akhir.index', [
                'ekskul_id' => $ekskul->id,
                'periode' => '2026/2027 Ganjil',
            ]));

        $this->assertDatabaseHas('nilai_akhir', [
            'anggota_id' => $anggota->id,
            'periode' => '2026/2027 Ganjil',
            'nilai_kehadiran' => 75,
            'nilai_prestasi' => 80,
            'nilai_akhir' => 76.5,
        ]);
    }

    public function test_pembina_cannot_store_scores_for_other_pembina_ekskul(): void
    {
        [, $ekskul] = $this->makeNilaiData();
        $otherPembina = User::create([
            'name' => 'Pembina Lain',
            'email' => 'pembina-lain@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);

        $this->actingAs($otherPembina)
            ->post(route('pembina.nilai-akhir.store'), [
                'ekskul_id' => $ekskul->id,
                'periode' => '2026/2027 Ganjil',
            ])
            ->assertSessionHasErrors('ekskul_id');

        $this->assertDatabaseMissing('nilai_akhir', [
            'periode' => '2026/2027 Ganjil',
        ]);
    }

    public function test_pembina_can_export_final_score_report_to_pdf_and_excel(): void
    {
        [$pembina, $ekskul] = $this->makeNilaiData();
        $query = [
            'ekskul_id' => $ekskul->id,
            'periode' => '2026/2027 Ganjil',
        ];

        $this->actingAs($pembina)
            ->get(route('pembina.nilai-akhir.export.pdf', $query))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($pembina)
            ->get(route('pembina.nilai-akhir.export.excel', $query))
            ->assertOk()
            ->assertHeader('content-disposition');
    }

    private function makeNilaiData(): array
    {
        $pembina = User::create([
            'name' => 'Pembina',
            'email' => 'pembina@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
        ]);
        $siswa = User::create([
            'name' => 'Siswa Nilai',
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
        $anggota = AnggotaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'qr_code' => 'SIM-EKSIS-QR-SISWA-2026001',
            'status_aktif' => true,
        ]);

        $kegiatan = collect(range(1, 4))->map(fn (int $index) => Kegiatan::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan ' . $index,
            'tanggal' => '2026-07-' . str_pad((string) $index, 2, '0', STR_PAD_LEFT),
            'jam' => '15:00',
        ]));

        $kegiatan->take(3)->each(fn (Kegiatan $item) => Absensi::create([
            'kegiatan_id' => $item->id,
            'anggota_id' => $anggota->id,
            'status_hadir' => Absensi::STATUS_HADIR,
            'waktu_scan' => now(),
            'dicatat_oleh' => $pembina->id,
        ]));

        Sertifikat::create([
            'siswa_id' => $siswa->id,
            'kategori' => 'Lomba',
            'tingkat_lomba' => 'Kota',
            'tahun' => 2026,
            'file_path' => 'sertifikat/approved-1.pdf',
            'status' => Sertifikat::STATUS_DISETUJUI,
            'validator_id' => $pembina->id,
        ]);
        Sertifikat::create([
            'siswa_id' => $siswa->id,
            'kategori' => 'Lomba',
            'tingkat_lomba' => 'Provinsi',
            'tahun' => 2026,
            'file_path' => 'sertifikat/approved-2.pdf',
            'status' => Sertifikat::STATUS_DISETUJUI,
            'validator_id' => $pembina->id,
        ]);
        Sertifikat::create([
            'siswa_id' => $siswa->id,
            'kategori' => 'Lomba',
            'tingkat_lomba' => 'Nasional',
            'tahun' => 2026,
            'file_path' => 'sertifikat/pending.pdf',
            'status' => Sertifikat::STATUS_PENDING,
        ]);

        return [$pembina, $ekskul, $anggota];
    }
}
