<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight no-print">
            {{ __('E-Portofolio Siswa') }}
        </h2>
    </x-slot>

<<<<<<< Updated upstream
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg no-print-area">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ __('NIS:') }} {{ auth()->user()->nis }}</p>
                        </div>
                        <div class="text-sm text-gray-600 flex flex-col items-end gap-2">
                            <div>{{ __('Prestasi tervalidasi:') }} <span class="font-semibold text-gray-900">{{ $portofolio->count() }}</span></div>
                            @if (!$portofolio->isEmpty())
                                <button onclick="window.print()" class="no-print inline-flex items-center px-3 py-1.5 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    Cetak Portofolio
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Print Section Header (Only visible in Print mode) -->
            <div class="hidden print:block mb-6 border-b-2 border-gray-800 pb-4 text-center">
                <h1 class="text-2xl font-bold uppercase tracking-wide">SIM-EKSIS</h1>
                <h2 class="text-lg font-semibold uppercase tracking-wide text-gray-700">Laporan E-Portofolio Prestasi Siswa</h2>
                <div class="mt-4 flex justify-between text-left text-sm max-w-xl mx-auto border p-4 rounded bg-gray-50">
                    <div>
                        <p><strong>Nama Siswa :</strong> {{ auth()->user()->name }}</p>
                        <p><strong>NIS        :</strong> {{ auth()->user()->nis }}</p>
                    </div>
                    <div>
                        <p><strong>Tanggal Cetak :</strong> {{ now()->translatedFormat('d F Y') }}</p>
                        <p><strong>Total Prestasi:</strong> {{ $portofolio->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100" id="print-area">
                <div class="p-6">
                    @if ($portofolio->isEmpty())
                        <p class="text-sm text-gray-500 no-print">{{ __('Belum ada prestasi tervalidasi. Sertifikat yang disetujui Kesiswaan akan tampil di sini.') }}</p>
                        <p class="text-sm text-gray-500 hidden print:block text-center">{{ __('Belum ada prestasi tervalidasi.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Kategori') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Tingkat Lomba') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Tahun') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider no-print">{{ __('Berkas') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider no-print">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($portofolio as $item)
                                        @php
                                            $extension = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
                                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
                                            $viewUrl = route('siswa.sertifikat.view', $item);
                                            $downloadUrl = route('siswa.sertifikat.download', $item);
                                        @endphp
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-4 font-semibold text-gray-900">{{ $item->kategori }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->tingkat_lomba }}</td>
                                            <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item->tahun }}</td>
                                            <td class="px-4 py-4 text-center no-print">
                                                <div class="flex items-center justify-center">
                                                    @if ($isImage)
                                                        <img src="{{ $viewUrl }}" 
                                                             onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', 'image')"
                                                             class="h-10 w-10 object-cover rounded cursor-pointer border border-gray-200 hover:opacity-85 hover:scale-105 transition duration-150" 
                                                             title="Klik untuk preview" />
                                                    @else
                                                        <div onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', 'pdf')" 
                                                             class="h-10 w-10 bg-rose-50 text-rose-600 rounded flex flex-col items-center justify-center text-[10px] font-bold cursor-pointer border border-rose-200 hover:bg-rose-100 transition duration-150" 
                                                             title="Klik untuk preview PDF">
                                                            <span>PDF</span>
                                                            <svg class="w-3.5 h-3.5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-center text-sm space-x-2 no-print">
                                                <button type="button" 
                                                        onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', '{{ $isImage ? 'image' : 'pdf' }}')" 
                                                        class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                                    {{ __('Preview') }}
                                                </button>
                                                <span class="text-gray-300">|</span>
                                                <a href="{{ $downloadUrl }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                                    {{ __('Unduh') }}
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Print Signature (Only visible in Print mode) -->
            <div class="hidden print:block mt-16">
                <div class="flex justify-between items-center text-sm px-12">
                    <div>
                        <!-- Left Placeholder -->
                    </div>
                    <div class="text-center">
                        <p>Mengetahui,</p>
                        <p class="text-gray-600 mt-1">Siswa Berprestasi</p>
                        <div class="h-20"></div>
                        <p class="font-bold underline">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">NIS. {{ auth()->user()->nis }}</p>
                    </div>
                </div>
=======
@section('title', 'Portofolio Prestasi')
@section('topbar_title', 'Portofolio Prestasi')

@section('notif_badge')
    @php $nb = auth()->user()->notifikasi()->where('dibaca',false)->count(); @endphp
    @if($nb > 0)<span class="notif-dot">{{ $nb }}</span>@endif
@endsection

@section('styles')
<style>
/* Header */
.port-header{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap}
.port-header-text h2{font-size:1.35rem;font-weight:800;color:#1e293b;margin:0 0 .3rem}
.port-header-text p{font-size:.835rem;color:#64748b;line-height:1.6;max-width:500px;margin:0}
.port-actions{display:flex;gap:.65rem;flex-shrink:0}
.btn-primary{display:inline-flex;align-items:center;gap:.45rem;padding:.6rem 1.1rem;background:#0d3b5e;color:#fff;border-radius:10px;font-size:.835rem;font-weight:700;border:none;cursor:pointer;text-decoration:none;transition:background .2s}
.btn-primary:hover{background:#1a6b8a}
.btn-outline{display:inline-flex;align-items:center;gap:.45rem;padding:.6rem 1.1rem;border:1.5px solid #e2e8f0;background:#fff;color:#475569;border-radius:10px;font-size:.835rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .2s}
.btn-outline:hover{border-color:#1a6b8a;color:#1a6b8a}
.btn-primary svg,.btn-outline svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}

/* Profile + Stats */
.profile-strip{background:#fff;border-radius:14px;padding:1.25rem 1.5rem;box-shadow:0 1px 4px rgba(0,0,0,.06);display:flex;align-items:center;gap:1.25rem;margin-bottom:1.5rem;flex-wrap:wrap}
.profile-strip-avatar{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;font-weight:800;flex-shrink:0}
.profile-strip-info{flex:1}
.profile-strip-name{font-size:1rem;font-weight:700;color:#1e293b}
.profile-strip-sub{font-size:.78rem;color:#64748b}
.strip-stats{display:flex;gap:1.75rem;margin-left:auto}
.strip-stat{text-align:center}
.strip-stat-val{font-size:1.25rem;font-weight:800;color:#0d3b5e}
.strip-stat-lbl{font-size:.68rem;color:#94a3b8;margin-top:.1rem}

/* Reference-Style Portfolio List */
.porto-list{display:flex;flex-direction:column;gap:1.75rem;background:#fff;border-radius:16px;padding:2rem;box-shadow:0 1px 4px rgba(0,0,0,.06)}
.porto-item{display:flex;flex-direction:column;position:relative}
.porto-item-title{font-size:1.05rem;font-weight:700;color:#0f172a;margin:0 0 .2rem;line-height:1.4}
.porto-item-issued{font-size:.835rem;color:#64748b;margin-bottom:.55rem}
.porto-item-desc{font-size:.875rem;color:#334155;line-height:1.55;margin-bottom:.85rem}
.porto-cert-card{display:inline-flex;align-items:center;gap:.85rem;padding:.65rem .85rem;border:1.5px solid #e2e8f0;border-radius:12px;background:#fff;width:fit-content;max-width:540px;cursor:pointer;transition:border-color .2s,box-shadow .2s;text-decoration:none}
.porto-cert-card:hover{border-color:#1a6b8a;box-shadow:0 4px 14px rgba(0,0,0,.06)}
.porto-cert-thumb{width:88px;height:56px;border-radius:8px;overflow:hidden;background:#f1f5f9;border:1px solid #e2e8f0;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:#64748b}
.porto-cert-thumb img{width:100%;height:100%;object-fit:cover}
.porto-cert-thumb svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.8}
.porto-cert-info{display:flex;flex-direction:column}
.porto-cert-title{font-size:.855rem;font-weight:700;color:#0f172a;margin-bottom:.15rem}
.porto-cert-sub{font-size:.78rem;color:#64748b;line-height:1.4}
.porto-divider{height:1px;background:#f1f5f9;margin-top:1.75rem;border:none}
.porto-item:last-child .porto-divider{display:none}

/* Empty */
.empty-porto{text-align:center;padding:4rem 2rem;color:#94a3b8}
.empty-porto svg{width:52px;height:52px;stroke:#cbd5e1;fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round;margin:0 auto .85rem;display:block}
.empty-porto h3{font-size:.95rem;font-weight:600;color:#64748b;margin:0 0 .3rem}
.empty-porto p{font-size:.82rem;margin:0}
.empty-porto a{color:#1a6b8a;font-weight:600}

/* Preview modal */
.preview-overlay{position:fixed;inset:0;background:rgba(15,23,42,.6);z-index:9999;align-items:center;justify-content:center;padding:1.5rem}
.preview-box{background:#fff;border-radius:14px;width:90vw;max-width:860px;height:85vh;display:flex;flex-direction:column;overflow:hidden}
.preview-head{display:flex;align-items:center;justify-content:space-between;padding:1rem 1.5rem;border-bottom:1px solid #f1f5f9;flex-shrink:0}
.preview-head h3{font-size:.95rem;font-weight:700;color:#1e293b;margin:0}
.preview-body{flex:1;overflow:auto;background:#f1f5f9;display:flex;align-items:center;justify-content:center;padding:.75rem}
.preview-foot{padding:.85rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;gap:.65rem;justify-content:flex-end;flex-shrink:0}
.btn-close{padding:.55rem 1.1rem;border:1.5px solid #e2e8f0;border-radius:9px;font-size:.835rem;font-weight:600;color:#64748b;background:#fff;cursor:pointer;font-family:'Inter',sans-serif}
.btn-dl{display:inline-flex;align-items:center;padding:.55rem 1.1rem;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);color:#fff;border:none;border-radius:9px;font-size:.835rem;font-weight:700;cursor:pointer;text-decoration:none;font-family:'Inter',sans-serif}
.modal-close-btn{background:none;border:none;cursor:pointer;color:#94a3b8;display:flex;align-items:center;padding:.25rem;border-radius:6px;transition:background .15s}
.modal-close-btn:hover{background:#f1f5f9;color:#475569}
.modal-close-btn svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

@media print{
    .sb,.topbar,.port-actions,.porto-ext-btn,#preview-modal,#bantuan-modal{display:none!important}
    body,body.siswa-body{background:#fff!important;margin:0!important;padding:0!important}
    .main{margin-left:0!important;width:100%!important;min-height:auto!important}
    .page-body{padding:0!important;margin:0!important}
    .print-header{display:block!important}
    .port-header{margin-bottom:.75rem!important}
    .profile-strip{border:1px solid #cbd5e1!important;box-shadow:none!important;margin-bottom:1.5rem!important;background:#f8fafc!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    .profile-strip-avatar{-webkit-print-color-adjust:exact;print-color-adjust:exact}
    .porto-list{box-shadow:none!important;padding:0!important;border:none!important}
    .porto-item{break-inside:avoid!important;page-break-inside:avoid!important}
    .porto-cert-card{border:1px solid #cbd5e1!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style>
@endsection

@section('content')
{{-- HIDDEN PRINT HEADER --}}
<div style="display:none" class="print-header">
    <div style="text-align:center;border-bottom:2px solid #0d3b5e;padding-bottom:1rem;margin-bottom:1.5rem">
        <h1 style="font-size:1.6rem;font-weight:800;color:#0d3b5e;margin:0;letter-spacing:-.5px">SIM-EKSIS</h1>
        <h2 style="font-size:1.05rem;font-weight:700;color:#1e293b;margin:.3rem 0 0">E-PORTOFOLIO PRESTASI SISWA</h2>
        <p style="font-size:.82rem;color:#475569;margin:.4rem 0 0">Nama: <strong>{{ auth()->user()->name }}</strong> &bull; NIS: <strong>{{ auth()->user()->nis ?? '-' }}</strong> &bull; Tanggal Cetak: <strong>{{ date('d/m/Y') }}</strong></p>
    </div>
</div>

{{-- PAGE HEADER --}}
<div class="port-header">
    <div class="port-header-text">
        <h2>E-Portofolio Prestasi</h2>
        <p>Kumpulan prestasi tervalidasi yang dapat dicetak sebagai transkrip ekstrakurikuler resmi.</p>
    </div>
    <div class="port-actions">
        @if($portofolio->isNotEmpty())
        <button onclick="window.print()" class="btn-outline">
            <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Cetak Portofolio
        </button>
        @endif
    </div>
</div>

{{-- PROFILE STRIP --}}
<div class="profile-strip">
    <div class="profile-strip-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
    <div class="profile-strip-info">
        <div class="profile-strip-name">{{ auth()->user()->name }}</div>
        <div class="profile-strip-sub">NIS: {{ auth()->user()->nis ?? '-' }}</div>
    </div>
    <div class="strip-stats">
        <div class="strip-stat">
            <div class="strip-stat-val">{{ $portofolio->count() }}</div>
            <div class="strip-stat-lbl">Prestasi</div>
        </div>
        <div class="strip-stat">
            <div class="strip-stat-val">{{ now()->year }}</div>
            <div class="strip-stat-lbl">Tahun</div>
        </div>
    </div>
</div>

{{-- PORTFOLIO LIST (MATCHING REFERENCE UI) --}}
<div class="porto-list">
    @forelse($portofolio as $item)
    @php
        $ext = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
        $isImg = in_array($ext, ['jpg','jpeg','png']);
        $viewUrl = route('siswa.sertifikat.view', $item);
        $dlUrl   = route('siswa.sertifikat.download', $item);
        $validatorName = $item->validator ? $item->validator->name : 'Kesiswaan';
        $issuedDate = $item->updated_at ? $item->updated_at->translatedFormat('M Y') : $item->tahun;
    @endphp
    <div class="porto-item">
        <h3 class="porto-item-title">{{ $item->kategori }}</h3>
        <div class="porto-item-issued">Issued by {{ $validatorName }} &bull; {{ $issuedDate }}</div>
        <div class="porto-item-desc">Sertifikat penghargaan resmi tingkat {{ ucfirst($item->tingkat_lomba) }} atas pencapaian {{ $item->kategori }} pada tahun {{ $item->tahun }}.</div>
        
        <div class="porto-cert-card" onclick="openPreview('{{ $viewUrl }}','{{ $dlUrl }}','{{ $isImg ? 'image' : 'pdf' }}','{{ addslashes($item->kategori) }}')">
            <div class="porto-cert-thumb">
                @if($isImg)
                    <img src="{{ $viewUrl }}" alt="{{ $item->kategori }}" loading="lazy">
                @else
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                @endif
>>>>>>> Stashed changes
            </div>
            <div class="porto-cert-info">
                <div class="porto-cert-title">Sertifikat Tingkat {{ ucfirst($item->tingkat_lomba) }}</div>
                <div class="porto-cert-sub">Tervalidasi resmi untuk {{ $item->kategori }}</div>
            </div>
        </div>

        <hr class="porto-divider">
    </div>
<<<<<<< Updated upstream
=======
    @empty
    <div class="empty-porto">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
        <h3>Belum ada prestasi tervalidasi</h3>
        <p>Sertifikat yang telah disetujui (ACC) Kesiswaan akan otomatis masuk ke halaman ini.<br>
           <a href="{{ route('siswa.sertifikat.index') }}">Cek status &amp; upload di menu Presensi &amp; Sertifikat →</a></p>
    </div>
    @endforelse
</div>v>
>>>>>>> Stashed changes

    <!-- Reusable Preview Modal -->
    <div id="preview-modal" class="fixed inset-0 z-50 hidden no-print" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" onclick="closePreviewModal()"></div>
            
            <div class="relative bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all flex flex-col" style="width: 90vw; height: 85vh; max-width: none;">
                <div class="bg-gray-50 px-4 py-3 border-b flex justify-between items-center flex-none">
                    <h3 class="text-lg font-semibold text-gray-900" id="modal-title">Preview Berkas Sertifikat</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-500 focus:outline-none" onclick="closePreviewModal()">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-2 bg-gray-100 flex justify-center items-center flex-1 min-h-0 overflow-hidden" id="modal-body-content" style="flex: 1 1 auto; min-height: 0; overflow: hidden;">
                    <!-- Dynamic iframe / img content will be loaded here -->
                </div>
                <div class="bg-gray-50 px-4 py-3 border-t flex justify-end gap-3 flex-none">
                    <a id="modal-download-btn" href="#" class="inline-flex justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 transition">
                        Unduh Berkas
                    </a>
                    <button type="button" class="inline-flex justify-center px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 transition" onclick="closePreviewModal()">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Styles and Scripts for Printing & Preview -->
    <style>
        @media print {
            body {
                background-color: white !important;
                color: black !important;
            }
            .no-print, nav, header, button, .no-print-area {
                display: none !important;
            }
            .py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
            .max-w-7xl {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .shadow-sm, .border-gray-100 {
                box-shadow: none !important;
                border: none !important;
            }
            .sm\:rounded-lg {
                border-radius: 0 !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            th, td {
                border: 1px solid #ccc !important;
                padding: 10px !important;
            }
        }
    </style>

    <script>
        function openPreviewModal(url, downloadUrl, type) {
            const modal = document.getElementById('preview-modal');
            const bodyContent = document.getElementById('modal-body-content');
            const downloadBtn = document.getElementById('modal-download-btn');

            downloadBtn.href = downloadUrl;
            bodyContent.innerHTML = '<div class="text-sm text-gray-500">Memuat berkas...</div>';

            if (type === 'pdf') {
                bodyContent.innerHTML = `<iframe src="${url}" class="rounded border bg-white" style="width: 100%; height: 100%;" frameborder="0"></iframe>`;
            } else {
                bodyContent.innerHTML = `<img src="${url}" class="max-w-full max-h-full object-contain rounded shadow" style="max-width: 100%; max-height: 100%;" alt="Preview Sertifikat" />`;
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closePreviewModal() {
            const modal = document.getElementById('preview-modal');
            const bodyContent = document.getElementById('modal-body-content');
            bodyContent.innerHTML = '';
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    </script>
</x-app-layout>
