<<<<<<< Updated upstream
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard / Kesiswaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Menu Pintas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Kelola Ekskul -->
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Manajemen Ekstrakurikuler') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Kelola master data ekstrakurikuler, pembina, jadwal, lokasi, dan kuota anggota.') }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('admin.ekstrakurikuler.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                            {{ __('Buka Manajemen Ekskul') }}
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
=======
@extends('layouts.admin')
@section('title', 'Dashboard Kesiswaan')
@section('topbar_title', 'Dashboard Kesiswaan')

@section('styles')
<style>
/* PAGE HEADER */
.pg-hdr{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem}
.pg-hdr h2{font-size:1.45rem;font-weight:800;color:#0b1f36;margin:0 0 .2rem}
.pg-hdr p{font-size:.83rem;color:#64748b;margin:0;line-height:1.5;max-width:480px}
.hdr-btns{display:flex;gap:.65rem;align-items:center;flex-wrap:wrap}
.btn-sec{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.1rem;border:1.5px solid #dde3ea;background:#fff;color:#475569;border-radius:10px;font-size:.81rem;font-weight:600;cursor:pointer;transition:all .18s;font-family:'Inter',sans-serif;text-decoration:none}
.btn-sec:hover{border-color:#0d3b5e;color:#0d3b5e}
.btn-pri{display:inline-flex;align-items:center;gap:.45rem;padding:.6rem 1.2rem;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);color:#fff;border:none;border-radius:10px;font-size:.81rem;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(13,59,94,.22);transition:opacity .18s;font-family:'Inter',sans-serif;text-decoration:none}
.btn-pri:hover{opacity:.9}
.btn-sec svg,.btn-pri svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}

/* STATS */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.25rem}
.sc{background:#fff;border-radius:16px;padding:1.3rem 1.5rem;box-shadow:0 1px 4px rgba(0,0,0,.05);border:1px solid #f0f4f8;position:relative;overflow:hidden}
.sc-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:.9rem}
.sc-ico{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center}
.sc-ico svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.sc-badge{font-size:.67rem;font-weight:700;padding:.2rem .6rem;border-radius:99px}
.badge-blue{background:#e0f2fe;color:#0369a1}
.badge-warn{background:#fef3c7;color:#d97706}
.badge-teal{background:#e0f7fa;color:#0097a7}
.sc-lbl{font-size:.63rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#94a3b8;margin-bottom:.3rem}
.sc-val{font-size:2rem;font-weight:800;color:#0b1f36;line-height:1}
.sc-sub{font-size:.72rem;color:#94a3b8;margin-top:.3rem}

/* BODY 2-COL */
.body-grid{display:grid;grid-template-columns:1fr 310px;gap:1.25rem;margin-bottom:1.25rem}
.right-col{display:flex;flex-direction:column;gap:1rem}

/* CARD */
.card{background:#fff;border-radius:16px;padding:1.4rem 1.5rem;box-shadow:0 1px 4px rgba(0,0,0,.05);border:1px solid #f0f4f8}
.card+.card{margin-top:1.25rem}
.card-head{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.1rem}
.card-title{font-size:.95rem;font-weight:700;color:#0b1f36;margin:0 0 .15rem}
.card-sub{font-size:.72rem;color:#94a3b8;margin:0}
.card-link{font-size:.77rem;font-weight:600;color:#1a6b8a;text-decoration:none;white-space:nowrap}
.card-link:hover{color:#0d3b5e}

/* PARTICIPATION BARS */
.bar-row{display:flex;align-items:center;gap:.75rem;margin-bottom:.72rem}
.bar-name{font-size:.77rem;font-weight:600;color:#334155;width:130px;flex-shrink:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.bar-track{flex:1;height:8px;background:#f0f4f8;border-radius:99px;overflow:hidden}
.bar-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,#0d3b5e,#1a6b8a);transition:width .4s}
.bar-count{font-size:.74rem;font-weight:800;color:#0d3b5e;width:36px;text-align:right;flex-shrink:0}

/* IMPORT CARD */
.import-card{background:#fff;border-radius:16px;padding:1.25rem;box-shadow:0 1px 4px rgba(0,0,0,.05);border:1px solid #f0f4f8}
.import-title{font-size:.88rem;font-weight:700;color:#0b1f36;margin:0 0 .75rem}
.import-drop{border:2px dashed #cbd5e1;border-radius:12px;padding:1.2rem 1rem;text-align:center;cursor:pointer;transition:all .2s;display:block;background:#fafcff}
.import-drop:hover{border-color:#1a6b8a;background:#f0f9ff}
.import-drop svg{width:26px;height:26px;stroke:#0d3b5e;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;margin:0 auto .4rem;display:block}
.import-drop .drop-label{font-size:.78rem;font-weight:700;color:#1e293b;display:block}
.import-drop .drop-hint{font-size:.68rem;color:#94a3b8;margin:.25rem 0 0;display:block}

/* QUICK STATS DARK */
.dark-card{background:linear-gradient(135deg,#0b1f36 0%,#0d3b5e 60%,#1a6b8a 100%);border-radius:16px;padding:1.25rem 1.35rem;border:none;box-shadow:0 4px 14px rgba(11,31,54,.18)}
.dark-card .dc-lbl{font-size:.68rem;color:rgba(255,255,255,.65);font-weight:600;letter-spacing:.05em;text-transform:uppercase}
.dark-card .dc-val{font-size:1.8rem;font-weight:800;color:#fff;line-height:1;margin:.2rem 0 .5rem}
.dark-card a{font-size:.75rem;font-weight:700;color:#4dd9e4;text-decoration:none}
.dark-card a:hover{color:#fff;text-decoration:underline}

/* QUICK LINKS */
.qlink-grid{display:grid;grid-template-columns:1fr 1fr;gap:.6rem}
.qlink{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.4rem;background:#f8fafc;border:1.5px solid #e8edf3;border-radius:12px;padding:.85rem .5rem;text-decoration:none;transition:all .18s;font-size:.72rem;font-weight:600;color:#475569}
.qlink:hover{border-color:#1a6b8a;background:#f0f9ff;color:#0d3b5e}
.qlink svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* TABLE */
.tbl-wrap{overflow-x:auto}
table.ptbl{width:100%;border-collapse:collapse}
table.ptbl th{text-align:left;padding:.6rem .85rem;font-size:.65rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#64748b;border-bottom:1.5px solid #f0f4f8;white-space:nowrap}
table.ptbl td{padding:.75rem .85rem;font-size:.82rem;border-bottom:1px solid #f8fafc;vertical-align:middle}
table.ptbl tr:last-child td{border-bottom:none}
table.ptbl tr:hover td{background:#fafcff}
.av{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:800;color:#fff;flex-shrink:0}
.s-name{font-weight:700;color:#0b1f36;font-size:.83rem}
.s-nis{font-size:.68rem;color:#94a3b8}
.ekskul-badge{font-size:.72rem;font-weight:600;color:#0d3b5e;background:#f0f9ff;padding:.2rem .55rem;border-radius:6px;display:inline-block}

.t-badge{font-size:.65rem;font-weight:700;padding:.2rem .65rem;border-radius:99px;background:#f1f5f9;color:#475569}
.t-nasional{background:#e0f2fe;color:#0369a1}

.s-ok{font-size:.74rem;font-weight:700;color:#059669;display:inline-flex;align-items:center;gap:.3rem}
.s-ok::before{content:'';width:6px;height:6px;border-radius:50%;background:#10b981;flex-shrink:0}
.s-pending{font-size:.74rem;font-weight:700;color:#d97706;display:inline-flex;align-items:center;gap:.3rem}
.s-pending::before{content:'';width:6px;height:6px;border-radius:50%;background:#f59e0b;flex-shrink:0}
.s-ditolak{font-size:.74rem;font-weight:700;color:#dc2626;display:inline-flex;align-items:center;gap:.3rem}
.s-ditolak::before{content:'';width:6px;height:6px;border-radius:50%;background:#ef4444;flex-shrink:0}

/* FOOTER */
.pg-foot{text-align:center;font-size:.72rem;color:#94a3b8;padding-top:1.5rem;border-top:1px solid #f0f4f8;margin-top:1rem}

@media(max-width:1100px){.body-grid{grid-template-columns:1fr}.stats-row{grid-template-columns:1fr 1fr}}
@media(max-width:640px){.stats-row{grid-template-columns:1fr}}
</style>
@endsection

@section('content')

{{-- PAGE HEADER --}}
<div class="pg-hdr">
    <div>
        <h2>Dashboard Kesiswaan</h2>
        <p>Ringkasan aktivitas ekstrakurikuler, keanggotaan siswa, dan sertifikat prestasi.</p>
    </div>
    <div class="hdr-btns">
        <a href="{{ route('admin.ekstrakurikuler.create') }}" class="btn-pri">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Ekskul Baru
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:10px;padding:.75rem 1rem;font-size:.82rem;margin-bottom:1.25rem">✓ {{ session('success') }}</div>
@endif

{{-- STATS --}}
<div class="stats-row">
    <div class="sc">
        <div class="sc-top">
            <div class="sc-ico" style="background:#e0f2fe;color:#0369a1">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <span class="sc-badge badge-blue">Siswa</span>
        </div>
        <div class="sc-lbl">Siswa Terdaftar</div>
        <div class="sc-val">{{ number_format($siswaAktif) }}</div>
        <div class="sc-sub">Total akun siswa aktif</div>
    </div>

    <div class="sc">
        <div class="sc-top">
            <div class="sc-ico" style="background:#fef3c7;color:#d97706">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
            </div>
            <span class="sc-badge badge-warn">Perlu Validasi</span>
        </div>
        <div class="sc-lbl">Sertifikat Pending</div>
        <div class="sc-val">{{ $sertPending }}</div>
        <div class="sc-sub">Menunggu persetujuan Kesiswaan</div>
    </div>

    <div class="sc">
        <div class="sc-top">
            <div class="sc-ico" style="background:#e0f7fa;color:#0097a7">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <span class="sc-badge badge-teal">Aktif</span>
        </div>
        <div class="sc-lbl">Total Ekskul</div>
        <div class="sc-val">{{ $totalEkskul }}</div>
        <div class="sc-sub">Ekstrakurikuler berjalan</div>
    </div>
</div>

{{-- BODY GRID --}}
<div class="body-grid">

    {{-- LEFT COLUMN --}}
    <div>
        {{-- Partisipasi Ekskul --}}
        <div class="card">
            <div class="card-head">
                <div>
                    <p class="card-title">Partisipasi Ekstrakurikuler</p>
                    <p class="card-sub">Jumlah anggota siswa per ekstrakurikuler</p>
                </div>
                <a href="{{ route('admin.ekstrakurikuler.index') }}" class="card-link">Kelola Ekskul →</a>
            </div>
            @if($ekskulPartisipasi->isEmpty())
                <div style="text-align:center;padding:2.5rem;color:#94a3b8;font-size:.82rem">Belum ada data ekstrakurikuler.</div>
            @else
                @php $maxA = $ekskulPartisipasi->max('anggota_count') ?: 1; @endphp
                @foreach($ekskulPartisipasi as $e)
                <div class="bar-row">
                    <div class="bar-name" title="{{ $e->nama }}">{{ $e->nama }}</div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width:{{ round(($e->anggota_count / $maxA) * 100) }}%"></div>
>>>>>>> Stashed changes
                    </div>
                </div>

<<<<<<< Updated upstream
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Validasi Sertifikat') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Periksa sertifikat prestasi siswa, lalu setujui atau tolak dengan alasan.') }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('admin.sertifikat.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                            {{ __('Buka Validasi Sertifikat') }}
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <a href="{{ route('admin.portofolio.index') }}" class="mt-3 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                            {{ __('Buka Portofolio Siswa') }}
                        </a>
                    </div>
                </div>

                <!-- Card Info Dashboard -->
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Status Sistem') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Sistem berjalan normal terhubung ke basis data MySQL. Hak akses kesiswaan aktif.') }}</p>
                    </div>
                    <div class="mt-6 text-sm text-gray-500 flex items-center">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                        {{ __('Database Terhubung: MySQL') }}
                    </div>
                </div>
            </div>

            <!-- Manajemen Siswa Section -->
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Manajemen Siswa: Impor Data Siswa') }}</h3>
                    
                    @if (session('success'))
                        <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 font-medium" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 font-medium" role="alert">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="max-w-xl">
                        <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Pilih File Excel (.xlsx, .xls, .csv)') }}
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-indigo-400 transition-colors">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h32a4 4 0 004-4V16m-16-8v8m0-8a9 9 0 11-18 0v8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                <span>{{ __('Unggah file') }}</span>
                                                <input id="file-upload" name="file" type="file" class="sr-only" accept=".xlsx,.xls,.csv" required>
                                            </label>
                                            <p class="pl-1">{{ __('atau seret dan lepas') }}</p>
                                        </div>
                                        <p class="text-xs text-gray-500" id="file-name-display">{{ __('XLSX, XLS, atau CSV sampai 10MB') }}</p>
                                    </div>
                                </div>
                            </div>
=======
        {{-- Prestasi Terbaru --}}
        <div class="card">
            <div class="card-head">
                <div>
                    <p class="card-title">Prestasi Terbaru Siswa</p>
                    <p class="card-sub">Sertifikat prestasi yang baru diunggah</p>
                </div>
                <a href="{{ route('admin.sertifikat.index') }}" class="card-link">Validasi Sertifikat →</a>
            </div>
            <div class="tbl-wrap">
                <table class="ptbl">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Ekskul</th>
                            <th>Prestasi</th>
                            <th>Tingkat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sertTerbaru as $s)
                        @php
                            $inisial = strtoupper(substr($s->siswa->name ?? '?', 0, 2));
                            $anggota = $s->siswa->anggota->first();
                            $ekskulNama = $anggota?->ekskul?->nama ?? 'Umum';
                        @endphp
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:.65rem">
                                    <div class="av">{{ $inisial }}</div>
                                    <div>
                                        <div class="s-name">{{ $s->siswa->name ?? '—' }}</div>
                                        <div class="s-nis">NIS: {{ $s->siswa->nis ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="ekskul-badge">{{ $ekskulNama }}</span>
                            </td>
                            <td style="color:#334155;font-weight:600">{{ Str::limit($s->kategori, 30) }}</td>
                            <td>
                                <span class="t-badge {{ str_contains(strtolower($s->tingkat_lomba), 'nasional') ? 't-nasional' : '' }}">
                                    {{ $s->tingkat_lomba }}
                                </span>
                            </td>
                            <td>
                                @if($s->status === 'disetujui')
                                    <span class="s-ok">Terverifikasi</span>
                                @elseif($s->status === 'pending')
                                    <span class="s-pending">Pending</span>
                                @else
                                    <span class="s-ditolak">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:2rem;color:#94a3b8;font-size:.82rem">Belum ada data sertifikat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
>>>>>>> Stashed changes

                            <div class="flex items-center gap-4">
                                <x-primary-button>
                                    {{ __('Impor Data Siswa') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

<<<<<<< Updated upstream
                    <script>
                        document.getElementById('file-upload').addEventListener('change', function(e) {
                            const fileName = e.target.files[0]?.name || 'Tidak ada file terpilih';
                            document.getElementById('file-name-display').textContent = 'Terpilih: ' + fileName;
                        });
                    </script>

                    <div class="mt-8 border-t pt-6">
                        <h4 class="text-sm font-semibold text-gray-800 mb-2">{{ __('Format Excel yang Diterima:') }}</h4>
                        <p class="text-sm text-gray-600 mb-4">{{ __('Pastikan baris pertama berisi header kolom berikut:') }}</p>
                        <div class="overflow-x-auto max-w-lg">
                            <table class="min-w-full divide-y divide-gray-200 border text-sm text-gray-700">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-medium border-b">{{ __('nis') }}</th>
                                        <th class="px-4 py-2 text-left font-medium border-b">{{ __('nama') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr>
                                        <td class="px-4 py-2 border-b">12345678</td>
                                        <td class="px-4 py-2 border-b">Budi Santoso</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 border-b">87654321</td>
                                        <td class="px-4 py-2 border-b">Siti Aminah</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
=======
        {{-- Import Siswa --}}
        <div class="import-card">
            <p class="import-title">Impor Data Siswa (Excel)</p>
            @if(session('import_success'))
                <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:8px;padding:.55rem .85rem;font-size:.77rem;margin-bottom:.7rem">✓ {{ session('import_success') }}</div>
            @endif
            @if($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:8px;padding:.55rem .85rem;font-size:.77rem;margin-bottom:.7rem">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data">
                @csrf
                <label class="import-drop" for="import-file-inp">
                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <strong class="drop-label" id="import-lbl">Pilih file Excel</strong>
                    <span class="drop-hint">xlsx, xls, csv (format NIS, Nama, Email)</span>
                    <input id="import-file-inp" name="file" type="file" accept=".xlsx,.xls,.csv" style="display:none"
                           onchange="document.getElementById('import-lbl').textContent=this.files[0]?.name||'Pilih file Excel'">
                </label>
                <button type="submit" class="btn-pri" style="width:100%;margin-top:.75rem;justify-content:center">
                    Impor Data Siswa
                </button>
            </form>
        </div>

        {{-- Sertifikat Pending Card --}}
        <div class="dark-card">
            <div style="display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div class="dc-lbl">Review Sertifikat</div>
                    <div class="dc-val">{{ $sertPending }}</div>
                    <a href="{{ route('admin.sertifikat.index') }}">Validasi Sertifikat →</a>
                </div>
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(77,217,228,.18);display:flex;align-items:center;justify-content:center">
                    <svg style="width:22px;height:22px;stroke:#4dd9e4;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                </div>
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="card" style="padding:1.25rem">
            <p class="card-title" style="font-size:.87rem;margin-bottom:.85rem">Navigasi Utama</p>
            <div class="qlink-grid">
                <a href="{{ route('admin.ekstrakurikuler.index') }}" class="qlink">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    Kelola Ekskul
                </a>
                <a href="{{ route('admin.sertifikat.index') }}" class="qlink">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                    Validasi
                </a>
                <a href="{{ route('admin.portofolio.index') }}" class="qlink">
                    <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    Portofolio
                </a>
                <a href="{{ route('notifikasi.index') }}" class="qlink">
                    <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    Notifikasi
                </a>
            </div>
        </div>
    </div>
</div>

<p class="pg-foot">© {{ date('Y') }} SIM-EKSIS • Sistem Informasi Manajemen Ekstrakurikuler &amp; Prestasi Siswa</p>

@endsection
>>>>>>> Stashed changes
