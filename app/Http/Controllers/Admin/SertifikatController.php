<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectSertifikatRequest;
use App\Models\Sertifikat;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SertifikatController extends Controller
{
    public function index(): View
    {
        $sertifikat = Sertifikat::with(['siswa', 'validator'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'ditolak' THEN 1 ELSE 2 END")
            ->orderByDesc('tahun')
            ->get();

        return view('admin.sertifikat.index', compact('sertifikat'));
    }

    public function approve(Request $request, Sertifikat $sertifikat, NotifikasiService $notifikasiService): RedirectResponse
    {
        if ($sertifikat->status !== Sertifikat::STATUS_PENDING) {
            return back()->withErrors(['sertifikat' => 'Sertifikat ini sudah divalidasi.']);
        }

        $sertifikat->update([
            'status' => Sertifikat::STATUS_DISETUJUI,
            'alasan_penolakan' => null,
            'validator_id' => $request->user()->id,
        ]);

        $notifikasiService->sertifikatDivalidasi($sertifikat->refresh());

        return back()->with('success', 'Sertifikat disetujui dan masuk E-Portofolio siswa.');
    }

    public function reject(RejectSertifikatRequest $request, Sertifikat $sertifikat, NotifikasiService $notifikasiService): RedirectResponse
    {
        if ($sertifikat->status !== Sertifikat::STATUS_PENDING) {
            return back()->withErrors(['sertifikat' => 'Sertifikat ini sudah divalidasi.']);
        }

        $sertifikat->update([
            'status' => Sertifikat::STATUS_DITOLAK,
            'alasan_penolakan' => $request->validated('alasan_penolakan'),
            'validator_id' => $request->user()->id,
        ]);

        $notifikasiService->sertifikatDivalidasi($sertifikat->refresh());

        return back()->with('success', 'Sertifikat ditolak dengan alasan.');
    }

    public function download(Sertifikat $sertifikat): StreamedResponse
    {
        return Storage::disk('public')->download($sertifikat->file_path);
    }

    public function view(Sertifikat $sertifikat): StreamedResponse
    {
        if (!Storage::disk('public')->exists($sertifikat->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($sertifikat->file_path);
    }
}
