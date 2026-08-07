@extends('layouts.pembina')

@section('title', 'Validasi Pendaftaran')
@section('topbar_title', 'Validasi Pendaftaran')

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

/* Stats Row */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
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
.stat-icon-wrap.pending { background: #fef3c7; color: #d97706; }
.stat-icon-wrap.approved { background: #d1fae5; color: #059669; }
.stat-icon-wrap.rejected { background: #fee2e2; color: #dc2626; }
.stat-icon-wrap.total { background: #e0f2fe; color: #0369a1; }
.stat-val { font-size: 1.4rem; font-weight: 800; color: #1e293b; line-height: 1.1; }
.stat-lbl { font-size: .72rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; margin-top: .15rem; }

/* Alerts */
.alert-box {
    padding: .85rem 1.25rem;
    border-radius: 12px;
    font-size: .835rem;
    font-weight: 500;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: .6rem;
}
.alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
.alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

/* Table Box */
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

/* Student User Info */
.user-cell { display: flex; align-items: center; gap: .75rem; }
.user-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
    color: #fff;
    font-weight: 700;
    font-size: .85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.user-name { font-weight: 700; color: #1e293b; font-size: .875rem; }
.user-sub { font-size: .75rem; color: #64748b; margin-top: .1rem; }

/* Badges */
.badge {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .3rem .75rem;
    border-radius: 99px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .03em;
    text-transform: uppercase;
}
.badge-pending { background: #fef3c7; color: #b45309; }
.badge-pending::before { content:''; width:6px; height:6px; border-radius:50%; background:#d97706; animation:pulse 1.5s infinite; }
.badge-diterima { background: #ecfdf5; color: #047857; }
.badge-ditolak { background: #fef2f2; color: #b91c1c; }

@keyframes pulse { 0%{opacity:1} 50%{opacity:.4} 100%{opacity:1} }

/* Action Buttons */
.action-group { display: flex; align-items: center; gap: .5rem; justify-content: center; }
.btn-terima {
    padding: .45rem .9rem;
    background: #059669;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: .78rem;
    font-weight: 700;
    cursor: pointer;
    transition: background .15s;
    font-family: 'Inter', sans-serif;
}
.btn-terima:hover { background: #047857; }
.btn-tolak {
    padding: .45rem .9rem;
    background: #fff;
    border: 1.5px solid #fecaca;
    color: #dc2626;
    border-radius: 8px;
    font-size: .78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .15s;
    font-family: 'Inter', sans-serif;
}
.btn-tolak:hover { background: #fef2f2; border-color: #f87171; }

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
    $totalCount   = $pendaftaran->count();
    $pendingCount = $pendaftaran->where('status', \App\Models\Pendaftaran::STATUS_PENDING)->count();
    $acceptedCount= $pendaftaran->where('status', \App\Models\Pendaftaran::STATUS_DITERIMA)->count();
    $rejectedCount= $pendaftaran->where('status', \App\Models\Pendaftaran::STATUS_DITOLAK)->count();
@endphp

{{-- PAGE HEADER --}}
<div class="pb-head">
    <div class="pb-head-text">
        <h2>Validasi Pendaftaran Ekstrakurikuler</h2>
        <p>Setujui atau tolak pendaftaran siswa ke ekstrakurikuler binaan Anda.</p>
    </div>
</div>

{{-- STATS GRID --}}
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-icon-wrap pending">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $pendingCount }}</div>
            <div class="stat-lbl">Perlu Validasi</div>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-icon-wrap approved">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $acceptedCount }}</div>
            <div class="stat-lbl">Diterima</div>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-icon-wrap rejected">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $rejectedCount }}</div>
            <div class="stat-lbl">Ditolak</div>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-icon-wrap total">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $totalCount }}</div>
            <div class="stat-lbl">Total Pengajuan</div>
        </div>
    </div>
</div>

{{-- ALERTS --}}
@if(session('success'))
    <div class="alert-box alert-success">✓ {{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-box alert-danger">
        @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif

{{-- TABLE CARD --}}
<div class="table-card">
    @if($pendaftaran->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            <div style="font-weight:700;color:#64748b;margin-bottom:.2rem">Belum Ada Pendaftaran</div>
            <div style="font-size:.82rem">Belum ada pengajuan pendaftaran dari siswa untuk ekstrakurikuler binaan Anda.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Ekstrakurikuler</th>
                        <th>Tanggal Daftar</th>
                        <th style="text-align:center">Status</th>
                        <th style="text-align:center">Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftaran as $item)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar">{{ strtoupper(substr($item->siswa->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $item->siswa->name }}</div>
                                        <div class="user-sub">NIS: {{ $item->siswa->nis }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-weight:600;color:#0d3b5e">{{ $item->ekstrakurikuler->nama }}</span>
                            </td>
                            <td>
                                {{ $item->tanggal_daftar->translatedFormat('d F Y') }}
                            </td>
                            <td style="text-align:center">
                                @if($item->status === \App\Models\Pendaftaran::STATUS_PENDING)
                                    <span class="badge badge-pending">Pending</span>
                                @elseif($item->status === \App\Models\Pendaftaran::STATUS_DITERIMA)
                                    <span class="badge badge-diterima">Diterima</span>
                                @else
                                    <span class="badge badge-ditolak">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === \App\Models\Pendaftaran::STATUS_PENDING)
                                    <div class="action-group">
                                        <form method="POST" action="{{ route('pembina.pendaftaran.accept', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-terima">Terima</button>
                                        </form>
                                        <form method="POST" action="{{ route('pembina.pendaftaran.reject', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-tolak">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <div style="text-align:center;font-size:.78rem;color:#94a3b8;font-weight:600">Selesai Divalidasi</div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
