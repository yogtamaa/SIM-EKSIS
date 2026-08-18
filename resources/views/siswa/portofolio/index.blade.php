@extends('layouts.siswa')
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
        $issuedDate = ($item->updated_at instanceof \Carbon\Carbon) 
            ? $item->updated_at->translatedFormat('M Y') 
            : $item->tahun;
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
            </div>
            <div class="porto-cert-info">
                <div class="porto-cert-title">Sertifikat Tingkat {{ ucfirst($item->tingkat_lomba) }}</div>
                <div class="porto-cert-sub">Tervalidasi resmi untuk {{ $item->kategori }}</div>
            </div>
        </div>

        <hr class="porto-divider">
    </div>
    @empty
    <div class="empty-porto">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
        <h3>Belum ada prestasi tervalidasi</h3>
        <p>Sertifikat yang telah disetujui (ACC) Kesiswaan akan otomatis masuk ke halaman ini.<br>
           <a href="{{ route('siswa.sertifikat.index') }}">Cek status &amp; upload di menu Presensi &amp; Sertifikat →</a></p>
    </div>
    @endforelse
</div>

{{-- ===== PREVIEW MODAL ===== --}}
<div id="preview-modal" style="display:none" class="preview-overlay" onclick="if(event.target===this)closePreview()">
    <div class="preview-box">
        <div class="preview-head">
            <h3 id="preview-title" style="font-size:.95rem;font-weight:700;color:#1e293b;margin:0">Preview File Sertifikat</h3>
            <button class="modal-close-btn" onclick="closePreview()">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="preview-body" id="preview-body">
            <!-- Dynamic PDF or Image preview -->
        </div>
        <div class="preview-foot">
            <button type="button" class="btn-close" onclick="closePreview()">Tutup</button>
            <a id="preview-download-btn" href="#" download class="btn-dl" style="text-decoration:none">Unduh File</a>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openPreview(viewUrl, dlUrl, type, title) {
    document.getElementById('preview-title').textContent = title || 'Preview File Sertifikat';
    document.getElementById('preview-download-btn').href = dlUrl;
    const container = document.getElementById('preview-body');
    if (type === 'image') {
        container.innerHTML = `<img src="${viewUrl}" alt="Sertifikat" style="max-width:100%;max-height:70vh;object-fit:contain;margin:auto;display:block;border-radius:8px;">`;
    } else {
        container.innerHTML = `<iframe src="${viewUrl}" style="width:100%;height:70vh;border:none;border-radius:8px;"></iframe>`;
    }
    document.getElementById('preview-modal').style.display = 'flex';
}

function closePreview() {
    document.getElementById('preview-modal').style.display = 'none';
    document.getElementById('preview-body').innerHTML = '';
}
</script>
@endsection
