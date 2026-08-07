@extends('layouts.admin')

@section('title', 'E-Portofolio Siswa')
@section('topbar_title', 'E-Portofolio Prestasi Siswa')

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
    color: #0b1f36;
    margin: 0 0 .25rem;
}
.pb-head-text p {
    font-size: .835rem;
    color: #64748b;
    margin: 0;
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 4px rgba(0,0,0,.05);
    border: 1px solid #f0f4f8;
    display: flex;
    align-items: center;
    gap: 1.25rem;
}
.stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: #e0f7fa;
    color: #0097a7;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.stat-icon svg { width: 22px; height: 22px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.stat-val { font-size: 1.65rem; font-weight: 800; color: #0b1f36; line-height: 1.1; }
.stat-lbl { font-size: .78rem; font-weight: 600; color: #64748b; margin-top: .15rem; }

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

/* Student Avatar */
.user-cell { display: flex; align-items: center; gap: .75rem; }
.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
    color: #fff;
    font-weight: 800;
    font-size: .85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.user-name { font-weight: 700; color: #0b1f36; font-size: .88rem; }
.user-sub { font-size: .76rem; color: #64748b; margin-top: .1rem; }

.badge-count {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .3rem .8rem;
    border-radius: 99px;
    font-size: .78rem;
    font-weight: 700;
    background: #ecfdf5;
    color: #047857;
}

.btn-view {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .45rem .95rem;
    background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
    color: #fff;
    border-radius: 9px;
    font-size: .78rem;
    font-weight: 700;
    text-decoration: none;
    transition: opacity .18s;
}
.btn-view:hover { opacity: .9; color: #fff; }
.btn-view svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

.empty-state {
    text-align: center;
    padding: 3.5rem 1.5rem;
    color: #94a3b8;
}
.empty-state svg { width: 50px; height: 50px; stroke: #cbd5e1; fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; margin: 0 auto .75rem; display: block; }
@media(max-width:640px){.stats-grid{grid-template-columns:1fr}}
</style>
@endsection

@section('content')
{{-- PAGE HEADER --}}
<div class="pb-head">
    <div class="pb-head-text">
        <h2>E-Portofolio Prestasi Siswa</h2>
        <p>Direktori portofolio digital prestasi siswa yang telah disetujui dan divalidasi oleh Kesiswaan.</p>
    </div>
</div>

{{-- STATS GRID --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $siswa->count() }}</div>
            <div class="stat-lbl">Siswa Memiliki Prestasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#e0f2fe;color:#0369a1">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ $siswa->sum('jumlah_prestasi_tervalidasi') }}</div>
            <div class="stat-lbl">Total Sertifikat Tervalidasi</div>
        </div>
    </div>
</div>

{{-- TABLE CARD --}}
<div class="table-card">
    @if($siswa->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <div style="font-weight:700;color:#64748b;margin-bottom:.2rem">Belum Ada Portofolio Prestasi</div>
            <div style="font-size:.82rem">Belum ada siswa yang memiliki sertifikat prestasi yang divalidasi oleh Kesiswaan.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>NIS</th>
                        <th style="text-align:center">Prestasi Tervalidasi</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswa as $item)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar">{{ strtoupper(substr($item->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $item->name }}</div>
                                        <div class="user-sub">{{ $item->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight:600;color:#475569">
                                {{ $item->nis }}
                            </td>
                            <td style="text-align:center">
                                <span class="badge-count">
                                    🏆 {{ $item->jumlah_prestasi_tervalidasi }} Sertifikat
                                </span>
                            </td>
                            <td style="text-align:center">
                                <a href="{{ route('admin.portofolio.show', $item) }}" class="btn-view">
                                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    Lihat Portofolio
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
