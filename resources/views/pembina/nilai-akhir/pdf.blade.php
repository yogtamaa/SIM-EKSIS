<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai Akhir</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 18px; margin: 0 0 6px; }
        p { margin: 0 0 14px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 7px; }
        th { background: #f3f4f6; text-align: left; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h1>Rekap Nilai Akhir {{ $ekskul->nama }}</h1>
    <p>Periode: {{ $periode }} | Formula: 70% kehadiran + 30% prestasi tervalidasi.</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th class="center">Hadir</th>
                <th class="center">Prestasi</th>
                <th class="center">Nilai Kehadiran</th>
                <th class="center">Nilai Prestasi</th>
                <th class="center">Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['siswa']->nis }}</td>
                    <td>{{ $item['siswa']->name }}</td>
                    <td class="center">{{ $item['jumlah_hadir'] }} / {{ $item['total_kegiatan'] }}</td>
                    <td class="center">{{ $item['jumlah_prestasi'] }}</td>
                    <td class="center">{{ number_format($item['nilai_kehadiran'], 2) }}</td>
                    <td class="center">{{ number_format($item['nilai_prestasi'], 2) }}</td>
                    <td class="center">{{ number_format($item['nilai_akhir'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Belum ada anggota aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
