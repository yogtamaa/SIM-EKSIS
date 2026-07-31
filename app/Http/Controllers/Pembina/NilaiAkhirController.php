<?php

namespace App\Http\Controllers\Pembina;

use App\Exports\NilaiAkhirExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pembina\StoreNilaiAkhirRequest;
use App\Models\Ekstrakurikuler;
use App\Services\NilaiAkhirService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class NilaiAkhirController extends Controller
{
    public function index(Request $request, NilaiAkhirService $nilaiAkhirService): View
    {
        $ekskuls = $request->user()->ekstrakurikulerDibina()->orderBy('nama')->get();
        $selectedEkskul = null;
        $laporan = collect();
        $periode = $request->string('periode')->trim()->toString() ?: $this->defaultPeriode();

        if ($request->filled('ekskul_id')) {
            $selectedEkskul = $ekskuls->firstWhere('id', (int) $request->integer('ekskul_id'));
            abort_if($selectedEkskul === null, 403);

            $laporan = $nilaiAkhirService->laporan($selectedEkskul, $periode);
        }

        return view('pembina.nilai-akhir.index', compact('ekskuls', 'selectedEkskul', 'laporan', 'periode'));
    }

    public function store(StoreNilaiAkhirRequest $request, NilaiAkhirService $nilaiAkhirService): RedirectResponse
    {
        $validated = $request->validated();
        $ekskul = $this->ownedEkskul($request, (int) $validated['ekskul_id']);
        $saved = $nilaiAkhirService->simpan($ekskul, $validated['periode'], $validated['nilai_prestasi'] ?? []);

        return redirect()
            ->route('pembina.nilai-akhir.index', [
                'ekskul_id' => $ekskul->id,
                'periode' => $validated['periode'],
            ])
            ->with('success', $saved->count() . ' nilai akhir berhasil disimpan.');
    }

    public function exportPdf(Request $request, NilaiAkhirService $nilaiAkhirService): Response
    {
        $validated = $this->validateExport($request);
        $ekskul = $this->ownedEkskul($request, (int) $validated['ekskul_id']);
        $laporan = $nilaiAkhirService->laporan($ekskul, $validated['periode']);
        $fileName = $this->fileName($ekskul->nama, $validated['periode'], 'pdf');

        return Pdf::loadView('pembina.nilai-akhir.pdf', [
            'ekskul' => $ekskul,
            'laporan' => $laporan,
            'periode' => $validated['periode'],
        ])->download($fileName);
    }

    public function exportExcel(Request $request, NilaiAkhirService $nilaiAkhirService): BinaryFileResponse
    {
        $validated = $this->validateExport($request);
        $ekskul = $this->ownedEkskul($request, (int) $validated['ekskul_id']);
        $laporan = $nilaiAkhirService->laporan($ekskul, $validated['periode']);

        return Excel::download(
            new NilaiAkhirExport($laporan, $ekskul->nama, $validated['periode']),
            $this->fileName($ekskul->nama, $validated['periode'], 'xlsx')
        );
    }

    private function validateExport(Request $request): array
    {
        return $request->validate([
            'ekskul_id' => ['required', 'integer', 'exists:ekstrakurikuler,id'],
            'periode' => ['required', 'string', 'max:50'],
        ]);
    }

    private function ownedEkskul(Request $request, int $ekskulId): Ekstrakurikuler
    {
        return $request->user()
            ->ekstrakurikulerDibina()
            ->whereKey($ekskulId)
            ->firstOrFail();
    }

    private function defaultPeriode(): string
    {
        return now()->year . '/' . now()->addYear()->year . ' Ganjil';
    }

    private function fileName(string $ekskulNama, string $periode, string $extension): string
    {
        return 'rekap-nilai-' . Str::slug($ekskulNama . '-' . $periode) . '.' . $extension;
    }
}
