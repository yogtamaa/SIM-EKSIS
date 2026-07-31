<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembina\UpdateBatasKetidakhadiranRequest;
use App\Models\Ekstrakurikuler;
use App\Services\KehadiranService;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, KehadiranService $kehadiranService, NotifikasiService $notifikasiService): View
    {
        $data = $kehadiranService->ringkasanPembina($request->user());
        $notifikasiService->peringatanKurangAktif($data['kurangAktif']);

        return view('pembina.dashboard', $data);
    }

    public function updateBatas(UpdateBatasKetidakhadiranRequest $request, Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        if ($ekstrakurikuler->pembina_id !== $request->user()->id) {
            abort(403, 'Ekstrakurikuler ini bukan binaan Anda.');
        }

        $ekstrakurikuler->update($request->validated());

        return back()->with('success', 'Batas ketidakhadiran berhasil diperbarui.');
    }
}
