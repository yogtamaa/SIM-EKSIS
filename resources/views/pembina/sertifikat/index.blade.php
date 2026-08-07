@extends('layouts.pembina')

@section('title', 'Arsip Prestasi Siswa')
@section('topbar_title', 'Arsip Prestasi Siswa')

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

.badge-validated {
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

.btn-act {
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
.btn-act:hover { border-color: #1a6b8a; color: #1a6b8a; background: #f0f9ff; }
.btn-act svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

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
        <h2>Arsip Prestasi & Sertifikat Siswa</h2>
        <p>Daftar sertifikat prestasi siswa yang telah terverifikasi oleh Kesiswaan untuk pertimbangan nilai akhir.</p>
    </div>
    <a href="{{ route('pembina.nilai-akhir.index') }}" class="btn-back">
        <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali ke Nilai Akhir
    </a>
</div>

{{-- TABLE CARD --}}
<div class="table-card">
    @if($sertifikat->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
            <div style="font-weight:700;color:#64748b;margin-bottom:.2rem">Belum Ada Arsip Prestasi</div>
            <div style="font-size:.82rem">Belum ada sertifikat prestasi siswa yang telah disetujui.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kategori / Lomba</th>
                        <th>Tingkat</th>
                        <th>Tahun</th>
                        <th>Validator</th>
                        <th style="text-align:center">File Sertifikat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sertifikat as $item)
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
                                <span style="font-weight:700;color:#0d3b5e">{{ $item->kategori }}</span>
                            </td>
                            <td>
                                <span style="font-weight:600;color:#334155">{{ $item->tingkat_lomba }}</span>
                            </td>
                            <td style="font-weight:600;color:#64748b">
                                {{ $item->tahun }}
                            </td>
                            <td>
                                <span style="font-size:.8rem;color:#475569;font-weight:500">
                                    ✓ {{ $item->validator->name ?? 'Kesiswaan' }}
                                </span>
                            </td>
                            <td style="text-align:center">
                                <div style="display:flex;align-items:center;justify-content:center;gap:.4rem">
                                    <a href="{{ route('pembina.sertifikat.view', $item) }}" target="_blank" class="btn-act">
                                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        Lihat
                                    </a>
                                    <a href="{{ route('pembina.sertifikat.download', $item) }}" class="btn-act">
                                        <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                        Unduh
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
