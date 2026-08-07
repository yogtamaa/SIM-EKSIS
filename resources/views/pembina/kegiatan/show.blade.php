@extends('layouts.pembina')

@section('title', 'Detail Presensi Kegiatan')
@section('topbar_title', 'Detail Presensi Kegiatan')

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
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .55rem 1.1rem;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: .835rem;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all .15s;
}
.btn-back:hover { border-color: #cbd5e1; background: #f8fafc; color: #1e293b; }
.btn-back svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

/* Info Banner Card */
.info-card {
    background: linear-gradient(135deg, #0d3b5e 0%, #0f4c75 60%, #1a6b8a 100%);
    border-radius: 16px;
    padding: 1.5rem 1.75rem;
    color: #fff;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    box-shadow: 0 4px 14px rgba(13,59,94,.18);
}
.info-card-left h3 { font-size: 1.3rem; font-weight: 800; margin: 0 0 .4rem; }
.info-meta { display: flex; align-items: center; gap: 1rem; font-size: .82rem; color: rgba(255,255,255,.8); flex-wrap: wrap; }
.info-badge-ekskul { background: rgba(255,255,255,.18); backdrop-filter: blur(4px); padding: .25rem .75rem; border-radius: 99px; font-weight: 700; color: #fff; }

.stat-pill {
    background: rgba(255,255,255,.15);
    padding: .75rem 1.25rem;
    border-radius: 12px;
    text-align: center;
    min-width: 120px;
}
.stat-pill-val { font-size: 1.5rem; font-weight: 800; line-height: 1; }
.stat-pill-lbl { font-size: .68rem; text-transform: uppercase; letter-spacing: .05em; color: rgba(255,255,255,.75); margin-top: .2rem; }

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

/* User info */
.user-cell { display: flex; align-items: center; gap: .75rem; }
.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
    color: #fff;
    font-weight: 700;
    font-size: .82rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.user-name { font-weight: 700; color: #1e293b; font-size: .875rem; }
.user-sub { font-size: .75rem; color: #64748b; margin-top: .1rem; }

.badge-hadir {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .3rem .75rem;
    border-radius: 99px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .03em;
    text-transform: uppercase;
    background: #ecfdf5;
    color: #047857;
}
.badge-hadir::before { content:''; width:6px; height:6px; border-radius:50%; background:#059669; }

.empty-state {
    text-align: center;
    padding: 3.5rem 1.5rem;
    color: #94a3b8;
}
.empty-state svg { width: 50px; height: 50px; stroke: #cbd5e1; fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; margin: 0 auto .75rem; display: block; }
</style>
@endsection

@section('content')
{{-- PAGE HEADER --}}
<div class="pb-head">
    <div class="pb-head-text">
        <h2>Data Presensi Siswa</h2>
        <p>Daftar riwayat pemindaian QR Code absensi oleh Sekretaris Ekskul.</p>
    </div>
    <a href="{{ route('pembina.kegiatan.index') }}" class="btn-back">
        <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali ke Daftar Kegiatan
    </a>
</div>

{{-- INFO BANNER --}}
<div class="info-card">
    <div class="info-card-left">
        <h3>{{ $kegiatan->nama_kegiatan }}</h3>
        <div class="info-meta">
            <span class="info-badge-ekskul">{{ $kegiatan->ekstrakurikuler->nama }}</span>
            <span>📅 {{ $kegiatan->tanggal->translatedFormat('l, d F Y') }}</span>
            <span>⏰ {{ \Illuminate\Support\Carbon::parse($kegiatan->jam)->format('H:i') }} WIB</span>
        </div>
    </div>
    <div class="stat-pill">
        <div class="stat-pill-val">{{ $kegiatan->absensi->count() }}</div>
        <div class="stat-pill-lbl">Siswa Hadir</div>
    </div>
</div>

{{-- TABLE CARD --}}
<div class="table-card">
    @if($kegiatan->absensi->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            <div style="font-weight:700;color:#64748b;margin-bottom:.2rem">Belum Ada Presensi</div>
            <div style="font-size:.82rem">Belum ada data pemindaian QR Code untuk sesi kegiatan ini.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Status Kehadiran</th>
                        <th>Waktu Scan</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatan->absensi as $absensi)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar">{{ strtoupper(substr($absensi->anggota->siswa->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $absensi->anggota->siswa->name }}</div>
                                        <div class="user-sub">NIS: {{ $absensi->anggota->siswa->nis }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-hadir">{{ ucfirst($absensi->status_hadir) }}</span>
                            </td>
                            <td style="font-weight:600;color:#1e293b">
                                {{ $absensi->waktu_scan->translatedFormat('d M Y, H:i:s') }}
                            </td>
                            <td>
                                <span style="font-size:.82rem;color:#475569;font-weight:500">
                                    👤 {{ $absensi->pencatat->name }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
