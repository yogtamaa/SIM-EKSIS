<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIM-EKSIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *,*::before,*::after{box-sizing:border-box}
        body.siswa-body{margin:0;font-family:'Inter',sans-serif;background:#f1f5f9;display:flex;min-height:100vh}

        /* SIDEBAR */
        .sb{width:220px;min-height:100vh;background:linear-gradient(180deg,#0d3b5e 0%,#0f4c75 55%,#1a6b8a 100%);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100}
        .sb-brand{padding:1.75rem 1.5rem 1rem}
        .sb-name{font-size:1.75rem;font-weight:800;color:#fff;letter-spacing:-1px;line-height:1.1}
        .sb-sub{font-size:.68rem;color:rgba(255,255,255,.5);margin-top:.2rem;letter-spacing:.05em}
        .sb-div{height:1px;background:rgba(255,255,255,.12);margin:.6rem 1.25rem}
        .sb-nav{flex:1;padding:.5rem 0}
        .nav-i{display:flex;align-items:center;gap:.7rem;padding:.68rem 1.5rem;color:rgba(255,255,255,.6);text-decoration:none;font-size:.855rem;font-weight:500;transition:background .15s,color .15s;position:relative}
        .nav-i:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav-i.on{background:rgba(255,255,255,.13);color:#fff}
        .nav-i.on::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:#4dd9e4;border-radius:0 2px 2px 0}
        .nav-i svg{width:16px;height:16px;flex-shrink:0;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .sb-foot{padding:1rem 1.25rem}
        .util-l{display:flex;align-items:center;gap:.55rem;padding:.45rem .25rem;color:rgba(255,255,255,.48);font-size:.8rem;text-decoration:none;background:none;border:none;cursor:pointer;width:100%;text-align:left;transition:color .15s}
        .util-l:hover{color:rgba(255,255,255,.85)}
        .util-l svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

        /* MAIN */
        .main{margin-left:220px;flex:1;min-height:100vh;display:flex;flex-direction:column}

        /* TOPBAR */
        .topbar{display:flex;align-items:center;justify-content:space-between;padding:.85rem 2rem;background:#f1f5f9;gap:1rem}
        .topbar h1{font-size:1.05rem;font-weight:700;color:#1e293b;margin:0;white-space:nowrap}
        .tb-search-wrap{flex:1;max-width:380px;position:relative}
        .tb-search-wrap svg{position:absolute;left:12px;top:50%;transform:translateY(-50%);width:15px;height:15px;stroke:#94a3b8;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
        .tb-search{width:100%;padding:.52rem 1rem .52rem 2.3rem;border:1.5px solid #e2e8f0;border-radius:10px;font-size:.82rem;font-family:'Inter',sans-serif;color:#1e293b;background:#fff;outline:none;transition:border-color .2s,box-shadow .2s}
        .tb-search:focus{border-color:#1a6b8a;box-shadow:0 0 0 3px rgba(26,107,138,.1)}
        .tb-search::placeholder{color:#b0bec5}
        .tb-right{display:flex;align-items:center;gap:1rem}
        .tb-user-info{display:flex;flex-direction:column;align-items:flex-end;line-height:1.3}
        .tb-user-name{font-size:.82rem;font-weight:600;color:#1e293b}
        .tb-user-sub{font-size:.7rem;color:#64748b}
        .notif-btn{position:relative;background:none;border:none;cursor:pointer;padding:0;color:#475569;display:flex;align-items:center;text-decoration:none}
        .notif-btn svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .notif-dot{position:absolute;top:-4px;right:-4px;width:16px;height:16px;background:#ef4444;border-radius:50%;font-size:.6rem;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center}
        .avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.85rem;font-weight:700;cursor:pointer;flex-shrink:0;border:2px solid rgba(255,255,255,.8);box-shadow:0 2px 8px rgba(13,59,94,.25)}

        /* PAGE BODY */
        .page-body{flex:1;padding:0 2rem 2.5rem}
    </style>
    @yield('styles')
</head>
<body class="siswa-body">

<aside class="sb">
    <div class="sb-brand">
        <div class="sb-name">SIM-<br>EKSIS</div>
        <div class="sb-sub">Portal Siswa</div>
    </div>
    <div class="sb-div"></div>
    <nav class="sb-nav">
        <a href="{{ route('siswa.dashboard') }}" class="nav-i {{ request()->routeIs('siswa.dashboard') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Beranda
        </a>
        <a href="{{ route('siswa.pendaftaran.index') }}" class="nav-i {{ request()->routeIs('siswa.pendaftaran.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Ekstrakurikuler
        </a>
        <a href="{{ route('siswa.sertifikat.index') }}" class="nav-i {{ request()->routeIs('siswa.sertifikat.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Presensi &amp; Sertifikat
        </a>
        <a href="{{ route('siswa.portofolio.index') }}" class="nav-i {{ request()->routeIs('siswa.portofolio.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
            Portofolio
        </a>
        @php $notifCount = auth()->user()->notifikasi()->where('dibaca', false)->count(); @endphp
        <a href="{{ route('notifikasi.index') }}" class="nav-i {{ request()->routeIs('notifikasi.*') ? 'on' : '' }}" style="position:relative">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            Notifikasi
            @if($notifCount > 0)
                <span style="position:absolute;right:1rem;background:#ef4444;color:#fff;font-size:.58rem;font-weight:700;min-width:17px;height:17px;border-radius:99px;display:flex;align-items:center;justify-content:center;padding:0 4px">{{ $notifCount }}</span>
            @endif
        </a>
    </nav>
    <div class="sb-foot">
        <div style="display:flex;flex-direction:column;gap:.1rem">
            <a href="#" class="util-l" onclick="event.preventDefault();document.getElementById('bantuan-modal').style.display='flex'">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Bantuan
            </a>
            <form method="POST" action="{{ route('logout') }}" style="width:100%;margin:0">
                @csrf
                <button type="submit" class="util-l">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <h1>@yield('topbar_title', 'Selamat Datang!')</h1>
        {{-- Search Bar --}}
        @hasSection('topbar_search')
            @yield('topbar_search')
        @else
            <form method="GET" action="{{ route('siswa.pendaftaran.index') }}" class="tb-search-wrap" style="flex:1;max-width:380px;margin:0">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="q" class="tb-search" placeholder="Cari ekstrakurikuler..." value="{{ request('q') }}" autocomplete="off">
            </form>
        @endif
        <div class="tb-right">
            <a href="{{ route('notifikasi.index') }}" class="notif-btn">
                <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                @yield('notif_badge')
            </a>
            <div class="tb-user-info">
                <span class="tb-user-name">{{ auth()->user()->name }}</span>
                <span class="tb-user-sub">Siswa SIM-EKSIS</span>
            </div>
            <div class="avatar" title="{{ auth()->user()->name }}">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </header>
    <main class="page-body">
        @yield('content')
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInp = document.querySelector('.tb-search');
    if (!searchInp) return;

    searchInp.addEventListener('input', function () {
        const val = this.value.toLowerCase().trim();

        // 1. Table rows filter
        const trs = document.querySelectorAll('table tbody tr');
        trs.forEach(tr => {
            const txt = tr.textContent.toLowerCase();
            tr.style.display = txt.includes(val) ? '' : 'none';
        });

        // 2. Cards filter
        const cards = document.querySelectorAll('.ekskul-card, .bar-row, .card');
        cards.forEach(card => {
            const txt = card.textContent.toLowerCase();
            card.style.display = txt.includes(val) ? '' : 'none';
        });
    });
});
</script>

@yield('scripts')

{{-- ===== MODAL BANTUAN ===== --}}
<div id="bantuan-modal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:9999;align-items:center;justify-content:center;padding:1.5rem" onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:440px;box-shadow:0 24px 64px rgba(0,0,0,.18);overflow:hidden;font-family:'Inter',sans-serif">
        {{-- Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;background:linear-gradient(135deg,#0d3b5e,#1a6b8a)">
            <div style="display:flex;align-items:center;gap:.65rem">
                <div style="width:34px;height:34px;background:rgba(255,255,255,.15);border-radius:10px;display:flex;align-items:center;justify-content:center">
                    <svg viewBox="0 0 24 24" style="width:17px;height:17px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <div>
                    <div style="font-size:.9rem;font-weight:700;color:#fff">Pusat Bantuan</div>
                    <div style="font-size:.68rem;color:rgba(255,255,255,.65)">SIM-EKSIS Portal Siswa</div>
                </div>
            </div>
            <button onclick="document.getElementById('bantuan-modal').style.display='none'" style="background:rgba(255,255,255,.12);border:none;cursor:pointer;color:#fff;width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:1rem;transition:background .15s" onmouseover="this.style.background='rgba(255,255,255,.22)'" onmouseout="this.style.background='rgba(255,255,255,.12)'">&times;</button>
        </div>

        {{-- Body --}}
        <div style="padding:1.25rem 1.5rem;display:flex;flex-direction:column;gap:.85rem">

            {{-- Panduan Penggunaan --}}
            <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:12px;padding:1rem;display:flex;flex-direction:column;gap:.75rem">
                <div style="font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#0369a1;margin-bottom:.1rem">Panduan Singkat</div>

                @php
                    $panduanItems = [
                        ['icon' => 'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z|M9 22V12h6v10', 'title' => 'Beranda', 'desc' => 'Lihat ringkasan kehadiran, QR Code, dan ekskul aktif Anda.'],
                        ['icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2|circle cx="9" cy="7" r="4"|M23 21v-2a4 4 0 0 0-3-3.87|M16 3.13a4 4 0 0 1 0 7.75', 'title' => 'Ekstrakurikuler', 'desc' => 'Daftar ke ekskul (maks 2). Status pendaftaran bisa dipantau di sini.'],
                        ['icon' => 'M9 11l3 3L22 4|M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11', 'title' => 'Presensi & Sertifikat', 'desc' => 'Lihat riwayat kehadiran Anda serta upload sertifikat prestasi.'],
                        ['icon' => 'circle cx="12" cy="8" r="6"|M15.477 12.89L17 22l-5-3-5 3 1.523-9.11', 'title' => 'Portofolio', 'desc' => 'Upload sertifikat prestasi untuk divalidasi oleh Kesiswaan.'],
                        ['icon' => 'M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9|M13.73 21a2 2 0 0 1-3.46 0', 'title' => 'Notifikasi', 'desc' => 'Pantau semua pemberitahuan dari sistem secara real-time.'],
                    ];
                @endphp

                @foreach($panduanItems as $p)
                <div style="display:flex;gap:.65rem;align-items:flex-start">
                    <div style="width:30px;height:30px;border-radius:8px;background:#fff;border:1px solid #bae6fd;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:#0369a1;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="{{ explode('|', $p['icon'])[0] }}"/></svg>
                    </div>
                    <div>
                        <div style="font-size:.81rem;font-weight:600;color:#1e293b;margin-bottom:.1rem">{{ $p['title'] }}</div>
                        <div style="font-size:.74rem;color:#64748b;line-height:1.5">{{ $p['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Kontak --}}
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:.9rem 1rem">
                <div style="font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#64748b;margin-bottom:.6rem">Butuh Bantuan Lebih?</div>
                <div style="font-size:.8rem;color:#475569;line-height:1.6">
                    Hubungi <strong>Admin / Kesiswaan</strong> sekolah Anda untuk:
                    <ul style="margin:.45rem 0 0 1rem;padding:0;display:flex;flex-direction:column;gap:.25rem">
                        <li>Reset password akun</li>
                        <li>Permasalahan pendaftaran ekskul</li>
                        <li>Validasi sertifikat prestasi</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div style="padding:.85rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
            <span style="font-size:.72rem;color:#94a3b8">SIM-EKSIS v1.0</span>
            <button onclick="document.getElementById('bantuan-modal').style.display='none'" style="padding:.5rem 1.1rem;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);color:#fff;border:none;border-radius:9px;font-size:.82rem;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif">Tutup</button>
        </div>
    </div>
</div>
</body>
</html>
