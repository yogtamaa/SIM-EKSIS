<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sertifikat;
use App\Models\Ekstrakurikuler;

class DashboardController extends Controller
{
    public function index()
    {
        $siswaAktif = User::where('role', 'siswa')->count();
        $sertPending = Sertifikat::where('status', 'pending')->count();
        $totalEkskul = Ekstrakurikuler::count();

        $ekskulPartisipasi = Ekstrakurikuler::withCount(['anggota' => fn($q) => $q->where('status_aktif', true)])
            ->get();

        $sertTerbaru = Sertifikat::with(['siswa.anggota.ekskul'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'siswaAktif',
            'sertPending',
            'totalEkskul',
            'ekskulPartisipasi',
            'sertTerbaru'
        ));
    }
}
