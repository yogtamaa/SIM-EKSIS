<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\AnggotaEkskul;
use App\Models\Pendaftaran;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PendaftaranEkskulController extends Controller
{
    public function index(Request $request): View
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'ekstrakurikuler'])
            ->whereHas('ekstrakurikuler', fn ($query) => $query->where('pembina_id', $request->user()->id))
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'diterima' THEN 1 ELSE 2 END")
            ->orderByDesc('tanggal_daftar')
            ->get();

        return view('pembina.pendaftaran.index', compact('pendaftaran'));
    }

    public function accept(Request $request, Pendaftaran $pendaftaran, NotifikasiService $notifikasiService): RedirectResponse
    {
        $this->authorizePembina($request, $pendaftaran);

        if ($pendaftaran->status !== Pendaftaran::STATUS_PENDING) {
            return back()->withErrors(['pendaftaran' => 'Pendaftaran ini sudah divalidasi.']);
        }

        $ekskul = $pendaftaran->ekstrakurikuler;
        $jumlahAnggotaAktif = $ekskul->anggota()->where('status_aktif', true)->count();

        if ($jumlahAnggotaAktif >= $ekskul->kuota) {
            return back()->withErrors(['pendaftaran' => 'Kuota ekstrakurikuler sudah penuh.']);
        }

        DB::transaction(function () use ($pendaftaran): void {
            $pendaftaran->update(['status' => Pendaftaran::STATUS_DITERIMA]);

            AnggotaEkskul::firstOrCreate(
                [
                    'siswa_id' => $pendaftaran->siswa_id,
                    'ekskul_id' => $pendaftaran->ekskul_id,
                ],
                [
                    'qr_code' => $this->getQrCodeForSiswa($pendaftaran->siswa_id),
                    'status_aktif' => true,
                ]
            );
        });

        $notifikasiService->pendaftaranDivalidasi($pendaftaran->refresh());

        return back()->with('success', 'Pendaftaran diterima. Siswa otomatis menjadi anggota dengan QR Code aktif.');
    }

    public function reject(Request $request, Pendaftaran $pendaftaran, NotifikasiService $notifikasiService): RedirectResponse
    {
        $this->authorizePembina($request, $pendaftaran);

        if ($pendaftaran->status !== Pendaftaran::STATUS_PENDING) {
            return back()->withErrors(['pendaftaran' => 'Pendaftaran ini sudah divalidasi.']);
        }

        $pendaftaran->update(['status' => Pendaftaran::STATUS_DITOLAK]);

        $notifikasiService->pendaftaranDivalidasi($pendaftaran->refresh());

        return back()->with('success', 'Pendaftaran ditolak.');
    }

    private function authorizePembina(Request $request, Pendaftaran $pendaftaran): void
    {
        if ($pendaftaran->ekstrakurikuler->pembina_id !== $request->user()->id) {
            abort(403, 'Pendaftaran ini bukan milik ekstrakurikuler binaan Anda.');
        }
    }

    private function getQrCodeForSiswa(int $siswaId): string
    {
        $existingQrCode = AnggotaEkskul::where('siswa_id', $siswaId)->value('qr_code');

        if ($existingQrCode) {
            return $existingQrCode;
        }

        return $this->generateQrCode();
    }

    private function generateQrCode(): string
    {
        do {
            $qrCode = 'SIM-EKSIS-' . Str::upper(Str::random(32));
        } while (AnggotaEkskul::where('qr_code', $qrCode)->exists());

        return $qrCode;
    }
}
