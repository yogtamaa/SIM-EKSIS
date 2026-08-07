<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIM-EKSIS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *,*::before,*::after{box-sizing:border-box}
        body.admin-body{margin:0;font-family:'Inter',sans-serif;background:#f1f5f9;display:flex;min-height:100vh}

        /* ── SIDEBAR (Warna Diselaraskan dengan Pembina) ── */
        .sb{width:230px;min-height:100vh;background:linear-gradient(180deg,#0d3b5e 0%,#0f4c75 60%,#1a6b8a 100%);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100}
        .sb-brand{padding:1.4rem 1.25rem .85rem;display:flex;align-items:center;gap:.75rem}
        .sb-brand-icon{width:42px;height:42px;background:rgba(255,255,255,.15);border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .sb-brand-icon svg{width:23px;height:23px;fill:#fff}
        .sb-name{font-size:1rem;font-weight:800;color:#fff;letter-spacing:-.3px;line-height:1.15}
        .sb-sub{font-size:.65rem;color:rgba(255,255,255,.45);margin-top:.1rem}
        .sb-div{height:1px;background:rgba(255,255,255,.12);margin:.35rem 1.25rem .5rem}
        .sb-nav{flex:1;padding:.25rem 0}
        .nav-i{display:flex;align-items:center;gap:.7rem;padding:.68rem 1.5rem;color:rgba(255,255,255,.58);text-decoration:none;font-size:.84rem;font-weight:500;transition:background .15s,color .15s;position:relative}
        .nav-i:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav-i.on{background:rgba(255,255,255,.13);color:#fff;font-weight:600}
        .nav-i.on::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:#4dd9e4;border-radius:0 2px 2px 0}
        .nav-i svg{width:16px;height:16px;flex-shrink:0;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .nav-badge{position:absolute;right:1.1rem;background:#ef4444;color:#fff;font-size:.56rem;font-weight:700;min-width:17px;height:17px;border-radius:99px;display:flex;align-items:center;justify-content:center;padding:0 4px}
        .sb-foot{padding:.85rem 1.25rem 1.1rem}
        .util-l{display:flex;align-items:center;gap:.55rem;padding:.38rem .15rem;color:rgba(255,255,255,.42);font-size:.79rem;text-decoration:none;background:none;border:none;cursor:pointer;width:100%;text-align:left;transition:color .15s;font-family:'Inter',sans-serif}
        .util-l:hover{color:rgba(255,255,255,.82)}
        .util-l svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

        /* ── MAIN ── */
        .main{margin-left:230px;flex:1;min-height:100vh;display:flex;flex-direction:column}

        /* ── TOPBAR ── */
        .topbar{display:flex;align-items:center;justify-content:space-between;padding:.85rem 2rem;background:#f1f5f9;gap:1rem;position:sticky;top:0;z-index:50}
        .topbar h1{font-size:1.05rem;font-weight:700;color:#1e293b;margin:0;white-space:nowrap}
        .tb-search-wrap{flex:1;max-width:340px;position:relative}
        .tb-search-wrap svg{position:absolute;left:12px;top:50%;transform:translateY(-50%);width:15px;height:15px;stroke:#94a3b8;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
        .tb-search{width:100%;padding:.52rem 1rem .52rem 2.3rem;border:1.5px solid #e2e8f0;border-radius:10px;font-size:.82rem;font-family:'Inter',sans-serif;color:#1e293b;background:#fff;outline:none;transition:border-color .2s}
        .tb-search:focus{border-color:#1a6b8a;box-shadow:0 0 0 3px rgba(26,107,138,.1)}
        .tb-search::placeholder{color:#b0bec5}
        .tb-right{display:flex;align-items:center;gap:.85rem}
        .tb-notif{position:relative;color:#475569;display:flex;align-items:center;text-decoration:none}
        .tb-notif svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .tb-notif-dot{position:absolute;top:-4px;right:-4px;width:16px;height:16px;background:#ef4444;border-radius:50%;font-size:.58rem;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center}
        .tb-user-name{font-size:.82rem;font-weight:600;color:#1e293b}
        .tb-user-sub{font-size:.67rem;color:#64748b;text-transform:uppercase;letter-spacing:.04em}
        .avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.875rem;font-weight:700;flex-shrink:0;border:2px solid rgba(255,255,255,.8);box-shadow:0 2px 8px rgba(13,59,94,.22)}

        /* ── PAGE BODY ── */
        .page-body{flex:1;padding:0 2rem 2.5rem}
    </style>
    @yield('styles')
</head>
<body class="admin-body">

{{-- SIDEBAR --}}
<aside class="sb">
    <div class="sb-brand">
        <div class="sb-brand-icon">
            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm7 13.18V13l-7 3.82L5 13v3.18L12 20l7-3.82z"/></svg>
        </div>
        <div>
            <div class="sb-name">SIM-EKSIS</div>
            <div class="sb-sub">Admin Kesiswaan</div>
        </div>
    </div>

    <div class="sb-div"></div>

    <nav class="sb-nav">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-i {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            Dashboard
        </a>

        <a href="{{ route('admin.ekstrakurikuler.index') }}"
           class="nav-i {{ request()->routeIs('admin.ekstrakurikuler.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Kelola Ekskul
        </a>

        <a href="{{ route('admin.sertifikat.index') }}"
           class="nav-i {{ request()->routeIs('admin.sertifikat.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
            Validasi Sertifikat
            @php $pendingSert = \App\Models\Sertifikat::where('status','pending')->count(); @endphp
            @if($pendingSert > 0)
                <span class="nav-badge">{{ $pendingSert }}</span>
            @endif
        </a>

        <a href="{{ route('admin.portofolio.index') }}"
           class="nav-i {{ request()->routeIs('admin.portofolio.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            Portofolio
        </a>

        <a href="{{ route('notifikasi.index') }}"
           class="nav-i {{ request()->routeIs('notifikasi.*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            Notifikasi
            @php $unreadN = \App\Models\Notifikasi::where('user_id', auth()->id())->where('dibaca', false)->count(); @endphp
            @if($unreadN > 0)
                <span class="nav-badge">{{ $unreadN }}</span>
            @endif
        </a>
    </nav>

    <div class="sb-foot">
        <a href="#" class="util-l"
           onclick="event.preventDefault();document.getElementById('bantuan-modal-a').style.display='flex'">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Bantuan
        </a>
        <form method="POST" action="{{ route('logout') }}" style="width:100%;margin:0">
            @csrf
            <button type="submit" class="util-l">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="main">
    <header class="topbar">
        <h1>@yield('topbar_title', 'Dashboard Admin')</h1>
        <form method="GET" action="{{ url()->current() }}" class="tb-search-wrap">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="q" class="tb-search" placeholder="Cari siswa, ekskul, atau kegiatan..." value="{{ request('q') }}" autocomplete="off">
        </form>
        <div class="tb-right">
            <a href="{{ route('notifikasi.index') }}" class="tb-notif">
                <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                @php $unreadTop = \App\Models\Notifikasi::where('user_id', auth()->id())->where('dibaca', false)->count(); @endphp
                @if($unreadTop > 0)<span class="tb-notif-dot">{{ $unreadTop }}</span>@endif
            </a>
            <div class="tb-user">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="tb-user-name">{{ auth()->user()->name }}</div>
                    <div class="tb-user-sub">Admin Kesiswaan</div>
                </div>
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
        const cards = document.querySelectorAll('.ekskul-card, .bar-row');
        cards.forEach(card => {
            const txt = card.textContent.toLowerCase();
            card.style.display = txt.includes(val) ? '' : 'none';
        });
    });
});
</script>

@yield('scripts')

{{-- BANTUAN MODAL --}}
<div id="bantuan-modal-a"
     style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:9999;align-items:center;justify-content:center;padding:1.5rem"
     onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:420px;box-shadow:0 24px 64px rgba(0,0,0,.18);overflow:hidden;font-family:'Inter',sans-serif">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;background:linear-gradient(135deg,#0d3b5e,#1a6b8a)">
            <div style="font-size:.9rem;font-weight:700;color:#fff">Pusat Bantuan Admin</div>
            <button onclick="document.getElementById('bantuan-modal-a').style.display='none'"
                    style="background:rgba(255,255,255,.12);border:none;cursor:pointer;color:#fff;width:28px;height:28px;border-radius:7px;font-size:1.1rem">&times;</button>
        </div>
        <div style="padding:1.25rem 1.5rem;font-size:.82rem;color:#475569;line-height:1.6">
            <p style="margin:0 0 .65rem"><strong>Sebagai Admin/Kesiswaan, Anda dapat:</strong></p>
            <ul style="margin:0 0 0 1.1rem;padding:0;display:flex;flex-direction:column;gap:.3rem">
                <li>Impor data siswa dari <strong>Excel</strong></li>
                <li>Mengelola master data <strong>Ekstrakurikuler</strong></li>
                <li>Validasi sertifikat prestasi (<strong>approve / reject</strong>)</li>
                <li>Melihat <strong>E-Portofolio</strong> semua siswa</li>
                <li>Memantau <strong>Notifikasi</strong> sistem</li>
            </ul>
        </div>
        <div style="padding:.85rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end">
            <button onclick="document.getElementById('bantuan-modal-a').style.display='none'"
                    style="padding:.5rem 1.1rem;background:linear-gradient(135deg,#0d3b5e,#1a6b8a);color:#fff;border:none;border-radius:99px;font-size:.82rem;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif">Tutup</button>
        </div>
    </div>
</div>

</body>
</html>
