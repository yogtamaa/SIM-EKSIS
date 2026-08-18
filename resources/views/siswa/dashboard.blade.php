@extends('layouts.siswa')
@section('title', 'Dashboard Siswa')

@section('styles')
<style>
    .dash-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        max-width: 1280px;
        margin: 0 auto;
    }

    /* ===== ROW 1: TOP 3 CARDS ===== */
    .top-cards-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1.5rem;
    }

    .card-profile {
        background: #ffffff;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        border: 1px solid #f1f5f9;
    }
    .badge-status {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        background: #fff7ed;
        color: #d97706;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.3rem 0.75rem;
        border-radius: 99px;
        border: 1px solid #fef3c7;
    }
    .avatar-large {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        object-fit: cover;
        margin-top: 0.5rem;
        margin-bottom: 0.85rem;
        border: 3px solid #f8fafc;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        background: linear-gradient(135deg, #0d3b53, #194e6c);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        font-weight: 700;
    }
    .profile-name {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f2942;
        margin: 0;
        line-height: 1.2;
    }
    .profile-class {
        font-size: 0.85rem;
        font-weight: 700;
        color: #25b8b8;
        margin-top: 0.2rem;
    }
    .profile-nis {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
        margin-top: 0.15rem;
    }
    .profile-stats {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        width: 100%;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }
    .stat-box {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .stat-label {
        font-size: 0.72rem;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 0.2rem;
    }
    .stat-val {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f2942;
    }

    /* CARD 2: QR DIGITAL */
    .card-qr {
        background: #0d3b53;
        border-radius: 20px;
        padding: 1.5rem;
        color: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        box-shadow: 0 6px 24px rgba(13, 59, 83, 0.25);
    }
    .qr-title-lbl {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.7);
        text-transform: uppercase;
        margin-bottom: 1.1rem;
    }
    .qr-box-inner {
        background: #fff;
        padding: 1rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    }
    .qr-box-inner img, .qr-box-inner svg {
        width: 140px;
        height: 140px;
        display: block;
    }
    .qr-btn-group {
        display: flex;
        gap: 0.75rem;
        width: 100%;
        margin-top: 1.25rem;
    }
    .qr-btn-item {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.6rem 0.5rem;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
    }
    .qr-btn-item:hover {
        background: rgba(255, 255, 255, 0.22);
    }
    .qr-btn-item svg {
        width: 15px;
        height: 15px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* CARD 3: TINGKAT KEHADIRAN */
    .card-presence {
        background: #ffffff;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        border: 1px solid #f1f5f9;
    }
    .presence-lbl {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 1rem;
    }
    .donut-chart-wrap {
        position: relative;
        width: 140px;
        height: 140px;
        margin: 0.25rem 0 1rem;
    }
    .donut-chart-wrap svg {
        transform: rotate(-90deg);
        width: 140px;
        height: 140px;
    }
    .donut-bg {
        fill: none;
        stroke: #e2e8f0;
        stroke-width: 10;
    }
    .donut-fg {
        fill: none;
        stroke: #25b8b8;
        stroke-width: 10;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.6s ease;
    }
    .donut-center-text {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .donut-pct {
        font-size: 1.9rem;
        font-weight: 800;
        color: #0f2942;
        line-height: 1;
    }
    .donut-pct span {
        font-size: 1rem;
        font-weight: 700;
    }
    .donut-sublbl {
        font-size: 0.65rem;
        font-weight: 800;
        color: #25b8b8;
        letter-spacing: 0.05em;
        margin-top: 0.25rem;
    }
    .presence-updated {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: auto;
    }

    /* ===== MIDDLE & BOTTOM GRID ===== */
    .main-grid-layout {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 1.5rem;
    }

    .card-section {
        background: #ffffff;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
    }
    .section-head-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.1rem;
    }
    .section-head-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f2942;
    }
    .section-head-title svg {
        width: 18px;
        height: 18px;
        stroke: #25b8b8;
        fill: none;
        stroke-width: 2;
    }
    .section-head-link {
        font-size: 0.72rem;
        font-weight: 800;
        color: #25b8b8;
        text-decoration: none;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        transition: opacity 0.15s;
    }
    .section-head-link:hover { opacity: 0.8; }

    /* EKSKUL LIST ITEM */
    .ekskul-mini-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .ekskul-mini-card {
        background: #f8fafc;
        border-radius: 14px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        border: 1px solid #f1f5f9;
    }
    .ekskul-mini-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #0d3b53;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ekskul-mini-icon svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
    }
    .ekskul-mini-name {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f2942;
    }
    .ekskul-mini-role {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.1rem;
    }
    .status-dot-green {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #10b981;
        margin-left: auto;
        flex-shrink: 0;
    }

    /* PRESTASI CARDS GRID */
    .prestasi-grid-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }
    .prestasi-card-item {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.25rem;
        display: flex;
        gap: 1rem;
        border: 1px solid #f1f5f9;
    }
    .prestasi-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #bae6fd;
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .prestasi-icon-box svg {
        width: 22px;
        height: 22px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
    }
    .prestasi-badge-tag {
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: #0284c7;
        text-transform: uppercase;
    }
    .prestasi-title-txt {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f2942;
        margin-top: 0.2rem;
        line-height: 1.25;
    }
    .prestasi-sub-txt {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    /* JADWAL & PENGUMUMAN GRID */
    .bottom-split-grid {
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: 1.25rem;
        margin-top: 1.5rem;
    }

    .jadwal-lbl-head {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 1rem;
    }
    .jadwal-list-box {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .jadwal-item-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .jadwal-item-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .date-box-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 48px;
        background: #f1f5f9;
        border-radius: 10px;
        flex-shrink: 0;
    }
    .date-box-day {
        font-size: 0.65rem;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .date-box-num {
        font-size: 1rem;
        font-weight: 800;
        color: #0f2942;
        line-height: 1;
    }
    .jadwal-info-col {
        flex: 1;
    }
    .jadwal-title-name {
        font-size: 0.875rem;
        font-weight: 700;
        color: #0f2942;
    }
    .jadwal-meta-time {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.15rem;
    }
    .jadwal-arrow-icon {
        color: #94a3b8;
    }

    /* PENGUMUMAN BOX */
    .pengumuman-box-cyan {
        background: #e0f2fe;
        border-radius: 20px;
        padding: 1.35rem 1.5rem;
        display: flex;
        flex-direction: column;
    }
    .pg-tag-lbl {
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #0284c7;
        text-transform: uppercase;
        margin-bottom: 0.6rem;
    }
    .pg-head-title {
        font-size: 1rem;
        font-weight: 800;
        color: #0f2942;
        margin-bottom: 0.4rem;
    }
    .pg-desc-body {
        font-size: 0.78rem;
        color: #334155;
        line-height: 1.5;
        margin-bottom: 1.25rem;
    }
    .pg-action-link {
        margin-top: auto;
        font-size: 0.75rem;
        font-weight: 800;
        color: #0284c7;
        text-decoration: none;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    @media (max-width: 1024px) {
        .top-cards-grid { grid-template-columns: 1fr; }
        .main-grid-layout { grid-template-columns: 1fr; }
        .bottom-split-grid { grid-template-columns: 1fr; }
        .prestasi-grid-row { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="dash-container">

    {{-- ===== ROW 1: 3 TOP CARDS ===== --}}
    <div class="top-cards-grid">

        {{-- CARD 1: PROFILE --}}
        <div class="card-profile">
            <span class="badge-status">Masa Percobaan</span>
            <div class="avatar-large">
                @if($siswa->foto ?? false)
                    <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->name }}" class="avatar-large" style="margin:0;">
                @else
                    {{ strtoupper(substr($siswa->name, 0, 1)) }}
                @endif
            </div>
            <h2 class="profile-name">{{ $siswa->name }}</h2>
            <div class="profile-class">{{ $siswa->kelas ?? 'XI-IPA 1' }}</div>
            <div class="profile-nis">NIS: {{ $siswa->nis ?? '2223001' }}</div>

            <div class="profile-stats">
                <div class="stat-box">
                    <span class="stat-label">Absensi</span>
                    <span class="stat-val">{{ $persenKehadiran }}%</span>
                </div>
                <div class="stat-box">
                    <span class="stat-label">Poin</span>
                    <span class="stat-val">{{ $poin }}</span>
                </div>
                <div class="stat-box">
                    <span class="stat-label">Level</span>
                    <span class="stat-val" style="color:#25b8b8">{{ $level }}</span>
                </div>
            </div>
        </div>

        {{-- CARD 2: QR PRESENSI DIGITAL --}}
        <div class="card-qr">
            <div class="qr-title-lbl">QR PRESENSI DIGITAL</div>
            <div class="qr-box-inner">
                @if($qrCodeSvg)
                    <img src="{{ $qrCodeSvg }}" alt="QR Presensi">
                @else
                    <svg viewBox="0 0 24 24" width="100" height="100" fill="none" stroke="#0d3b53" stroke-width="1.5">
                        <rect x="3" y="3" width="5" height="5" rx="1"/><rect x="16" y="3" width="5" height="5" rx="1"/><rect x="3" y="16" width="5" height="5" rx="1"/>
                        <rect x="10" y="3" width="2" height="2"/><rect x="3" y="10" width="2" height="2"/><rect x="10" y="10" width="2" height="2"/>
                    </svg>
                @endif
            </div>
            <div class="qr-btn-group">
                <a href="{{ $qrCodeSvg }}" download="qr-presensi-{{ $siswa->nis }}.png" class="qr-btn-item">
                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Unduh
                </a>
                <button onclick="window.print()" class="qr-btn-item">
                    <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        {{-- CARD 3: TINGKAT KEHADIRAN --}}
        <div class="card-presence">
            <div class="presence-lbl">TINGKAT KEHADIRAN</div>
            <div class="donut-chart-wrap">
                <svg viewBox="0 0 120 120">
                    <circle class="donut-bg" cx="60" cy="60" r="{{ $r }}"/>
                    <circle class="donut-fg" cx="60" cy="60" r="{{ $r }}"
                        stroke-dasharray="{{ $circ }}"
                        stroke-dashoffset="{{ $offset }}"/>
                </svg>
                <div class="donut-center-text">
                    <div class="donut-pct">{{ $persenKehadiran }}<span>%</span></div>
                    <div class="donut-sublbl">{{ $label }}</div>
                </div>
            </div>
            <div class="presence-updated">Terakhir diperbarui: {{ now()->isoFormat('D MMM Y') }}</div>
        </div>

    </div>

    {{-- ===== ROW 2 & 3: MAIN GRID LAYOUT ===== --}}
    <div class="main-grid-layout">

        {{-- LEFT COL: EKSTRAKURIKULER AKTIF --}}
        <div class="card-section" style="display:flex;flex-direction:column;">
            <div class="section-head-row">
                <div class="section-head-title">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    EKSTRAKURIKULER AKTIF
                </div>
            </div>

            <div class="ekskul-mini-list">
                @forelse($anggotaAktif as $index => $anggota)
                    <div class="ekskul-mini-card">
                        <div class="ekskul-mini-icon" style="{{ $index % 2 == 1 ? 'background:#38bdf8' : '' }}">
                            @if($index % 2 == 1)
                                <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"/></svg>
                            @else
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                            @endif
                        </div>
                        <div>
                            <div class="ekskul-mini-name">{{ $anggota->ekstrakurikuler->nama }}</div>
                            <div class="ekskul-mini-role">{{ $index == 0 ? 'Ketua Regu' : 'Anggota Aktif' }}</div>
                        </div>
                        <div class="status-dot-green"></div>
                    </div>
                @empty
                    {{-- Default Mockup Fallback Cards if not registered yet --}}
                    <div class="ekskul-mini-card">
                        <div class="ekskul-mini-icon">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                        </div>
                        <div>
                            <div class="ekskul-mini-name">Pramuka</div>
                            <div class="ekskul-mini-role">Ketua Regu</div>
                        </div>
                        <div class="status-dot-green"></div>
                    </div>
                    <div class="ekskul-mini-card">
                        <div class="ekskul-mini-icon" style="background:#38bdf8;">
                            <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"/></svg>
                        </div>
                        <div>
                            <div class="ekskul-mini-name">Robotika</div>
                            <div class="ekskul-mini-role">Anggota Aktif</div>
                        </div>
                        <div class="status-dot-green"></div>
                    </div>
                @endforelse
            </div>

            <div style="text-align:center; margin-top:auto; padding-top:1.5rem;">
                <a href="{{ route('siswa.pendaftaran.index') }}" class="section-head-link" style="justify-content:center;">LIHAT SEMUA</a>
            </div>
        </div>

        {{-- RIGHT COL: PRESTASI TERKINI + JADWAL & PENGUMUMAN --}}
        <div>
            {{-- PRESTASI TERKINI --}}
            <div class="card-section">
                <div class="section-head-row">
                    <span class="section-head-title" style="font-size:1.1rem;">Prestasi Terkini</span>
                    <a href="{{ route('siswa.portofolio.index') }}" class="section-head-link">
                        LIHAT SEMUA &rarr;
                    </a>
                </div>

                <div class="prestasi-grid-row">
                    @forelse($prestasiTerkini as $index => $p)
                        <div class="prestasi-card-item">
                            <div class="prestasi-icon-box">
                                <svg viewBox="0 0 24 24"><path d="M12 15l-2 5l9-9l-9-9l2 5l-7 4z"/><circle cx="12" cy="12" r="9"/></svg>
                            </div>
                            <div>
                                <div class="prestasi-badge-tag">{{ strtoupper($p->tingkat_lomba) }}</div>
                                <div class="prestasi-title-txt">{{ $p->kategori }}</div>
                                <div class="prestasi-sub-txt">Tahun {{ $p->tahun }}</div>
                            </div>
                        </div>
                    @empty
                        {{-- Mockup Fallback Cards --}}
                        <div class="prestasi-card-item">
                            <div class="prestasi-icon-box">
                                <svg viewBox="0 0 24 24"><path d="M12 15l-2 5l9-9l-9-9l2 5l-7 4z"/><circle cx="12" cy="12" r="9"/></svg>
                            </div>
                            <div>
                                <div class="prestasi-badge-tag">JUARA 1</div>
                                <div class="prestasi-title-txt">Robotika Nasional 2023</div>
                                <div class="prestasi-sub-txt">Kategori Inovasi Maritim</div>
                            </div>
                        </div>
                        <div class="prestasi-card-item">
                            <div class="prestasi-icon-box">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                            </div>
                            <div>
                                <div class="prestasi-badge-tag">FINALIS</div>
                                <div class="prestasi-title-txt">Olimpiade Fisika Provinsi</div>
                                <div class="prestasi-sub-txt">Sertifikasi Grade A+</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- BOTTOM SPLIT: JADWAL & PENGUMUMAN --}}
            <div class="bottom-split-grid">
                {{-- JADWAL MINGGU INI --}}
                <div class="card-section">
                    <div class="jadwal-lbl-head">JADWAL MINGGU INI</div>
                    <div class="jadwal-list-box">
                        @forelse($jadwalMingguIni as $j)
                            <div class="jadwal-item-row">
                                <div class="date-box-col">
                                    <div class="date-box-day">{{ $j->tanggal->isoFormat('ddd') }}</div>
                                    <div class="date-box-num">{{ $j->tanggal->format('d') }}</div>
                                </div>
                                <div class="jadwal-info-col">
                                    <div class="jadwal-title-name">{{ $j->nama_kegiatan }}</div>
                                    <div class="jadwal-meta-time">
                                        @if($j->jam){{ is_string($j->jam) ? $j->jam : $j->jam->format('H:i') }} &bull; @endif{{ $j->ekstrakurikuler->lokasi ?? $j->ekstrakurikuler->nama }}
                                    </div>
                                </div>
                                <div class="jadwal-arrow-icon">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                                </div>
                            </div>
                        @empty
                            {{-- Mockup Fallback Items --}}
                            <div class="jadwal-item-row">
                                <div class="date-box-col">
                                    <div class="date-box-day">SEL</div>
                                    <div class="date-box-num">26</div>
                                </div>
                                <div class="jadwal-info-col">
                                    <div class="jadwal-title-name">Pertemuan Rutin Pramuka</div>
                                    <div class="jadwal-meta-time">15:00 - 17:00 &bull; Lapangan Utama</div>
                                </div>
                                <div class="jadwal-arrow-icon">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                                </div>
                            </div>
                            <div class="jadwal-item-row">
                                <div class="date-box-col">
                                    <div class="date-box-day">KAM</div>
                                    <div class="date-box-num">28</div>
                                </div>
                                <div class="jadwal-info-col">
                                    <div class="jadwal-title-name">Workshop Robotika</div>
                                    <div class="jadwal-meta-time">14:30 - 16:30 &bull; Lab Komputer 2</div>
                                </div>
                                <div class="jadwal-arrow-icon">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- PENGUMUMAN --}}
                <div class="pengumuman-box-cyan">
                    <div class="pg-tag-lbl">PENGUMUMAN</div>
                    <div class="pg-head-title">Pendaftaran LDKS 2023</div>
                    <div class="pg-desc-body">
                        Dibuka bagi seluruh anggota ekskul yang ingin masuk ke jajaran pengurus inti.
                    </div>
                    <a href="{{ route('siswa.pendaftaran.index') }}" class="pg-action-link">
                        PELAJARI &#x2197;
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
