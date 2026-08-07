<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Sertifikat Prestasi') }}
        </h2>
    </x-slot>

<<<<<<< Updated upstream
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-100">
                    {{ session('success') }}
=======
@section('title', 'Presensi & Sertifikat')
@section('topbar_title', 'Presensi & Sertifikat')
{{-- NOTE: preview-modal starts hidden and is only opened via JS openPreview() --}}

@section('notif_badge')
    @php $nb = auth()->user()->notifikasi()->where('dibaca',false)->count(); @endphp
    @if($nb > 0)<span class="notif-dot">{{ $nb }}</span>@endif
@endsection

@section('topbar_search')
<form method="GET" action="{{ route('siswa.sertifikat.index') }}" style="flex:1;max-width:360px;margin:0">
    <div class="tb-search-wrap">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="q" class="tb-search" placeholder="Cari sertifikat..." value="{{ request('q') }}" autocomplete="off">
    </div>
</form>
@endsection

@section('styles')
<style>
/* Page header */
.port-header{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap}
.port-header-text h2{font-size:1.35rem;font-weight:800;color:#1e293b;margin:0 0 .3rem}
.port-header-text p{font-size:.835rem;color:#64748b;line-height:1.6;max-width:520px;margin:0}
.btn-upload{display:inline-flex;align-items:center;gap:.5rem;padding:.65rem 1.25rem;background:#0d3b5e;color:#fff;border-radius:10px;font-size:.855rem;font-weight:700;border:none;cursor:pointer;text-decoration:none;transition:background .2s;white-space:nowrap}
.btn-upload:hover{background:#1a6b8a}
.btn-upload svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* Alerts */
.alert{padding:.85rem 1rem;border-radius:10px;font-size:.835rem;margin-bottom:1rem}
.alert-success{background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46}
.alert-danger{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}

/* Stats row */
.stats-row{display:grid;grid-template-columns:180px 1fr;gap:1rem;margin-bottom:1.5rem}
.stat-card{background:#fff;border-radius:14px;padding:1.25rem 1.5rem;box-shadow:0 1px 4px rgba(0,0,0,.06)}
.stat-icon{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);display:flex;align-items:center;justify-content:center;margin-bottom:.75rem}
.stat-icon svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.stat-label{font-size:.65rem;font-weight:700;letter-spacing:.1em;color:#94a3b8;text-transform:uppercase;margin-bottom:.25rem}
.stat-val{font-size:1.6rem;font-weight:800;color:#1e293b}

/* Poin card */
.poin-card{background:linear-gradient(135deg,#0d3b5e 0%,#1a6b8a 100%);border-radius:14px;padding:1.25rem 1.5rem;box-shadow:0 4px 16px rgba(13,59,94,.25);color:#fff;position:relative;overflow:hidden}
.poin-card::after{content:'';position:absolute;right:-30px;top:-30px;width:130px;height:130px;border-radius:50%;background:rgba(255,255,255,.07)}
.poin-title{font-size:.95rem;font-weight:700;margin-bottom:.2rem}
.poin-sub{font-size:.78rem;color:rgba(255,255,255,.65);margin-bottom:1rem}
.poin-bar-wrap{background:rgba(255,255,255,.15);border-radius:99px;height:8px;margin-bottom:.6rem;overflow:hidden}
.poin-bar-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,#2dd4bf,#06b6d4);transition:width .5s}
.poin-labels{display:flex;justify-content:space-between;font-size:.72rem;color:rgba(255,255,255,.7)}
.poin-labels span{font-weight:700;color:#fff}

/* Sertifikat grid */
.sert-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem}
.sert-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.06);transition:box-shadow .2s,transform .2s;cursor:pointer}
.sert-card:hover{box-shadow:0 6px 24px rgba(0,0,0,.1);transform:translateY(-2px)}
.sert-img-wrap{position:relative;height:155px;background:#f1f5f9;overflow:hidden}
.sert-img-wrap img{width:100%;height:100%;object-fit:cover}
.sert-img-placeholder{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.5rem;color:#94a3b8}
.sert-img-placeholder svg{width:36px;height:36px;stroke:currentColor;fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
.sert-img-placeholder span{font-size:.75rem;font-weight:600}
.sert-status-badge{position:absolute;top:.6rem;left:.6rem;font-size:.6rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;padding:.2rem .55rem;border-radius:99px;display:flex;align-items:center;gap:.3rem}
.sert-status-badge::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor}
.badge-approved{background:#ecfdf5;color:#059669}
.badge-pending{background:#fffbeb;color:#d97706}
.badge-ditolak{background:#fef2f2;color:#dc2626}
.sert-ext-btn{position:absolute;top:.5rem;right:.5rem;width:26px;height:26px;background:rgba(255,255,255,.9);border-radius:6px;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer}
.sert-ext-btn svg{width:13px;height:13px;stroke:#475569;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.sert-body{padding:.85rem 1rem .9rem}
.sert-name{font-size:.9rem;font-weight:700;color:#1e293b;margin-bottom:.25rem;line-height:1.3}
.sert-name a{color:inherit;text-decoration:none}
.sert-desc{font-size:.75rem;color:#64748b;margin-bottom:.65rem;line-height:1.5}
.sert-meta{display:flex;align-items:center;gap:.9rem;flex-wrap:wrap}
.sert-meta-item{display:flex;align-items:center;gap:.3rem;font-size:.7rem;color:#94a3b8}
.sert-meta-item svg{width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.sert-penolakan{margin:.5rem 0 0;padding:.45rem .65rem;background:#fef2f2;border-radius:6px;font-size:.72rem;color:#dc2626;border:1px solid #fecaca}
.sert-reviewing{display:flex;align-items:center;gap:.35rem;font-size:.72rem;color:#d97706}
.sert-reviewing svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* Add more card */
.sert-add-card{background:#fff;border-radius:14px;border:2px dashed #e2e8f0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.65rem;padding:2.5rem 1rem;cursor:pointer;transition:border-color .2s,background .2s;min-height:220px;text-decoration:none}
.sert-add-card:hover{border-color:#1a6b8a;background:#f0f9ff}
.sert-add-icon{width:52px;height:52px;border-radius:50%;background:#e0f2fe;display:flex;align-items:center;justify-content:center}
.sert-add-icon svg{width:26px;height:26px;stroke:#0369a1;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.sert-add-label{font-size:.875rem;font-weight:700;color:#1e293b}
.sert-add-sub{font-size:.73rem;color:#94a3b8;text-align:center}

/* Upload modal */
.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:200;display:flex;align-items:center;justify-content:center;padding:1.5rem}
.modal-box{background:#fff;border-radius:16px;width:100%;max-width:520px;box-shadow:0 24px 64px rgba(0,0,0,.15);overflow:hidden}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9}
.modal-head h3{font-size:1rem;font-weight:700;color:#1e293b;margin:0}
.modal-close{background:none;border:none;cursor:pointer;color:#94a3b8;display:flex;align-items:center;padding:0}
.modal-close svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.modal-body{padding:1.5rem}
.form-group{margin-bottom:1.1rem}
.form-label{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem}
.form-input{width:100%;padding:.6rem .875rem;border:1.5px solid #e2e8f0;border-radius:9px;font-size:.855rem;font-family:'Inter',sans-serif;color:#1e293b;outline:none;transition:border-color .2s;background:#fff}
.form-input:focus{border-color:#1a6b8a;box-shadow:0 0 0 3px rgba(26,107,138,.1)}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
.file-drop{display:flex;flex-direction:column;align-items:center;justify-content:center;width:100%;border:2px dashed #cbd5e1;border-radius:12px;padding:1.75rem 1rem;text-align:center;cursor:pointer;background:#f8fafc;transition:all .2s;box-sizing:border-box}
.file-drop:hover{border-color:#1a6b8a;background:#f0f9ff}
.file-drop svg{width:36px;height:36px;stroke:#0369a1;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;margin-bottom:.5rem}
.file-drop p{font-size:.82rem;color:#475569;margin:0;line-height:1.5}
.file-drop input{display:none}
.modal-foot{padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;gap:.75rem;justify-content:flex-end}
.btn-cancel{padding:.6rem 1.2rem;border:1.5px solid #e2e8f0;border-radius:9px;font-size:.855rem;font-weight:600;color:#64748b;background:#fff;cursor:pointer}
.btn-submit{padding:.6rem 1.25rem;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);color:#fff;border:none;border-radius:9px;font-size:.855rem;font-weight:700;cursor:pointer}

/* Preview modal */
.preview-overlay{position:fixed;inset:0;background:rgba(15,23,42,.6);z-index:300;display:flex;align-items:center;justify-content:center;padding:1.5rem}
.preview-box{background:#fff;border-radius:14px;width:90vw;max-width:860px;height:85vh;display:flex;flex-direction:column;overflow:hidden}
.preview-head{display:flex;align-items:center;justify-content:space-between;padding:1rem 1.5rem;border-bottom:1px solid #f1f5f9;flex-shrink:0}
.preview-head h3{font-size:.95rem;font-weight:700;color:#1e293b;margin:0}
.preview-body{flex:1;overflow:auto;background:#f1f5f9;display:flex;align-items:center;justify-content:center;padding:.75rem}
.preview-foot{padding:.85rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;gap:.65rem;justify-content:flex-end;flex-shrink:0}

@media(max-width:1000px){.sert-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.sert-grid{grid-template-columns:1fr}.stats-row{grid-template-columns:1fr}}
</style>
@endsection

@section('content')
@php
    $totalPrestasi = $portofolio->count();
    $currentPts = $totalPrestasi * 70;
    $targetPts = 1000;
    $pctPts = min(100, round($currentPts / $targetPts * 100));

    $qSearch = request('q');
    $filtered = $qSearch
        ? $sertifikat->filter(fn($s) => str_contains(strtolower($s->kategori), strtolower($qSearch)) || str_contains(strtolower($s->tingkat_lomba), strtolower($qSearch)))
        : $sertifikat;
@endphp

{{-- PAGE HEADER --}}
<div class="port-header">
    <div class="port-header-text">
        <h2>Presensi &amp; Sertifikat</h2>
        <p>Upload sertifikat prestasi Anda untuk divalidasi oleh Kesiswaan.<br>Sertifikat yang telah disetujui (Approved) akan otomatis tampil di halaman E-Portofolio.</p>
    </div>
    <button class="btn-upload" onclick="document.getElementById('upload-modal').style.display='flex'">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Upload Sertifikat Baru
    </button>
</div>

{{-- ALERTS --}}
@if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

{{-- STATS ROW --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
        </div>
        <div class="stat-label">Total Prestasi</div>
        <div class="stat-val">{{ $totalPrestasi }}</div>
    </div>
    <div class="poin-card">
        <div class="poin-title">Poin Ekstrakurikuler</div>
        <div class="poin-sub">Anda telah mencapai {{ $pctPts }}% dari target poin kelulusan tahun ini. Terus tingkatkan!</div>
        <div class="poin-bar-wrap">
            <div class="poin-bar-fill" style="width:{{ $pctPts }}%"></div>
        </div>
        <div class="poin-labels">
            <span>CURRENT: {{ $currentPts }} PTS</span>
            <span>TARGET: {{ $targetPts }} PTS</span>
        </div>
    </div>
</div>

{{-- SERTIFIKAT GRID --}}
<div class="sert-grid">
    @forelse($filtered as $item)
    @php
        $ext = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
        $isImg = in_array($ext, ['jpg','jpeg','png']);
        $viewUrl = route('siswa.sertifikat.view', $item);
        $dlUrl   = route('siswa.sertifikat.download', $item);
        $badgeClass = match($item->status) { 'disetujui'=>'badge-approved', 'ditolak'=>'badge-ditolak', default=>'badge-pending' };
        $badgeLabel = match($item->status) { 'disetujui'=>'Approved', 'ditolak'=>'Ditolak', default=>'Pending' };
    @endphp
    <div class="sert-card" onclick="openPreview('{{ $viewUrl }}','{{ $dlUrl }}','{{ $isImg ? 'image' : 'pdf' }}','{{ addslashes($item->kategori) }}')">
        <div class="sert-img-wrap">
            @if($isImg)
                <img src="{{ $viewUrl }}" alt="{{ $item->kategori }}" loading="lazy">
            @else
                <div class="sert-img-placeholder">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>PDF</span>
>>>>>>> Stashed changes
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-100">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
<<<<<<< Updated upstream

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Upload Sertifikat') }}</h3>

                    <form method="POST" action="{{ route('siswa.sertifikat.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="kategori" :value="__('Kategori')" />
                                <x-text-input id="kategori" class="block mt-1 w-full" type="text" name="kategori" :value="old('kategori')" required placeholder="Akademik / Non-akademik" />
                                <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tingkat_lomba" :value="__('Tingkat Lomba')" />
                                <x-text-input id="tingkat_lomba" class="block mt-1 w-full" type="text" name="tingkat_lomba" :value="old('tingkat_lomba')" required placeholder="Sekolah / Kota / Provinsi" />
                                <x-input-error :messages="$errors->get('tingkat_lomba')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tahun" :value="__('Tahun')" />
                                <x-text-input id="tahun" class="block mt-1 w-full" type="number" name="tahun" :value="old('tahun', now()->year)" min="2000" max="{{ now()->year }}" required />
                                <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="file" :value="__('File Sertifikat')" />
                            <input id="file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="block mt-1 w-full text-sm text-gray-700 border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-sm text-gray-500">{{ __('Format PDF, JPG, JPEG, atau PNG. Maksimal 5MB.') }}</p>
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>

                        <x-primary-button>{{ __('Upload Sertifikat') }}</x-primary-button>
                    </form>
=======
        </div>
    </div>
    @empty
        <div style="grid-column:1/-1;text-align:center;padding:2.5rem 1rem;color:#94a3b8">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto .75rem;display:block"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
            <div style="font-weight:600;color:#64748b;margin-bottom:.25rem">Tidak ada pengajuan sertifikat yang belum divalidasi</div>
            <div style="font-size:.82rem">Klik tombol "Upload Sertifikat Baru" di atas untuk mengunggah sertifikat Anda.</div>
        </div>
    @endforelse
</div>

{{-- ===== UPLOAD MODAL ===== --}}
<div id="upload-modal" style="display:none" class="modal-overlay" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Upload Sertifikat Baru</h3>
            <button class="modal-close" onclick="document.getElementById('upload-modal').style.display='none'">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('siswa.sertifikat.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama / Kategori Prestasi <span style="color:#ef4444">*</span></label>
                    <input type="text" name="kategori" class="form-input" placeholder="Contoh: Lomba Robotika Nasional 2024" value="{{ old('kategori') }}" required>
                </div>
                <div class="form-grid">
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Tingkat Lomba <span style="color:#ef4444">*</span></label>
                        <input type="text" name="tingkat_lomba" class="form-input" placeholder="Nasional / Provinsi / Kota" value="{{ old('tingkat_lomba') }}" required>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Tahun <span style="color:#ef4444">*</span></label>
                        <input type="number" name="tahun" class="form-input" value="{{ old('tahun', now()->year) }}" min="2000" max="{{ now()->year }}" required>
                    </div>
                </div>
                <div class="form-group" style="margin-top:1.1rem">
                    <label class="form-label">File Sertifikat <span style="color:#ef4444">*</span></label>
                    <label class="file-drop" for="file-input">
                        <svg viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
                        <p id="file-label"><span style="font-weight:600;color:#1e293b">Klik atau seret file ke sini</span><br><span style="font-size:.74rem;color:#94a3b8">PDF, JPG, PNG — Maks 5MB</span></p>
                        <input id="file-input" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required onchange="if(this.files[0]){document.getElementById('file-label').innerHTML='<span style=\'font-weight:700;color:#059669\'>✓ File terpilih:</span><br><span style=\'font-size:.82rem;color:#1e293b;font-weight:600\'>'+this.files[0].name+'</span>';}">
                    </label>
>>>>>>> Stashed changes
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('E-Portofolio') }}</h3>
                        <a href="{{ route('siswa.portofolio.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                            {{ __('Buka Halaman Portofolio') }}
                        </a>
                    </div>

                    @if ($portofolio->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada sertifikat yang disetujui.') }}</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($portofolio as $item)
                                <div class="border rounded-lg p-4">
                                    <div class="font-semibold text-gray-900">{{ $item->kategori }}</div>
                                    <div class="mt-1 text-sm text-gray-600">{{ $item->tingkat_lomba }} / {{ $item->tahun }}</div>
                                    <a href="{{ route('siswa.sertifikat.download', $item) }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                                        {{ __('Lihat File') }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Riwayat Sertifikat') }}</h3>

                    @if ($sertifikat->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada sertifikat yang diunggah.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Kategori') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Tingkat') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Tahun') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Status') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Alasan') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('File') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($sertifikat as $item)
                                        <tr>
                                            <td class="px-4 py-4 font-semibold text-gray-900">{{ $item->kategori }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->tingkat_lomba }}</td>
                                            <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item->tahun }}</td>
                                            <td class="px-4 py-4 text-center">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-700">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->alasan_penolakan ?: '-' }}</td>
                                            <td class="px-4 py-4 text-center">
                                                <a href="{{ route('siswa.sertifikat.download', $item) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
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
        </div>
    </div>
</x-app-layout>
