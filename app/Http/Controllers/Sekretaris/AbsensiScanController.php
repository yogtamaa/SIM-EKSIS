<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AnggotaEkskul;
use App\Models\Kegiatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AbsensiScanController extends Controller
{
    public function index(): View
    {
        $kegiatan = Kegiatan::with('ekstrakurikuler')
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->get();

        return view('sekretaris.absensi.index', compact('kegiatan'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'kegiatan_id' => ['required', 'exists:kegiatan,id'],
            'qr_code' => ['required', 'string'],
        ]);

        try {
            $absensi = $this->recordAttendance(
                (int) $validated['kegiatan_id'],
                trim($validated['qr_code']),
                $request->user()->id
            );
        } catch (ValidationException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $exception->errors()['qr_code'][0] ?? 'QR Code tidak valid.',
                ], 422);
            }

            throw $exception;
        }

        $absensi->load(['anggota.siswa', 'kegiatan.ekstrakurikuler']);
        $message = 'Absensi berhasil dicatat untuk ' . $absensi->anggota->siswa->name . '.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'siswa' => $absensi->anggota->siswa->name,
                'ekskul' => $absensi->kegiatan->ekstrakurikuler->nama,
                'waktu_scan' => $absensi->waktu_scan->format('d/m/Y H:i:s'),
            ]);
        }

        return back()->with('success', $message);
    }

    private function recordAttendance(int $kegiatanId, string $qrCode, int $sekretarisId): Absensi
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);
        $anggota = AnggotaEkskul::where('qr_code', $qrCode)
            ->where('ekskul_id', $kegiatan->ekskul_id)
            ->where('status_aktif', true)
            ->first();

        if (! $anggota) {
            throw ValidationException::withMessages([
                'qr_code' => 'QR Code tidak terdaftar sebagai anggota aktif untuk kegiatan ini.',
            ]);
        }

        $existing = Absensi::where('kegiatan_id', $kegiatan->id)
            ->where('anggota_id', $anggota->id)
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'qr_code' => 'Absensi anggota ini sudah tercatat untuk kegiatan tersebut.',
            ]);
        }

        return Absensi::create([
            'kegiatan_id' => $kegiatan->id,
            'anggota_id' => $anggota->id,
            'status_hadir' => Absensi::STATUS_HADIR,
            'waktu_scan' => now(),
            'dicatat_oleh' => $sekretarisId,
        ]);
    }
}
