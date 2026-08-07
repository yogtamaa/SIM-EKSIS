<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\StoreSertifikatRequest;
use App\Models\Sertifikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SertifikatController extends Controller
{
    public function index(Request $request): View
    {
        $allSertifikat = $request->user()->sertifikat()
            ->with('validator')
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'ditolak' THEN 1 ELSE 2 END")
            ->orderByDesc('tahun')
            ->get();

        $portofolio = $allSertifikat->where('status', Sertifikat::STATUS_DISETUJUI)->values();
        $sertifikat  = $allSertifikat->where('status', '!=', Sertifikat::STATUS_DISETUJUI)->values();

        return view('siswa.sertifikat.index', compact('sertifikat', 'portofolio'));
    }

    public function store(StoreSertifikatRequest $request): RedirectResponse
    {
        $path = $request->file('file')->store('sertifikat', 'public');

        Sertifikat::create([
            'siswa_id' => $request->user()->id,
            'kategori' => $request->validated('kategori'),
            'tingkat_lomba' => $request->validated('tingkat_lomba'),
            'tahun' => $request->validated('tahun'),
            'file_path' => $path,
            'status' => Sertifikat::STATUS_PENDING,
        ]);

        return back()->with('success', 'Sertifikat berhasil diunggah dan menunggu validasi Kesiswaan.');
    }

    public function download(Request $request, Sertifikat $sertifikat): StreamedResponse
    {
        if ($sertifikat->siswa_id !== $request->user()->id) {
            abort(403, 'Sertifikat ini bukan milik Anda.');
        }

        return Storage::disk('public')->download($sertifikat->file_path);
    }

    public function view(Request $request, Sertifikat $sertifikat): StreamedResponse
    {
        if ($sertifikat->siswa_id !== $request->user()->id) {
            abort(403, 'Sertifikat ini bukan milik Anda.');
        }

        if (!Storage::disk('public')->exists($sertifikat->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($sertifikat->file_path);
    }
}
