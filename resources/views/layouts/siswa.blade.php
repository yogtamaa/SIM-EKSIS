<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Siswa') — SIM-EKSIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body.siswa-body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f7f9fc;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR ===== */
        .sb {
            width: 240px;
            min-height: 100vh;
            background: #0d3b53;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            color: #fff;
        }
        .sb-brand {
            padding: 2.2rem 1.75rem 1.25rem;
        }
        .sb-name {
            font-size: 2.1rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -1.2px;
            line-height: 1.05;
        }
        .sb-sub {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.55);
            margin-top: 0.35rem;
            font-weight: 500;
        }
        .sb-nav {
            flex: 1;
            padding: 1.5rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }
        .nav-i {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.2s ease;
        }
        .nav-i:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .nav-i.on {
            background: #194e6c;
            color: #fff;
            font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.1);
        }
        .nav-i svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sb-foot {
            padding: 1.25rem 1.25rem 1.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .util-l {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.75rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            background: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            text-align: left;
            transition: all 0.15s;
        }
        .util-l:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }
        .util-l svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ===== MAIN CONTAINER ===== */
        .main {
            margin-left: 240px;
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 2.25rem 1rem;
            background: transparent;
        }
        .topbar-greeting {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f2942;
            margin: 0;
            letter-spacing: -0.3px;
        }
        .tb-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        .tb-nav-link {
            font-size: 0.875rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.15s;
        }
        .tb-nav-link:hover {
            color: #0d3b53;
        }
        .notif-btn {
            position: relative;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: #475569;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: color 0.15s;
        }
        .notif-btn:hover { color: #0d3b53; }
        .notif-btn svg {
            width: 21px;
            height: 21px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .notif-dot {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid #f7f9fc;
        }
        .avatar-wrap {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            background: #0d3b53;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 0.95rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(13, 59, 83, 0.2);
            border: 2px solid #fff;
            cursor: pointer;
        }
        .avatar-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ===== PAGE BODY ===== */
        .page-body {
            flex: 1;
            padding: 0.5rem 2.25rem 2.5rem;
        }

        /* ===== MODAL BASE STYLES ===== */
        .modal-overlay-bg {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(3px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .modal-container-card {
            background: #fff;
            border-radius: 20px;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            animation: modalFadeIn 0.2s ease-out;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .modal-header-teal {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            background: #0d3b53;
            color: #fff;
        }
        .modal-header-teal h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff;
        }
        .modal-close-icon {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            cursor: pointer;
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            transition: background 0.15s;
        }
        .modal-close-icon:hover { background: rgba(255, 255, 255, 0.25); }
    </style>
    @yield('styles')
</head>
<body class="siswa-body">

<aside class="sb">
    <div class="sb-brand">
        <div class="sb-name">SIM-<br>EKSIS</div>
        <div class="sb-sub">Portal Siswa</div>
    </div>
    <nav class="sb-nav">
        <a href="{{ route('siswa.dashboard') }}" class="nav-i {{ request()->routeIs('siswa.dashboard') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            Dashboard
        </a>
        <a href="{{ route('siswa.pendaftaran.index') }}" class="nav-i {{ request()->routeIs('siswa.pendaftaran.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Ekstrakurikuler
        </a>
        <a href="{{ route('siswa.sertifikat.index') }}" class="nav-i {{ request()->routeIs('siswa.sertifikat.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 7h3v3H7z"/><path d="M14 7h3v3h-3z"/><path d="M7 14h3v3H7z"/><path d="M14 14h3v3h-3z"/></svg>
            Presensi
        </a>
        <a href="{{ route('siswa.portofolio.index') }}" class="nav-i {{ request()->routeIs('siswa.portofolio.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M12 15l-2 5l9-9l-9-9l2 5l-7 4z"/><circle cx="12" cy="12" r="9"/></svg>
            Prestasi
        </a>
    </nav>
    <div class="sb-foot">
        <button type="button" class="util-l" onclick="event.preventDefault();document.getElementById('bantuan-modal').style.display='flex'">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Bantuan
        </button>
        <form method="POST" action="{{ route('logout') }}" style="width:100%;margin:0">
            @csrf
            <button type="submit" class="util-l">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <h1 class="topbar-greeting">
            @yield('topbar_greeting', 'Selamat Datang, ' . (explode(' ', auth()->user()->name)[0] ?? auth()->user()->name) . '!')
        </h1>
        <div class="tb-right">
            <a href="javascript:void(0)" class="tb-nav-link" onclick="document.getElementById('akademik-modal').style.display='flex'">Akademik</a>
            <a href="javascript:void(0)" class="tb-nav-link" onclick="document.getElementById('kalender-modal').style.display='flex'">Kalender</a>
            @php $notifCount = auth()->user()->notifikasi()->where('dibaca', false)->count(); @endphp
            <a href="{{ route('notifikasi.index') }}" class="notif-btn" title="Notifikasi">
                <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                @if($notifCount > 0)
                    <span class="notif-dot"></span>
                @endif
            </a>
            <div class="avatar-wrap" title="{{ auth()->user()->name }}" onclick="document.getElementById('akademik-modal').style.display='flex'">
                <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
        </div>
    </header>
    <main class="page-body">
        @yield('content')
    </main>
</div>

@yield('scripts')

{{-- ===== MODAL AKADEMIK ===== --}}
<div id="akademik-modal" class="modal-overlay-bg" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-container-card" onclick="event.stopPropagation()">
        <div class="modal-header-teal">
            <div style="display:flex;align-items:center;gap:.6rem">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                <h3>Informasi Akademik & Ekskul</h3>
            </div>
            <button onclick="document.getElementById('akademik-modal').style.display='none'" class="modal-close-icon">&times;</button>
        </div>
        <div style="padding:1.5rem;display:flex;flex-direction:column;gap:1.1rem">
            {{-- Student Summary Box --}}
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:1.1rem;display:flex;align-items:center;gap:1rem">
                <div style="width:52px;height:52px;border-radius:50%;background:#0d3b53;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.3rem;font-weight:700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-size:1.05rem;font-weight:800;color:#0f2942">{{ auth()->user()->name }}</div>
                    <div style="font-size:.8rem;color:#25b8b8;font-weight:700">NIS: {{ auth()->user()->nis ?? '2223001' }} &bull; Siswa Aktif</div>
                    <div style="font-size:.75rem;color:#64748b">Tahun Ajaran 2025/2026</div>
                </div>
            </div>

            {{-- Academic & Extra Status Grid --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.85rem">
                <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:12px;padding:1rem">
                    <div style="font-size:.7rem;font-weight:800;color:#0369a1;text-transform:uppercase;letter-spacing:.05em">Batas Ekskul</div>
                    <div style="font-size:1.25rem;font-weight:800;color:#0f2942;margin-top:.2rem">Maksimal 2</div>
                    <div style="font-size:.72rem;color:#0284c7;margin-top:.15rem">Ketentuan SIM-EKSIS</div>
                </div>
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:1rem">
                    <div style="font-size:.7rem;font-weight:800;color:#15803d;text-transform:uppercase;letter-spacing:.05em">E-Portofolio</div>
                    <div style="font-size:1.25rem;font-weight:800;color:#0f2942;margin-top:.2rem">Terverifikasi</div>
                    <div style="font-size:.72rem;color:#16a34a;margin-top:.15rem">Validasi Kesiswaan</div>
                </div>
            </div>

            <div style="text-align:right;margin-top:.2rem">
                <a href="{{ route('siswa.portofolio.index') }}" style="display:inline-flex;align-items:center;gap:.4rem;padding:.65rem 1.25rem;background:#0d3b53;color:#fff;border-radius:10px;font-size:.82rem;font-weight:700;text-decoration:none">
                    Lihat E-Portofolio &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ===== MODAL KALENDER ===== --}}
<div id="kalender-modal" class="modal-overlay-bg" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-container-card" style="max-width:580px" onclick="event.stopPropagation()">
        <div class="modal-header-teal">
            <div style="display:flex;align-items:center;gap:.6rem">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <h3>Kalender Kegiatan Ekstrakurikuler</h3>
            </div>
            <button onclick="document.getElementById('kalender-modal').style.display='none'" class="modal-close-icon">&times;</button>
        </div>
        <div style="padding:1.5rem">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.1rem">
                <div style="font-size:1rem;font-weight:800;color:#0f2942">Agustus 2026</div>
                <div style="font-size:.78rem;font-weight:700;color:#25b8b8;background:#e0f2fe;padding:.25rem .75rem;border-radius:99px">Semester Ganjil</div>
            </div>

            {{-- Calendar Grid --}}
            <div style="display:grid;grid-template-columns:repeat(7, 1fr);gap:6px;text-align:center;font-size:.75rem;margin-bottom:1.25rem">
                <div style="font-weight:800;color:#94a3b8;padding-bottom:4px">MIN</div>
                <div style="font-weight:800;color:#94a3b8;padding-bottom:4px">SEN</div>
                <div style="font-weight:800;color:#94a3b8;padding-bottom:4px">SEL</div>
                <div style="font-weight:800;color:#94a3b8;padding-bottom:4px">RAB</div>
                <div style="font-weight:800;color:#94a3b8;padding-bottom:4px">KAM</div>
                <div style="font-weight:800;color:#94a3b8;padding-bottom:4px">JUM</div>
                <div style="font-weight:800;color:#94a3b8;padding-bottom:4px">SAB</div>

                @for($d=1; $d<=31; $d++)
                    @php 
                        $isEvent = in_array($d, [26, 28]); 
                        $isToday = ($d == 18);
                    @endphp
                    <div style="padding:.55rem .2rem;border-radius:10px;font-weight:700;position:relative;
                        {{ $isToday ? 'background:#0d3b53;color:#fff;' : ($isEvent ? 'background:#e0f2fe;color:#0284c7;border:1.5px solid #38bdf8;' : 'background:#f8fafc;color:#475569;') }}">
                        {{ $d }}
                        @if($isEvent)
                            <span style="position:absolute;bottom:3px;left:50%;transform:translateX(-50%);width:4px;height:4px;background:#0284c7;border-radius:50%"></span>
                        @endif
                    </div>
                @endfor
            </div>

            {{-- Agenda Highlights --}}
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:1rem;display:flex;flex-direction:column;gap:.6rem">
                <div style="font-size:.72rem;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Agenda Bulan Ini</div>
                <div style="display:flex;align-items:center;gap:.75rem">
                    <div style="font-size:.78rem;font-weight:800;color:#0284c7;background:#e0f2fe;padding:.2rem .5rem;border-radius:6px">26 AGS</div>
                    <div style="font-size:.82rem;font-weight:700;color:#0f2942">Pertemuan Rutin Pramuka (15:00 - 17:00)</div>
                </div>
                <div style="display:flex;align-items:center;gap:.75rem">
                    <div style="font-size:.78rem;font-weight:800;color:#0284c7;background:#e0f2fe;padding:.2rem .5rem;border-radius:6px">28 AGS</div>
                    <div style="font-size:.82rem;font-weight:700;color:#0f2942">Workshop Robotika (14:30 - 16:30)</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== MODAL BANTUAN ===== --}}
<div id="bantuan-modal" class="modal-overlay-bg" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-container-card" onclick="event.stopPropagation()">
        <div class="modal-header-teal">
            <div style="display:flex;align-items:center;gap:.65rem">
                <div style="width:32px;height:32px;background:rgba(255,255,255,.15);border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <div>
                    <h3 style="font-size:.95rem">Pusat Bantuan</h3>
                    <div style="font-size:.68rem;color:rgba(255,255,255,.65)">SIM-EKSIS Portal Siswa</div>
                </div>
            </div>
            <button onclick="document.getElementById('bantuan-modal').style.display='none'" class="modal-close-icon">&times;</button>
        </div>
        <div style="padding:1.25rem 1.5rem;display:flex;flex-direction:column;gap:.85rem">
            <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:12px;padding:1rem;display:flex;flex-direction:column;gap:.75rem">
                <div style="font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#0369a1">Panduan Singkat</div>
                <div style="font-size:.8rem;color:#334155;line-height:1.5">
                    - <strong>Dashboard</strong>: Lihat ringkasan profil, QR Presensi, persentase kehadiran & prestasi.<br>
                    - <strong>Ekstrakurikuler</strong>: Daftar ekskul baru (maksimal 2).<br>
                    - <strong>Presensi & Sertifikat</strong>: Pantau presensi dan unggah sertifikat prestasi.<br>
                    - <strong>Portofolio</strong>: Unduh E-Portofolio resmi Anda.
                </div>
            </div>
        </div>
        <div style="padding:.85rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
            <span style="font-size:.72rem;color:#94a3b8">SIM-EKSIS v1.0</span>
            <button onclick="document.getElementById('bantuan-modal').style.display='none'" style="padding:.5rem 1.1rem;background:#0d3b53;color:#fff;border:none;border-radius:9px;font-size:.82rem;font-weight:600;cursor:pointer">Tutup</button>
        </div>
    </div>
</div>

</body>
</html>
