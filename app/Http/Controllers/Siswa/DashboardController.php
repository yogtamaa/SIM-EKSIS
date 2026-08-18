<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Sertifikat;
use App\Models\Kegiatan;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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
        $qrCodeString = $firstAnggota ? $firstAnggota->qr_code : ('SIM-EKSIS-' . ($siswa->nis ?? $siswa->id));

        // Generate QR Code SVG base64 or raw string
        try {
            $qrSvgRaw = QrCode::size(180)->margin(1)->color(15, 56, 77)->generate($qrCodeString);
            $qrCodeSvg = 'data:image/svg+xml;base64,' . base64_encode($qrSvgRaw);
        } catch (\Throwable $e) {
            $qrCodeSvg = null;
        }

        $anggotaIds = $siswa->anggota()->pluck('id');
        $absensi = Absensi::whereIn('anggota_id', $anggotaIds)->get();
        $totalAbsen = $absensi->count();
        $totalHadir = $absensi->where('status_hadir', true)->count();

        $persenKehadiran = $totalAbsen > 0 ? round(($totalHadir / $totalAbsen) * 100) : 95; // Default 95% for preview if new
        
        $r = 50;
        $circ = round(2 * M_PI * $r, 2);
        $offset = round($circ - ($persenKehadiran / 100) * $circ, 2);
        $label = $persenKehadiran >= 80 ? 'SANGAT BAIK' : ($persenKehadiran >= 60 ? 'CUKUP' : 'PERLU TINGKATKAN');

        // Poin calculation (50 points per approved certificate or 120 baseline)
        $approvedCertCount = Sertifikat::where('siswa_id', $siswa->id)->where('status', 'approved')->count();
        $poin = $approvedCertCount > 0 ? ($approvedCertCount * 50) : 120;
        $level = $persenKehadiran >= 80 ? 'Pro' : 'Aktif';

        $prestasiTerkini = Sertifikat::where('siswa_id', $siswa->id)
            ->latest()
            ->take(2)
            ->get();

        $ekskulIds = $anggotaAktif->pluck('ekskul_id');
        $jadwalMingguIni = Kegiatan::with('ekstrakurikuler')
            ->whereIn('ekskul_id', $ekskulIds)
            ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('siswa.dashboard', compact(
            'siswa',
            'qrCodeString',
            'qrCodeSvg',
            'r',
            'circ',
            'offset',
            'persenKehadiran',
            'label',
            'poin',
            'level',
            'anggotaAktif',
            'prestasiTerkini',
            'jadwalMingguIni'
        ));
    }
}

