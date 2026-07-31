<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranEkskulController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user();
        $pendaftaran = $siswa->pendaftaran()
            ->with('ekstrakurikuler.pembina')
            ->get()
            ->keyBy('ekskul_id');
        $anggota = $siswa->anggotaEkskul()
            ->with('ekstrakurikuler')
            ->where('status_aktif', true)
            ->get();
        $ekskuls = Ekstrakurikuler::with('pembina')->orderBy('nama')->get();

        return view('siswa.pendaftaran.index', compact('ekskuls', 'pendaftaran', 'anggota'));
    }

    public function store(Request $request, Ekstrakurikuler $ekstrakurikuler, NotifikasiService $notifikasiService): RedirectResponse
    {
        $siswa = $request->user();

        if ($siswa->pendaftaran()->where('ekskul_id', $ekstrakurikuler->id)->exists()) {
            return back()->withErrors(['ekskul' => 'Anda sudah pernah mendaftar ekstrakurikuler ini.']);
        }

        $jumlahPilihanAktif = $siswa->pendaftaran()
            ->whereIn('status', [Pendaftaran::STATUS_PENDING, Pendaftaran::STATUS_DITERIMA])
            ->count();

        if ($jumlahPilihanAktif >= 2) {
            return back()->withErrors(['ekskul' => 'Anda hanya dapat memilih maksimal 2 ekstrakurikuler.']);
        }

        $pendaftaran = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekstrakurikuler->id,
            'status' => Pendaftaran::STATUS_PENDING,
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $notifikasiService->pendaftaranDikirim($pendaftaran);

        return back()->with('success', 'Pendaftaran berhasil dikirim dan menunggu validasi pembina.');
    }
}
