<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @if (Auth::check() && Auth::user()->isSiswa())
            @php
                $siswaNav = [
                    ['label' => 'Dashboard', 'route' => 'siswa.dashboard', 'active' => request()->routeIs('siswa.dashboard'), 'icon' => 'grid'],
                    ['label' => 'Katalog Ekskul', 'route' => 'siswa.pendaftaran.index', 'active' => request()->routeIs('siswa.pendaftaran.*'), 'icon' => 'users'],
                    ['label' => 'Sertifikat', 'route' => 'siswa.sertifikat.index', 'active' => request()->routeIs('siswa.sertifikat.*'), 'icon' => 'award'],
                    ['label' => 'Portofolio', 'route' => 'siswa.portofolio.index', 'active' => request()->routeIs('siswa.portofolio.*'), 'icon' => 'portfolio'],
                    ['label' => 'Notifikasi', 'route' => 'notifikasi.index', 'active' => request()->routeIs('notifikasi.*'), 'icon' => 'bell'],
                ];
            @endphp

            <div class="min-h-screen overflow-x-hidden bg-eksis-canvas text-eksis-slate">
                <aside class="fixed inset-y-0 left-0 z-40 hidden w-[280px] flex-col justify-between border-r border-white/10 bg-eksis-navy shadow-[0_25px_50px_-12px_rgba(9,60,93,.20)] lg:flex">
                    <div>
                        <div class="px-8 py-8">
                            <a href="{{ route('siswa.dashboard') }}" class="block text-[40px] font-bold leading-[44px] tracking-normal text-[#7ea7cd]">
                                SIM-<br>EKSIS
                            </a>
                            <p class="mt-2 text-sm text-[#7ea7cd]/60">Portal Siswa</p>
                        </div>

                        <nav class="mt-4 space-y-1">
                            @foreach ($siswaNav as $item)
                                <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'border-l-4 border-eksis-teal bg-white/5 pl-7 text-eksis-teal' : 'border-l-4 border-transparent px-6 text-[#7ea7cd]/70 hover:bg-white/5 hover:text-[#7ea7cd]' }} flex items-center gap-4 py-3 text-sm transition">
                                    <span class="flex h-5 w-5 items-center justify-center">
                                        @if ($item['icon'] === 'grid')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                        @elseif ($item['icon'] === 'users')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm6.5.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM2 16a5 5 0 0 1 10 0v1H2v-1Zm10.8 1H18v-.8a4.2 4.2 0 0 0-5.1-4.1c.6.9.9 1.9.9 3.1V17Z"/></svg>
                                        @elseif ($item['icon'] === 'award')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6 2h8v8a4 4 0 0 1-2.3 3.6L13 18l-3-1.8L7 18l1.3-4.4A4 4 0 0 1 6 10V2Zm2 2v6a2 2 0 1 0 4 0V4H8Z"/></svg>
                                        @elseif ($item['icon'] === 'portfolio')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 3h6a2 2 0 0 1 2 2v1h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1V5a2 2 0 0 1 2-2Zm0 3h6V5H7v1Z"/></svg>
                                        @else
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M10 2a5 5 0 0 0-5 5v2.4L3.4 13A1 1 0 0 0 4.3 14h11.4a1 1 0 0 0 .9-1.4L15 9.4V7a5 5 0 0 0-5-5Zm-2 13a2 2 0 1 0 4 0H8Z"/></svg>
                                        @endif
                                    </span>
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="space-y-5 p-6">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-eksis-card bg-white/5 p-3 text-sm text-[#7ea7cd]/80 transition hover:bg-white/10 hover:text-[#7ea7cd]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-eksis-teal text-sm font-bold text-eksis-navy">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ Auth::user()->name }}</span>
                                <span class="block truncate text-xs text-[#7ea7cd]/50">{{ Auth::user()->nis ?: Auth::user()->email }}</span>
                            </span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-eksis-input px-2 py-2 text-sm text-[#7ea7cd]/70 transition hover:bg-white/5 hover:text-[#7ea7cd]">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 3h7a2 2 0 0 1 2 2v1h-2V5H4v10h7v-1h2v1a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm9.3 4.3 1.4-1.4L19 10l-4.3 4.1-1.4-1.4L15.1 11H8V9h7.1l-1.8-1.7Z"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </aside>

                <header class="sticky top-0 z-30 border-b border-eksis-line/20 bg-white/80 px-4 py-3 backdrop-blur-md lg:ml-[280px] lg:px-8">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal lg:hidden">SIM-EKSIS</p>
                            <div class="min-w-0 text-lg font-semibold text-eksis-ink sm:text-xl">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    Selamat Datang, {{ Auth::user()->name }}!
                                @endisset
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-eksis-navy/20 bg-white text-sm font-bold text-eksis-navy">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[40px] items-center justify-center rounded-eksis-input bg-eksis-navy px-3 text-xs font-bold text-white shadow-sm transition hover:bg-eksis-ink sm:px-4">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="min-w-0 overflow-x-hidden pb-24 lg:ml-[280px] lg:pb-10">
                    {{ $slot }}
                </main>

                <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-eksis-line/20 bg-eksis-navy px-2 py-2 shadow-[0_-12px_30px_rgba(9,60,93,.20)] lg:hidden">
                    <div class="grid grid-cols-5 gap-1">
                        @foreach ($siswaNav as $item)
                            <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'bg-white/10 text-eksis-teal' : 'text-[#7ea7cd]/70' }} flex min-h-[56px] flex-col items-center justify-center gap-1 rounded-eksis-input px-1 text-[10px] font-semibold">
                                <span class="flex h-5 w-5 items-center justify-center">
                                    @if ($item['icon'] === 'grid')
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                    @elseif ($item['icon'] === 'users')
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm6.5.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM2 16a5 5 0 0 1 10 0v1H2v-1Zm10.8 1H18v-.8a4.2 4.2 0 0 0-5.1-4.1c.6.9.9 1.9.9 3.1V17Z"/></svg>
                                    @elseif ($item['icon'] === 'award')
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6 2h8v8a4 4 0 0 1-2.3 3.6L13 18l-3-1.8L7 18l1.3-4.4A4 4 0 0 1 6 10V2Zm2 2v6a2 2 0 1 0 4 0V4H8Z"/></svg>
                                    @elseif ($item['icon'] === 'portfolio')
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 3h6a2 2 0 0 1 2 2v1h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1V5a2 2 0 0 1 2-2Zm0 3h6V5H7v1Z"/></svg>
                                    @else
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M10 2a5 5 0 0 0-5 5v2.4L3.4 13A1 1 0 0 0 4.3 14h11.4a1 1 0 0 0 .9-1.4L15 9.4V7a5 5 0 0 0-5-5Zm-2 13a2 2 0 1 0 4 0H8Z"/></svg>
                                    @endif
                                </span>
                                <span class="truncate">{{ $item['label'] === 'Katalog Ekskul' ? 'Ekskul' : $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </nav>
            </div>
        @elseif (Auth::check() && Auth::user()->isSekretaris())
            @php
                $sekretarisNav = [
                    ['label' => 'Dashboard', 'route' => 'sekretaris.dashboard', 'active' => request()->routeIs('sekretaris.dashboard'), 'icon' => 'grid'],
                    ['label' => 'Scan Absensi', 'route' => 'sekretaris.absensi.index', 'active' => request()->routeIs('sekretaris.absensi.*'), 'icon' => 'scan'],
                ];
            @endphp

            <div class="min-h-screen overflow-x-hidden bg-eksis-canvas text-eksis-slate">
                <aside class="fixed inset-y-0 left-0 z-40 hidden w-[280px] flex-col justify-between border-r border-white/10 bg-eksis-navy shadow-[0_25px_50px_-12px_rgba(9,60,93,.20)] lg:flex">
                    <div>
                        <div class="px-8 py-8">
                            <a href="{{ route('sekretaris.dashboard') }}" class="block text-[40px] font-extrabold leading-[44px] tracking-normal text-[#7ea7cd]">
                                SIM-<br>EKSIS
                            </a>
                            <p class="mt-2 text-sm text-[#7ea7cd]/60">Portal Sekretaris Ekskul</p>
                        </div>

                        <nav class="mt-4 space-y-1">
                            @foreach ($sekretarisNav as $item)
                                <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'border-l-4 border-eksis-teal bg-white/5 pl-7 text-eksis-teal' : 'border-l-4 border-transparent px-6 text-[#7ea7cd]/70 hover:bg-white/5 hover:text-[#7ea7cd]' }} flex items-center gap-4 py-3 text-sm transition">
                                    <span class="flex h-5 w-5 items-center justify-center">
                                        @if ($item['icon'] === 'grid')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                        @else
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 2h4v2H5v3H3V3a1 1 0 0 1 1-1Zm8 0h4a1 1 0 0 1 1 1v4h-2V4h-3V2ZM3 13h2v3h3v2H4a1 1 0 0 1-1-1v-4Zm12 0h2v4a1 1 0 0 1-1 1h-4v-2h3v-3ZM7 7h6v6H7V7Z"/></svg>
                                        @endif
                                    </span>
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="space-y-5 p-6">
                        <div class="flex items-center gap-3 rounded-eksis-card bg-white/5 p-3 text-sm text-[#7ea7cd]/80">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-eksis-teal text-sm font-bold text-eksis-navy">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ Auth::user()->name }}</span>
                                <span class="block truncate text-xs text-[#7ea7cd]/50">{{ Auth::user()->email }}</span>
                            </span>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-eksis-input px-2 py-2 text-sm text-[#7ea7cd]/70 transition hover:bg-white/5 hover:text-[#7ea7cd]">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 3h7a2 2 0 0 1 2 2v1h-2V5H4v10h7v-1h2v1a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm9.3 4.3 1.4-1.4L19 10l-4.3 4.1-1.4-1.4L15.1 11H8V9h7.1l-1.8-1.7Z"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </aside>

                <header class="sticky top-0 z-30 border-b border-eksis-line/20 bg-white/80 px-4 py-3 backdrop-blur-md lg:ml-[280px] lg:px-10">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal lg:hidden">SIM-EKSIS</p>
                            <div class="min-w-0 text-lg font-semibold text-eksis-ink sm:text-xl">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    Selamat Datang, {{ Auth::user()->name }}!
                                @endisset
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-eksis-navy/20 bg-white text-sm font-bold text-eksis-navy">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[40px] items-center justify-center rounded-eksis-input bg-eksis-navy px-3 text-xs font-bold text-white shadow-sm transition hover:bg-eksis-ink sm:px-4">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="min-w-0 overflow-x-hidden pb-24 lg:ml-[280px] lg:pb-10">
                    {{ $slot }}
                </main>

                <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-eksis-line/20 bg-eksis-navy px-3 py-2 shadow-[0_-12px_30px_rgba(9,60,93,.20)] lg:hidden">
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($sekretarisNav as $item)
                            <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'bg-white/10 text-eksis-teal' : 'text-[#7ea7cd]/70' }} flex min-h-[58px] items-center justify-center gap-2 rounded-eksis-input px-3 text-sm font-semibold">
                                @if ($item['icon'] === 'grid')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                @else
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 2h4v2H5v3H3V3a1 1 0 0 1 1-1Zm8 0h4a1 1 0 0 1 1 1v4h-2V4h-3V2ZM3 13h2v3h3v2H4a1 1 0 0 1-1-1v-4Zm12 0h2v4a1 1 0 0 1-1 1h-4v-2h3v-3ZM7 7h6v6H7V7Z"/></svg>
                                @endif
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </nav>
            </div>
        @elseif (Auth::check() && Auth::user()->isPembina())
            @php
                $pembinaNav = [
                    ['label' => 'Dashboard', 'route' => 'pembina.dashboard', 'active' => request()->routeIs('pembina.dashboard'), 'icon' => 'grid'],
                    ['label' => 'Validasi', 'route' => 'pembina.pendaftaran.index', 'active' => request()->routeIs('pembina.pendaftaran.*'), 'icon' => 'check'],
                    ['label' => 'Kegiatan', 'route' => 'pembina.kegiatan.index', 'active' => request()->routeIs('pembina.kegiatan.*'), 'icon' => 'calendar'],
                    ['label' => 'Nilai Akhir', 'route' => 'pembina.nilai-akhir.index', 'active' => request()->routeIs('pembina.nilai-akhir.*'), 'icon' => 'chart'],
                    ['label' => 'Notifikasi', 'route' => 'notifikasi.index', 'active' => request()->routeIs('notifikasi.*'), 'icon' => 'bell'],
                ];
            @endphp

            <div class="min-h-screen overflow-x-hidden bg-eksis-canvas text-eksis-slate">
                <aside class="fixed inset-y-0 left-0 z-40 hidden w-[280px] flex-col justify-between border-r border-white/10 bg-eksis-navy shadow-[0_25px_50px_-12px_rgba(9,60,93,.20)] lg:flex">
                    <div>
                        <div class="px-8 py-8">
                            <a href="{{ route('pembina.dashboard') }}" class="block text-[40px] font-extrabold leading-[44px] tracking-normal text-[#7ea7cd]">
                                SIM-<br>EKSIS
                            </a>
                            <p class="mt-2 text-sm text-[#7ea7cd]/60">Portal Pembina</p>
                        </div>

                        <nav class="mt-4 space-y-1">
                            @foreach ($pembinaNav as $item)
                                <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'border-l-4 border-eksis-teal bg-white/5 pl-7 text-eksis-teal' : 'border-l-4 border-transparent px-6 text-[#7ea7cd]/70 hover:bg-white/5 hover:text-[#7ea7cd]' }} flex items-center gap-4 py-3 text-sm transition">
                                    <span class="flex h-5 w-5 items-center justify-center">
                                        @if ($item['icon'] === 'grid')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                        @elseif ($item['icon'] === 'check')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M8.3 13.7 4.6 10l-1.4 1.4 5.1 5.1L17.8 7 16.4 5.6 8.3 13.7Z"/></svg>
                                        @elseif ($item['icon'] === 'calendar')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6 2h2v2h4V2h2v2h1a2 2 0 0 1 2 2v2H3V6a2 2 0 0 1 2-2h1V2Zm11 8v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5h14Z"/></svg>
                                        @elseif ($item['icon'] === 'chart')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 15h12v2H3a1 1 0 0 1-1-1V3h2v12Zm2-2V8h3v5H6Zm5 0V4h3v9h-3Zm5 0V6h3v7h-3Z"/></svg>
                                        @else
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M10 2a5 5 0 0 0-5 5v2.4L3.4 13A1 1 0 0 0 4.3 14h11.4a1 1 0 0 0 .9-1.4L15 9.4V7a5 5 0 0 0-5-5Zm-2 13a2 2 0 1 0 4 0H8Z"/></svg>
                                        @endif
                                    </span>
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="space-y-5 p-6">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-eksis-card bg-white/5 p-3 text-sm text-[#7ea7cd]/80 transition hover:bg-white/10 hover:text-[#7ea7cd]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-eksis-teal text-sm font-bold text-eksis-navy">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ Auth::user()->name }}</span>
                                <span class="block truncate text-xs text-[#7ea7cd]/50">{{ Auth::user()->email }}</span>
                            </span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-eksis-input px-2 py-2 text-sm text-[#7ea7cd]/70 transition hover:bg-white/5 hover:text-[#7ea7cd]">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 3h7a2 2 0 0 1 2 2v1h-2V5H4v10h7v-1h2v1a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm9.3 4.3 1.4-1.4L19 10l-4.3 4.1-1.4-1.4L15.1 11H8V9h7.1l-1.8-1.7Z"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </aside>

                <header class="sticky top-0 z-30 border-b border-eksis-line/20 bg-white/80 px-4 py-3 backdrop-blur-md lg:ml-[280px] lg:px-10">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal lg:hidden">SIM-EKSIS</p>
                            <div class="min-w-0 text-lg font-semibold text-eksis-ink sm:text-xl">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    Selamat Datang, {{ Auth::user()->name }}!
                                @endisset
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-eksis-navy/20 bg-white text-sm font-bold text-eksis-navy">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[40px] items-center justify-center rounded-eksis-input bg-eksis-navy px-3 text-xs font-bold text-white shadow-sm transition hover:bg-eksis-ink sm:px-4">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="min-w-0 overflow-x-hidden pb-24 lg:ml-[280px] lg:pb-10">
                    {{ $slot }}
                </main>

                <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-eksis-line/20 bg-eksis-navy px-2 py-2 shadow-[0_-12px_30px_rgba(9,60,93,.20)] lg:hidden">
                    <div class="grid grid-cols-5 gap-1">
                        @foreach ($pembinaNav as $item)
                            <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'bg-white/10 text-eksis-teal' : 'text-[#7ea7cd]/70' }} flex min-h-[56px] flex-col items-center justify-center gap-1 rounded-eksis-input px-1 text-[10px] font-semibold">
                                @if ($item['icon'] === 'grid')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                @elseif ($item['icon'] === 'check')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M8.3 13.7 4.6 10l-1.4 1.4 5.1 5.1L17.8 7 16.4 5.6 8.3 13.7Z"/></svg>
                                @elseif ($item['icon'] === 'calendar')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6 2h2v2h4V2h2v2h1a2 2 0 0 1 2 2v2H3V6a2 2 0 0 1 2-2h1V2Zm11 8v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5h14Z"/></svg>
                                @elseif ($item['icon'] === 'chart')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 15h12v2H3a1 1 0 0 1-1-1V3h2v12Zm2-2V8h3v5H6Zm5 0V4h3v9h-3Zm5 0V6h3v7h-3Z"/></svg>
                                @else
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M10 2a5 5 0 0 0-5 5v2.4L3.4 13A1 1 0 0 0 4.3 14h11.4a1 1 0 0 0 .9-1.4L15 9.4V7a5 5 0 0 0-5-5Zm-2 13a2 2 0 1 0 4 0H8Z"/></svg>
                                @endif
                                <span class="truncate">{{ $item['label'] === 'Nilai Akhir' ? 'Nilai' : $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </nav>
            </div>
        @elseif (Auth::check() && Auth::user()->isAdmin())
            @php
                $adminNav = [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'grid'],
                    ['label' => 'Kelola Ekskul', 'route' => 'admin.ekstrakurikuler.index', 'active' => request()->routeIs('admin.ekstrakurikuler.*'), 'icon' => 'users'],
                    ['label' => 'Sertifikat', 'route' => 'admin.sertifikat.index', 'active' => request()->routeIs('admin.sertifikat.*'), 'icon' => 'award'],
                    ['label' => 'Portofolio', 'route' => 'admin.portofolio.index', 'active' => request()->routeIs('admin.portofolio.*'), 'icon' => 'portfolio'],
                    ['label' => 'Notifikasi', 'route' => 'notifikasi.index', 'active' => request()->routeIs('notifikasi.*'), 'icon' => 'bell'],
                ];
            @endphp

            <div class="min-h-screen overflow-x-hidden bg-eksis-canvas text-eksis-slate">
                <aside class="fixed inset-y-0 left-0 z-40 hidden w-[280px] flex-col justify-between border-r border-white/10 bg-eksis-navy shadow-[0_25px_50px_-12px_rgba(9,60,93,.20)] lg:flex">
                    <div>
                        <div class="px-8 py-8">
                            <a href="{{ route('admin.dashboard') }}" class="block text-[40px] font-extrabold leading-[44px] tracking-normal text-[#7ea7cd]">
                                SIM-<br>EKSIS
                            </a>
                            <p class="mt-2 text-sm text-[#7ea7cd]/60">Portal Admin Kesiswaan</p>
                        </div>

                        <nav class="mt-4 space-y-1">
                            @foreach ($adminNav as $item)
                                <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'border-l-4 border-eksis-teal bg-white/5 pl-7 text-eksis-teal' : 'border-l-4 border-transparent px-6 text-[#7ea7cd]/70 hover:bg-white/5 hover:text-[#7ea7cd]' }} flex items-center gap-4 py-3 text-sm transition">
                                    <span class="flex h-5 w-5 items-center justify-center">
                                        @if ($item['icon'] === 'grid')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                        @elseif ($item['icon'] === 'users')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm6.5.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM2 16a5 5 0 0 1 10 0v1H2v-1Zm10.8 1H18v-.8a4.2 4.2 0 0 0-5.1-4.1c.6.9.9 1.9.9 3.1V17Z"/></svg>
                                        @elseif ($item['icon'] === 'award')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6 2h8v8a4 4 0 0 1-2.3 3.6L13 18l-3-1.8L7 18l1.3-4.4A4 4 0 0 1 6 10V2Zm2 2v6a2 2 0 1 0 4 0V4H8Z"/></svg>
                                        @elseif ($item['icon'] === 'portfolio')
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 3h6a2 2 0 0 1 2 2v1h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1V5a2 2 0 0 1 2-2Zm0 3h6V5H7v1Z"/></svg>
                                        @else
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M10 2a5 5 0 0 0-5 5v2.4L3.4 13A1 1 0 0 0 4.3 14h11.4a1 1 0 0 0 .9-1.4L15 9.4V7a5 5 0 0 0-5-5Zm-2 13a2 2 0 1 0 4 0H8Z"/></svg>
                                        @endif
                                    </span>
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="space-y-5 p-6">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-eksis-card bg-white/5 p-3 text-sm text-[#7ea7cd]/80 transition hover:bg-white/10 hover:text-[#7ea7cd]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-eksis-teal text-sm font-bold text-eksis-navy">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ Auth::user()->name }}</span>
                                <span class="block truncate text-xs text-[#7ea7cd]/50">{{ Auth::user()->email }}</span>
                            </span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-eksis-input px-2 py-2 text-sm text-[#7ea7cd]/70 transition hover:bg-white/5 hover:text-[#7ea7cd]">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M4 3h7a2 2 0 0 1 2 2v1h-2V5H4v10h7v-1h2v1a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm9.3 4.3 1.4-1.4L19 10l-4.3 4.1-1.4-1.4L15.1 11H8V9h7.1l-1.8-1.7Z"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </aside>

                <header class="sticky top-0 z-30 border-b border-eksis-line/20 bg-white/80 px-4 py-3 backdrop-blur-md lg:ml-[280px] lg:px-10">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal lg:hidden">SIM-EKSIS</p>
                            <div class="min-w-0 text-lg font-semibold text-eksis-ink sm:text-xl">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    Selamat Datang, {{ Auth::user()->name }}!
                                @endisset
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-eksis-navy/20 bg-white text-sm font-bold text-eksis-navy">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[40px] items-center justify-center rounded-eksis-input bg-eksis-navy px-3 text-xs font-bold text-white shadow-sm transition hover:bg-eksis-ink sm:px-4">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="min-w-0 overflow-x-hidden pb-24 lg:ml-[280px] lg:pb-10">
                    {{ $slot }}
                </main>

                <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-eksis-line/20 bg-eksis-navy px-2 py-2 shadow-[0_-12px_30px_rgba(9,60,93,.20)] lg:hidden">
                    <div class="grid grid-cols-5 gap-1">
                        @foreach ($adminNav as $item)
                            <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'bg-white/10 text-eksis-teal' : 'text-[#7ea7cd]/70' }} flex min-h-[56px] flex-col items-center justify-center gap-1 rounded-eksis-input px-1 text-[10px] font-semibold">
                                @if ($item['icon'] === 'grid')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h6v6h-6v-6Z"/></svg>
                                @elseif ($item['icon'] === 'users')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm6.5.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM2 16a5 5 0 0 1 10 0v1H2v-1Zm10.8 1H18v-.8a4.2 4.2 0 0 0-5.1-4.1c.6.9.9 1.9.9 3.1V17Z"/></svg>
                                @elseif ($item['icon'] === 'award')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6 2h8v8a4 4 0 0 1-2.3 3.6L13 18l-3-1.8L7 18l1.3-4.4A4 4 0 0 1 6 10V2Zm2 2v6a2 2 0 1 0 4 0V4H8Z"/></svg>
                                @elseif ($item['icon'] === 'portfolio')
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M7 3h6a2 2 0 0 1 2 2v1h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1V5a2 2 0 0 1 2-2Zm0 3h6V5H7v1Z"/></svg>
                                @else
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M10 2a5 5 0 0 0-5 5v2.4L3.4 13A1 1 0 0 0 4.3 14h11.4a1 1 0 0 0 .9-1.4L15 9.4V7a5 5 0 0 0-5-5Zm-2 13a2 2 0 1 0 4 0H8Z"/></svg>
                                @endif
                                <span class="truncate">{{ $item['label'] === 'Kelola Ekskul' ? 'Ekskul' : $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </nav>
            </div>
        @else
            <div class="min-h-screen bg-gray-100">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        @endif
    </body>
</html>
