<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembina\StoreKegiatanRequest;
use App\Models\Kegiatan;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $kegiatan = Kegiatan::with(['ekstrakurikuler', 'absensi.anggota.siswa'])
            ->whereHas('ekstrakurikuler', fn ($query) => $query->where('pembina_id', $request->user()->id))
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->get();

        return view('pembina.kegiatan.index', compact('kegiatan'));
    }

    public function create(Request $request): View
    {
        $ekskuls = $request->user()->ekstrakurikulerDibina()->orderBy('nama')->get();

        return view('pembina.kegiatan.create', compact('ekskuls'));
    }

    public function store(StoreKegiatanRequest $request, NotifikasiService $notifikasiService): RedirectResponse
    {
        $kegiatan = Kegiatan::create($request->validated());

        $notifikasiService->kegiatanDibuat($kegiatan);

        return redirect()->route('pembina.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dibuat dan siap digunakan untuk absensi QR.');
    }

    public function show(Request $request, Kegiatan $kegiatan): View
    {
        if ($kegiatan->ekstrakurikuler->pembina_id !== $request->user()->id) {
            abort(403, 'Kegiatan ini bukan milik ekskul binaan Anda.');
        }

        $kegiatan->load(['ekstrakurikuler', 'absensi.anggota.siswa', 'absensi.pencatat']);

        return view('pembina.kegiatan.show', compact('kegiatan'));
    }
}
