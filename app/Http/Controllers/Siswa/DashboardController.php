<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user();

        $anggotaAktif = $siswa->anggotaEkskul()
            ->with('ekstrakurikuler')
            ->where('status_aktif', true)
            ->get();

        $anggotaIds = $anggotaAktif->pluck('id');
        $ekskulIds = $anggotaAktif->pluck('ekskul_id');

        $qrCode = $anggotaAktif->pluck('qr_code')->filter()->first();

        $prestasiTerkini = $siswa->approvedSertifikat()->count();

        $totalKegiatan = $ekskulIds->isEmpty()
            ? 0
            : Kegiatan::whereIn('ekskul_id', $ekskulIds)
                ->whereDate('tanggal', '<=', now()->toDateString())
                ->count();

        $totalHadir = $anggotaIds->isEmpty()
            ? 0
            : Absensi::whereIn('anggota_id', $anggotaIds)
                ->where('status_hadir', Absensi::STATUS_HADIR)
                ->count();

        $persenKehadiran = $totalKegiatan > 0
            ? round(($totalHadir / $totalKegiatan) * 100, 1)
            : null;

        $jadwalMingguIni = $ekskulIds->isEmpty()
            ? collect()
            : Kegiatan::with('ekstrakurikuler')
                ->whereIn('ekskul_id', $ekskulIds)
                ->whereBetween('tanggal', [now()->toDateString(), now()->addDays(7)->toDateString()])
                ->orderBy('tanggal')
                ->orderBy('jam')
                ->get();

        return view('siswa.dashboard', compact(
            'prestasiTerkini',
            'persenKehadiran',
            'qrCode',
            'anggotaAktif',
            'jadwalMingguIni'
        ));
    }
}
