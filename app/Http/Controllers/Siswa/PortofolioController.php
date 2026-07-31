<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function index(Request $request): View
    {
        $portofolio = $request->user()->sertifikat()
            ->where('status', Sertifikat::STATUS_DISETUJUI)
            ->orderByDesc('tahun')
            ->orderBy('kategori')
            ->get();

        return view('siswa.portofolio.index', compact('portofolio'));
    }
}
