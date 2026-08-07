<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEkstrakurikulerRequest;
use App\Models\Ekstrakurikuler;
use App\Models\User;

class EkstrakurikulerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< Updated upstream
        $ekskuls = Ekstrakurikuler::with('pembina')->get();
        return view('admin.ekstrakurikuler.index', compact('ekskuls'));
=======
        $query = Ekstrakurikuler::with('pembina')
            ->withCount(['anggota' => fn($q) => $q->where('status_aktif', true)]);

        if ($search = request('q')) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('jadwal', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $ekskuls = $query->paginate(10)->withQueryString();

        $totalEkskul   = \App\Models\Ekstrakurikuler::count();
        $totalAnggota  = \App\Models\AnggotaEkskul::where('status_aktif', true)->count();
        $kegiatanMingguIni = \App\Models\Kegiatan::whereBetween('tanggal', [
            now()->startOfWeek(), now()->endOfWeek()
        ])->count();
        $prestasiBaru  = \App\Models\Sertifikat::where('created_at', '>=', now()->subDays(7))->count();

        return view('admin.ekstrakurikuler.index', compact(
            'ekskuls', 'totalEkskul', 'totalAnggota', 'kegiatanMingguIni', 'prestasiBaru'
        ));
>>>>>>> Stashed changes
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pembinas = User::where('role', 'pembina')->get();
        return view('admin.ekstrakurikuler.create', compact('pembinas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEkstrakurikulerRequest $request)
    {
        Ekstrakurikuler::create($request->validated());

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->load('pembina');
        return view('admin.ekstrakurikuler.show', compact('ekstrakurikuler'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        $pembinas = User::where('role', 'pembina')->get();
        return view('admin.ekstrakurikuler.edit', compact('ekstrakurikuler', 'pembinas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreEkstrakurikulerRequest $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->update($request->validated());

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->delete();

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}
