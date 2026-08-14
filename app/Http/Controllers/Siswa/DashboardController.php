<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Sertifikat;
use App\Models\Kegiatan;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = auth()->user();
        
        $anggotaAktif = $siswa->anggota()
            ->with('ekstrakurikuler')
            ->where('status_aktif', true)
            ->get();

        $firstAnggota = $anggotaAktif->first();
        $qrCode = $firstAnggota ? $firstAnggota->qr_code : null;

        $anggotaIds = $siswa->anggota()->pluck('id');
        $absensi = Absensi::whereIn('anggota_id', $anggotaIds)->get();
        $totalAbsen = $absensi->count();
        $totalHadir = $absensi->where('status_hadir', true)->count();

        $persenKehadiran = $totalAbsen > 0 ? round(($totalHadir / $totalAbsen) * 100) : 100;
        
        $r = 45;
        $circ = round(2 * M_PI * $r, 2);
        $offset = round($circ - ($persenKehadiran / 100) * $circ, 2);
        $label = $persenKehadiran >= 80 ? 'SANGAT BAIK' : ($persenKehadiran >= 60 ? 'CUKUP' : 'PERLU TINGKATKAN');

        $prestasiTerkini = Sertifikat::where('siswa_id', $siswa->id)
            ->latest()
            ->take(3)
            ->get();

        $ekskulIds = $anggotaAktif->pluck('ekskul_id');
        $jadwalMingguIni = Kegiatan::with('ekstrakurikuler')
            ->whereIn('ekskul_id', $ekskulIds)
            ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('siswa.dashboard', compact(
            'qrCode',
            'r',
            'circ',
            'offset',
            'persenKehadiran',
            'label',
            'anggotaAktif',
            'prestasiTerkini',
            'jadwalMingguIni'
        ));
    }
}
