<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Siswa Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Selamat Datang, Siswa!') }}</h3>
                    <p class="text-gray-600 mb-4">{{ __('Di sini Anda dapat melihat katalog ekstrakurikuler, mendaftar maksimal 2 ekskul, dan melihat QR Code aktif setelah diterima.') }}</p>
                    
                    <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md">
                        <p class="text-sm text-emerald-700 font-medium">
                            {{ __('Detail Akun:') }}
                        </p>
                        <ul class="list-disc pl-5 mt-1 text-sm text-emerald-600">
                            <li><strong>Nama:</strong> {{ auth()->user()->name }}</li>
                            <li><strong>NIS:</strong> {{ auth()->user()->nis }}</li>
                            <li><strong>Role:</strong> {{ ucfirst(auth()->user()->role) }}</li>
                        </ul>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('siswa.pendaftaran.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            {{ __('Buka Katalog Ekskul') }}
                        </a>
                        <a href="{{ route('siswa.sertifikat.index') }}" class="ml-3 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                            {{ __('Upload Sertifikat') }}
                        </a>
                        <a href="{{ route('siswa.portofolio.index') }}" class="ml-3 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                            {{ __('E-Portofolio') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<<<<<<< Updated upstream
</x-app-layout>
=======

    {{-- ===== QR CARD ===== --}}
    <div class="card qr-card">
        <div class="qr-label">QR Presensi Digital</div>
        <div class="qr-wrap">
            @if($qrCode)
                <img src="{{ $qrCode }}" alt="QR Presensi" class="qr-img">
            @else
                <div class="qr-placeholder">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.35)" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="5" height="5" rx=".5"/><rect x="16" y="3" width="5" height="5" rx=".5"/><rect x="3" y="16" width="5" height="5" rx=".5"/>
                        <rect x="10" y="3" width="2" height="2"/><rect x="3" y="10" width="2" height="2"/><rect x="15" y="10" width="2" height="2"/>
                        <rect x="10" y="10" width="2" height="2"/><rect x="10" y="15" width="2" height="2"/><rect x="15" y="15" width="2" height="2"/>
                        <rect x="19" y="10" width="2" height="2"/><rect x="19" y="15" width="2" height="2"/>
                    </svg>
                    <span>QR belum tersedia.<br>Daftar ekskul dulu.</span>
                </div>
            @endif
        </div>
        @if($qrCode)
        <div class="qr-actions">
            <a href="{{ $qrCode }}" download="qr-presensi.png" class="qr-btn">
                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Unduh
            </a>
            <button onclick="window.print()" class="qr-btn">
                <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Simpan
            </button>
        </div>
        @endif
    </div>

    {{-- ===== KEHADIRAN RING ===== --}}
    <div class="card kehadiran-card">
        <div class="kehadiran-title">Tingkat Kehadiran</div>
        <div class="ring-wrap">
            <svg viewBox="0 0 120 120">
                <circle class="ring-bg" cx="60" cy="60" r="{{ $r }}"/>
                <circle class="ring-fg" cx="60" cy="60" r="{{ $r }}"
                    stroke-dasharray="{{ $circ }}"
                    stroke-dashoffset="{{ $offset }}"/>
            </svg>
            <div class="ring-text">
                <div class="ring-pct">{{ $persenKehadiran }}<span>%</span></div>
                <div class="ring-lbl">{{ $label }}</div>
            </div>
        </div>
        <div class="kehadiran-update">Terakhir diperbarui: {{ now()->isoFormat('D MMM Y') }}</div>
    </div>

    {{-- ===== EKSKUL AKTIF (row 2 col 1) ===== --}}
    <div class="card ekskul-aktif-card">
        <div class="card-header">
            <span class="card-title">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Ekstrakurikuler Aktif
            </span>
        </div>

        @if($anggotaAktif->isEmpty())
            <div class="ekskul-empty">
                Belum terdaftar di ekskul apapun.<br>
                <a href="{{ route('siswa.pendaftaran.index') }}" style="color:#1a6b8a;font-weight:600">Daftar sekarang →</a>
            </div>
        @else
            <div class="ekskul-list">
                @foreach($anggotaAktif as $anggota)
                <div class="ekskul-item">
                    <div class="ekskul-icon">
                        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="ekskul-info">
                        <div class="ekskul-name">{{ $anggota->ekstrakurikuler->nama }}</div>
                        <div class="ekskul-role">Anggota Aktif</div>
                    </div>
                    <div class="dot-aktif"></div>
                </div>
                @endforeach
            </div>
            <div style="text-align:center;margin-top:.9rem">
                <a href="{{ route('siswa.pendaftaran.index') }}" class="card-link">LIHAT SEMUA</a>
            </div>
        @endif
    </div>

    {{-- ===== RIGHT COL (row 2 col 2-3) ===== --}}
    <div class="right-col">

        {{-- PRESTASI TERKINI --}}
        <div class="card" style="padding:1.1rem 1.25rem">
            <div class="section-header">
                <span class="section-title">Prestasi Terkini</span>
                <a href="{{ route('siswa.portofolio.index') }}" class="section-link">
                    LIHAT SEMUA
                    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            @if($prestasiTerkini->isEmpty())
                <p style="font-size:.82rem;color:#94a3b8;margin:0">
                    Belum ada prestasi. <a href="{{ route('siswa.sertifikat.index') }}" style="color:#1a6b8a;font-weight:600">Upload sertifikat →</a>
                </p>
            @else
                <div class="prestasi-grid">
                    @foreach($prestasiTerkini as $p)
                    <div class="prestasi-item">
                        <div class="prestasi-icon-wrap">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                        </div>
                        <div>
                            <div class="prestasi-rank">{{ strtoupper($p->tingkat_lomba) }}</div>
                            <div class="prestasi-name">{{ $p->kategori }}</div>
                            <div class="prestasi-kat">Tahun {{ $p->tahun }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- JADWAL + PENGUMUMAN --}}
        <div class="bottom-row">
            <div class="card jadwal-card">
                <div class="section-header">
                    <span class="section-title" style="font-size:.875rem">Jadwal Minggu Ini</span>
                </div>
                @if($jadwalMingguIni->isEmpty())
                    <div class="jadwal-empty">Tidak ada jadwal kegiatan minggu ini.</div>
                @else
                    <div class="jadwal-list">
                        @foreach($jadwalMingguIni as $j)
                        <div class="jadwal-item">
                            <div class="jadwal-date">
                                <div class="jadwal-day">{{ $j->tanggal->isoFormat('ddd') }}</div>
                                <div class="jadwal-num">{{ $j->tanggal->format('d') }}</div>
                            </div>
                            <div class="jadwal-info">
                                <div class="jadwal-name">{{ $j->nama_kegiatan }}</div>
                                <div class="jadwal-meta">
                                    @if($j->jam){{ is_string($j->jam) ? $j->jam : $j->jam->format('H:i') }} • @endif{{ $j->ekstrakurikuler->lokasi ?? $j->ekstrakurikuler->nama }}
                                </div>
                            </div>
                            <div class="jadwal-arr"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pengumuman-card">
                <div class="pg-tag">Pengumuman</div>
                <div class="pg-title">Info Ekstrakurikuler</div>
                <div class="pg-body">Pantau jadwal, kehadiran, dan prestasi kamu secara real-time di sini melalui portal siswa SIM-EKSIS.</div>
                <a href="{{ route('siswa.pendaftaran.index') }}" class="pg-link">
                    PELAJARI
                    <svg viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
                </a>
            </div>
        </div>

    </div>{{-- end right-col --}}
</div>{{-- end dash-grid --}}
@endsection
>>>>>>> Stashed changes
