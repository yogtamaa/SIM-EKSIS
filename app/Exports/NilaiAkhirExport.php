<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NilaiAkhirExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function __construct(
        private readonly Collection $laporan,
        private readonly string $ekskulNama,
        private readonly string $periode
    ) {
    }

    public function collection(): Collection
    {
        return $this->laporan->map(fn (array $item, int $index) => [
            'no' => $index + 1,
            'nis' => $item['siswa']->nis,
            'nama' => $item['siswa']->name,
            'ekskul' => $this->ekskulNama,
            'periode' => $this->periode,
            'hadir' => $item['jumlah_hadir'] . '/' . $item['total_kegiatan'],
            'prestasi_disetujui' => $item['jumlah_prestasi'],
            'nilai_kehadiran' => $item['nilai_kehadiran'],
            'nilai_prestasi' => $item['nilai_prestasi'],
            'nilai_akhir' => $item['nilai_akhir'],
        ]);
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama',
            'Ekskul',
            'Periode',
            'Hadir',
            'Prestasi Disetujui',
            'Nilai Kehadiran',
            'Nilai Prestasi',
            'Nilai Akhir',
        ];
    }
}
