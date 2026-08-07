@extends('layouts.pembina')

@section('title', 'Kegiatan Ekstrakurikuler')
@section('topbar_title', 'Manajemen Kegiatan')

@section('styles')
<style>
.pb-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}
.pb-head-text h2 {
    font-size: 1.35rem;
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 .25rem;
}
.pb-head-text p {
    font-size: .835rem;
    color: #64748b;
    margin: 0;
}
.btn-create {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .65rem 1.25rem;
    background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
    color: #fff;
    border-radius: 10px;
    font-size: .835rem;
    font-weight: 700;
    text-decoration: none;
    transition: opacity .2s;
    border: none;
    box-shadow: 0 2px 8px rgba(13,59,94,.2);
}
.btn-create:hover { opacity: .9; }
.btn-create svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

/* Stats Row */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-box {
    background: #fff;
    border-radius: 14px;
    padding: 1.1rem 1.25rem;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    display: flex;
    align-items: center;
    gap: 1rem;
}
.stat-icon-wrap {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.stat-icon-wrap svg { width: 22px; height: 22px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.stat-icon-wrap.kegiatan { background: #e0f2fe; color: #0369a1; }
.stat-icon-wrap.bulan { background: #fef3c7; color: #d97706; }
.stat-icon-wrap.presensi { background: #d1fae5; color: #059669; }
.stat-val { font-size: 1.4rem; font-weight: 800; color: #1e293b; line-height: 1.1; }
.stat-lbl { font-size: .72rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; margin-top: .15rem; }

/* Alert */
.alert-success {
    padding: .85rem 1.25rem;
    border-radius: 12px;
    font-size: .835rem;
    font-weight: 500;
    margin-bottom: 1.25rem;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    display: flex;
    align-items: center;
    gap: .6rem;
}

/* Table Card */
.table-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    overflow: hidden;
}
.table-responsive { width: 100%; overflow-x: auto; }
.custom-table { width: 100%; border-collapse: collapse; text-align: left; }
.custom-table th {
    background: #f8fafc;
    padding: .9rem 1.25rem;
    font-size: .72rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .05em;
    border-bottom: 1px solid #e2e8f0;
}
.custom-table td {
    padding: 1rem 1.25rem;
    font-size: .85rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.custom-table tr:last-child td { border-bottom: none; }
.custom-table tr:hover td { background: #f8fafc; }

.kegiatan-title { font-weight: 700; color: #1e293b; font-size: .9rem; }
.kegiatan-ekskul { display: inline-flex; align-items: center; gap: .3rem; font-size: .78rem; font-weight: 600; color: #0d3b5e; background: #f0f9ff; padding: .2rem .55rem; border-radius: 6px; }

.btn-detail {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .45rem .85rem;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: .78rem;
    font-weight: 600;
    color: #0d3b5e;
    text-decoration: none;
    transition: all .15s;
}
.btn-detail:hover { border-color: #1a6b8a; color: #1a6b8a; background: #f0f9ff; }
.btn-detail svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

.empty-state {
    text-align: center;
    padding: 3.5rem 1.5rem;
    color: #94a3b8;
}
.empty-state svg { width: 50px; height: 50px; stroke: #cbd5e1; fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; margin: 0 auto .75rem; display: block; }
</style>
@endsection

@section('content')
@php
    $totalKegiatan = $kegiatan->count();
    $totalPresensi = $kegiatan->sum(fn($k) => $k->absensi->count());
    $kegiatanBulanIni = $kegiatan->filter(fn($k) => $k->tanggal->isCurrentMonth())->count();
@endphp

{{-- PAGE HEADER --}}
<div class="pb-head">
    <div class="pb-head-text">
        <h2>Kegiatan Ekstrakurikuler</h2>
        <p>Buat jadwal kegiatan latihan/pertemuan untuk memfasilitasi absensi QR Code Sekretaris.</p>
    </div>
    <a href="{{ route('pembina.kegiatan.create') }}" class="btn-create">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Kegiatan Baru
    </a>
</div>

{{-- STATS --}}
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-icon-wrap kegiatan">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $totalKegiatan }}</div>
            <div class="stat-lbl">Total Kegiatan</div>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-icon-wrap bulan">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $kegiatanBulanIni }}</div>
            <div class="stat-lbl">Kegiatan Bulan Ini</div>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-icon-wrap presensi">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $totalPresensi }}</div>
            <div class="stat-lbl">Total Presensi</div>
        </div>
    </div>
</div>

{{-- ALERT --}}
@if(session('success'))
    <div class="alert-success">✓ {{ session('success') }}</div>
@endif

{{-- TABLE CARD --}}
<div class="table-card">
    @if($kegiatan->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <div style="font-weight:700;color:#64748b;margin-bottom:.2rem">Belum Ada Kegiatan</div>
            <div style="font-size:.82rem">Buat kegiatan pertama agar Sekretaris dapat memindai QR Code absensi siswa.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nama Kegiatan</th>
                        <th>Ekstrakurikuler</th>
                        <th>Tanggal</th>
                        <th>Waktu (Jam)</th>
                        <th style="text-align:center">Jumlah Hadir</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatan as $item)
                        <tr>
                            <td>
                                <div class="kegiatan-title">{{ $item->nama_kegiatan }}</div>
                            </td>
                            <td>
                                <span class="kegiatan-ekskul">{{ $item->ekstrakurikuler->nama }}</span>
                            </td>
                            <td>
                                {{ $item->tanggal->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                {{ \Illuminate\Support\Carbon::parse($item->jam)->format('H:i') }} WIB
                            </td>
                            <td style="text-align:center">
                                <span style="font-weight:800;color:#059669;font-size:.9rem">{{ $item->absensi->count() }}</span>
                                <span style="font-size:.75rem;color:#64748b">Siswa</span>
                            </td>
                            <td style="text-align:center">
                                <a href="{{ route('pembina.kegiatan.show', $item) }}" class="btn-detail">
                                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    Lihat Presensi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
