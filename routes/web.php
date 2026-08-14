<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PortofolioController as AdminPortofolioController;
use App\Http\Controllers\Admin\SertifikatController as AdminSertifikatController;
use App\Http\Controllers\Pembina\DashboardController as PembinaDashboardController;
use App\Http\Controllers\Pembina\KegiatanController;
use App\Http\Controllers\Pembina\NilaiAkhirController;
use App\Http\Controllers\Pembina\PendaftaranEkskulController as PembinaPendaftaranEkskulController;
use App\Http\Controllers\Pembina\SertifikatController as PembinaSertifikatController;
use App\Http\Controllers\Sekretaris\AbsensiScanController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PendaftaranEkskulController as SiswaPendaftaranEkskulController;
use App\Http\Controllers\Siswa\PortofolioController as SiswaPortofolioController;
use App\Http\Controllers\Siswa\SertifikatController as SiswaSertifikatController;
use App\Http\Controllers\SiswaImportController;

Route::middleware(['auth'])->group(function () {
    // Forced password change routes (NO force_password_change middleware to prevent redirect loops)
    Route::get('/change-password', [PasswordChangeController::class, 'show'])->name('change-password');
    Route::put('/change-password', [PasswordChangeController::class, 'update'])->name('change-password.update');
});

Route::middleware(['auth', 'force_password_change'])->group(function () {
    // Dynamic dashboard redirector
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isPembina()) {
            return redirect()->route('pembina.dashboard');
        } elseif ($user->isSekretaris()) {
            return redirect()->route('sekretaris.dashboard');
        } elseif ($user->isSiswa()) {
            return redirect()->route('siswa.dashboard');
        }
        abort(403, 'Peran pengguna tidak dikenali.');
    })->name('dashboard');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.read-all');
    Route::patch('/notifikasi/{notifikasi}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/siswa/import', [SiswaImportController::class, 'import'])->name('admin.siswa.import');
        Route::resource('ekstrakurikuler', \App\Http\Controllers\Admin\EkstrakurikulerController::class)->names('admin.ekstrakurikuler');
        Route::get('/sertifikat', [AdminSertifikatController::class, 'index'])->name('admin.sertifikat.index');
        Route::patch('/sertifikat/{sertifikat}/approve', [AdminSertifikatController::class, 'approve'])->name('admin.sertifikat.approve');
        Route::patch('/sertifikat/{sertifikat}/reject', [AdminSertifikatController::class, 'reject'])->name('admin.sertifikat.reject');
        Route::get('/sertifikat/{sertifikat}/download', [AdminSertifikatController::class, 'download'])->name('admin.sertifikat.download');
        Route::get('/sertifikat/{sertifikat}/view', [AdminSertifikatController::class, 'view'])->name('admin.sertifikat.view');
        Route::get('/portofolio', [AdminPortofolioController::class, 'index'])->name('admin.portofolio.index');
        Route::get('/portofolio/{siswa}', [AdminPortofolioController::class, 'show'])->name('admin.portofolio.show');
    });

    // Pembina Routes
    Route::middleware(['role:pembina'])->prefix('pembina')->group(function () {
        Route::get('/dashboard', [PembinaDashboardController::class, 'index'])->name('pembina.dashboard');
        Route::patch('/ekstrakurikuler/{ekstrakurikuler}/batas-ketidakhadiran', [PembinaDashboardController::class, 'updateBatas'])->name('pembina.ekstrakurikuler.batas.update');
        Route::get('/pendaftaran', [PembinaPendaftaranEkskulController::class, 'index'])->name('pembina.pendaftaran.index');
        Route::patch('/pendaftaran/{pendaftaran}/terima', [PembinaPendaftaranEkskulController::class, 'accept'])->name('pembina.pendaftaran.accept');
        Route::patch('/pendaftaran/{pendaftaran}/tolak', [PembinaPendaftaranEkskulController::class, 'reject'])->name('pembina.pendaftaran.reject');
        Route::resource('kegiatan', KegiatanController::class)->only(['index', 'create', 'store', 'show'])->names('pembina.kegiatan');
        Route::get('/nilai-akhir', [NilaiAkhirController::class, 'index'])->name('pembina.nilai-akhir.index');
        Route::post('/nilai-akhir', [NilaiAkhirController::class, 'store'])->name('pembina.nilai-akhir.store');
        Route::get('/nilai-akhir/export/pdf', [NilaiAkhirController::class, 'exportPdf'])->name('pembina.nilai-akhir.export.pdf');
        Route::get('/nilai-akhir/export/excel', [NilaiAkhirController::class, 'exportExcel'])->name('pembina.nilai-akhir.export.excel');
        Route::get('/sertifikat', [PembinaSertifikatController::class, 'index'])->name('pembina.sertifikat.index');
        Route::get('/sertifikat/{sertifikat}/view', [PembinaSertifikatController::class, 'view'])->name('pembina.sertifikat.view');
        Route::get('/sertifikat/{sertifikat}/download', [PembinaSertifikatController::class, 'download'])->name('pembina.sertifikat.download');
    });

    // Sekretaris Routes
    Route::middleware(['role:sekretaris'])->prefix('sekretaris')->group(function () {
        Route::get('/dashboard', function () {
            return view('sekretaris.dashboard');
        })->name('sekretaris.dashboard');
        Route::get('/absensi', [AbsensiScanController::class, 'index'])->name('sekretaris.absensi.index');
        Route::post('/absensi/scan', [AbsensiScanController::class, 'store'])->name('sekretaris.absensi.store');
    });

    // Siswa Routes
    Route::middleware(['role:siswa'])->prefix('siswa')->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');
        Route::get('/pendaftaran', [SiswaPendaftaranEkskulController::class, 'index'])->name('siswa.pendaftaran.index');
        Route::post('/pendaftaran/{ekstrakurikuler}', [SiswaPendaftaranEkskulController::class, 'store'])->name('siswa.pendaftaran.store');
        Route::get('/sertifikat', [SiswaSertifikatController::class, 'index'])->name('siswa.sertifikat.index');
        Route::post('/sertifikat', [SiswaSertifikatController::class, 'store'])->name('siswa.sertifikat.store');
        Route::get('/sertifikat/{sertifikat}/download', [SiswaSertifikatController::class, 'download'])->name('siswa.sertifikat.download');
        Route::get('/sertifikat/{sertifikat}/view', [SiswaSertifikatController::class, 'view'])->name('siswa.sertifikat.view');
        Route::get('/portofolio', [SiswaPortofolioController::class, 'index'])->name('siswa.portofolio.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
