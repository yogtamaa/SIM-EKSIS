<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SertifikatController extends Controller
{
    public function index(Request $request): View
    {
        $sertifikat = Sertifikat::with(['siswa', 'validator'])
            ->where('status', Sertifikat::STATUS_DISETUJUI)
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->get();

        return view('pembina.sertifikat.index', compact('sertifikat'));
    }

    public function download(Sertifikat $sertifikat): StreamedResponse
    {
        if ($sertifikat->status !== Sertifikat::STATUS_DISETUJUI) {
            abort(403, 'Hanya sertifikat yang telah disetujui yang dapat diunduh.');
        }

        return Storage::disk('public')->download($sertifikat->file_path);
    }

    public function view(Sertifikat $sertifikat): StreamedResponse
    {
        if ($sertifikat->status !== Sertifikat::STATUS_DISETUJUI || !Storage::disk('public')->exists($sertifikat->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($sertifikat->file_path);
    }
}
