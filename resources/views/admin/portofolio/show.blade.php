@extends('layouts.admin')

@section('title', 'Detail Portofolio - ' . $siswa->name)
@section('topbar_title', 'E-Portofolio Siswa')

@section('styles')
<style>
.no-print { display: block; }
@media print {
    .no-print, header, sidebar, .topbar, .btn-back, .btn-print, .no-print-area { display: none !important; }
    body { background: #fff !important; color: #000 !important; font-family: Arial, sans-serif !important; }
    .print-only { display: block !important; }
    .table-card { border: none !important; box-shadow: none !important; }
    .custom-table th, .custom-table td { border: 1px solid #cbd5e1 !important; padding: .6rem !important; font-size: .8rem !important; }
}

.pb-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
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

.btn-print {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .6rem 1.25rem;
    background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: .835rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(13,59,94,.2);
    transition: opacity .18s;
    font-family: 'Inter', sans-serif;
}
.btn-print:hover { opacity: .9; }
.btn-print svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

/* Student Profile Card */
.profile-card {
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
.user-info { display: flex; align-items: center; gap: 1rem; }
.user-avatar-lg {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: rgba(255,255,255,.2);
    backdrop-filter: blur(4px);
    color: #fff;
    font-weight: 800;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid rgba(255,255,255,.3);
}
.user-meta h3 { font-size: 1.25rem; font-weight: 800; margin: 0 0 .25rem; }
.user-meta p { font-size: .83rem; color: rgba(255,255,255,.8); margin: 0; }

.stat-pill {
    background: rgba(255,255,255,.15);
    padding: .75rem 1.25rem;
    border-radius: 12px;
    text-align: center;
    min-width: 130px;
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

.btn-act {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .4rem .8rem;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: .78rem;
    font-weight: 600;
    color: #0d3b5e;
    text-decoration: none;
    cursor: pointer;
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

/* Modal Preview */
.modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15,23,42,.65);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
}
.modal-card {
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 900px;
    height: 85vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,.3);
}
.modal-head {
    padding: 1rem 1.5rem;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.modal-head h4 { margin: 0; font-size: 1rem; font-weight: 700; color: #0b1f36; }
.modal-close {
    background: none; border: none; font-size: 1.25rem; color: #64748b; cursor: pointer; padding: .2rem .5rem; border-radius: 6px;
}
.modal-close:hover { background: #e2e8f0; color: #1e293b; }
.modal-body { flex: 1; background: #0f172a; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 1rem; }
.modal-foot { padding: .85rem 1.5rem; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: .75rem; }
</style>
@endsection

@section('content')

{{-- PRINT HEADER (Only visible in Print mode) --}}
<div class="print-only" style="display:none;margin-bottom:1.5rem;text-align:center;border-bottom:2px solid #000;padding-bottom:1rem">
    <h2 style="font-size:1.5rem;font-weight:bold;margin:0">SIM-EKSIS</h2>
    <h3 style="font-size:1.1rem;margin:.25rem 0 .75rem">LAPORAN E-PORTOFOLIO PRESTASI SISWA</h3>
    <table style="width:100%;max-width:600px;margin:0 auto;text-align:left;font-size:.85rem">
        <tr>
            <td><strong>Nama Siswa:</strong> {{ $siswa->name }}</td>
            <td><strong>NIS:</strong> {{ $siswa->nis }}</td>
        </tr>
        <tr>
            <td><strong>Email:</strong> {{ $siswa->email }}</td>
            <td><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y') }}</td>
        </tr>
    </table>
</div>

{{-- TOPBAR BUTTONS --}}
<div class="pb-head no-print">
    <a href="{{ route('admin.portofolio.index') }}" class="btn-back">
        <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali ke Daftar Portofolio
    </a>
    @if(!$portofolio->isEmpty())
        <button onclick="window.print()" class="btn-print">
            <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Cetak Portofolio (PDF)
        </button>
    @endif
</div>

{{-- PROFILE BANNER --}}
<div class="profile-card no-print">
    <div class="user-info">
        <div class="user-avatar-lg">{{ strtoupper(substr($siswa->name, 0, 1)) }}</div>
        <div class="user-meta">
            <h3>{{ $siswa->name }}</h3>
            <p>NIS: {{ $siswa->nis }} • {{ $siswa->email }}</p>
        </div>
    </div>
    <div class="stat-pill">
        <div class="stat-pill-val">{{ $portofolio->count() }}</div>
        <div class="stat-pill-lbl">Prestasi Disetujui</div>
    </div>
</div>

{{-- TABLE CARD --}}
<div class="table-card">
    @if($portofolio->isEmpty())
        <div class="empty-state no-print">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
            <div style="font-weight:700;color:#64748b;margin-bottom:.2rem">Belum Ada Prestasi Tervalidasi</div>
            <div style="font-size:.82rem">Siswa ini belum memiliki sertifikat prestasi yang disetujui oleh Kesiswaan.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Kategori / Lomba</th>
                        <th>Tingkat Lomba</th>
                        <th style="text-align:center">Tahun</th>
                        <th>Validator</th>
                        <th style="text-align:center" class="no-print">Berkas &amp; Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($portofolio as $item)
                        @php
                            $ext = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
                            $isImg = in_array($ext, ['jpg','jpeg','png']);
                            $viewUrl = route('admin.sertifikat.view', $item);
                            $downloadUrl = route('admin.sertifikat.download', $item);
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight:700;color:#0b1f36;font-size:.88rem">{{ $item->kategori }}</div>
                            </td>
                            <td>
                                <span style="font-weight:600;color:#334155">{{ $item->tingkat_lomba }}</span>
                            </td>
                            <td style="text-align:center;font-weight:600;color:#64748b">
                                {{ $item->tahun }}
                            </td>
                            <td>
                                <span style="font-size:.82rem;color:#475569;font-weight:500">
                                    ✓ {{ $item->validator->name ?? 'Kesiswaan' }}
                                </span>
                            </td>
                            <td style="text-align:center" class="no-print">
                                <div style="display:flex;align-items:center;justify-content:center;gap:.4rem">
                                    <button type="button" class="btn-act" onclick="previewFile('{{ $viewUrl }}', '{{ $downloadUrl }}', '{{ $isImg ? 'img' : 'pdf' }}')">
                                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        Preview
                                    </button>
                                    <a href="{{ $downloadUrl }}" class="btn-act">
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

{{-- PRINT SIGNATURE (Only in Print Mode) --}}
<div class="print-only" style="display:none;margin-top:3rem">
    <div style="display:flex;justify-content:flex-end;text-align:center">
        <div>
            <p style="margin:0">Mengetahui,</p>
            <p style="margin:.25rem 0 4rem;font-weight:bold">Kepala Sekolah / Kesiswaan</p>
            <p style="margin:0;font-weight:bold;text-decoration:underline">{{ auth()->user()->name }}</p>
            <p style="margin:.2rem 0 0;font-size:.78rem;color:#64748b">Validator SIM-EKSIS</p>
        </div>
    </div>
</div>

{{-- MODAL PREVIEW --}}
<div id="pv-modal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-head">
            <h4>Preview Berkas Sertifikat</h4>
            <button class="modal-close" onclick="closePvModal()">&times;</button>
        </div>
        <div class="modal-body" id="pv-content">
            {{-- Dynamic content --}}
        </div>
        <div class="modal-foot">
            <a id="pv-dl-btn" href="#" class="btn-print" style="text-decoration:none">Unduh Berkas</a>
            <button type="button" class="btn-back" onclick="closePvModal()">Tutup</button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function previewFile(viewUrl, downloadUrl, type) {
    const modal = document.getElementById('pv-modal');
    const content = document.getElementById('pv-content');
    const dlBtn = document.getElementById('pv-dl-btn');

    dlBtn.href = downloadUrl;
    content.innerHTML = '<span style="color:#94a3b8;font-size:.85rem">Memuat berkas...</span>';

    if (type === 'pdf') {
        content.innerHTML = `<iframe src="${viewUrl}" style="width:100%;height:100%;border:none;border-radius:8px;background:#fff"></iframe>`;
    } else {
        content.innerHTML = `<img src="${viewUrl}" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px" alt="Sertifikat">`;
    }

    modal.style.display = 'flex';
}

function closePvModal() {
    const modal = document.getElementById('pv-modal');
    const content = document.getElementById('pv-content');
    content.innerHTML = '';
    modal.style.display = 'none';
}
</script>
@endsection
