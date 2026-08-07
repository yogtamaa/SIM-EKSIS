<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function index(): View
    {
        $query = User::query()
            ->where('role', 'siswa')
            ->whereHas('sertifikat', fn ($query) => $query->where('status', Sertifikat::STATUS_DISETUJUI))
            ->withCount(['sertifikat as jumlah_prestasi_tervalidasi' => fn ($query) => $query->where('status', Sertifikat::STATUS_DISETUJUI)]);

        if ($search = request('q')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $siswa = $query->orderBy('name')->get();

        return view('admin.portofolio.index', compact('siswa'));
    }

    public function show(User $siswa): View
    {
        if (! $siswa->isSiswa()) {
            abort(404);
        }

        $portofolio = $siswa->sertifikat()
            ->where('status', Sertifikat::STATUS_DISETUJUI)
            ->with('validator')
            ->orderByDesc('tahun')
            ->orderBy('kategori')
            ->get();

        return view('admin.portofolio.show', compact('siswa', 'portofolio'));
    }
}
