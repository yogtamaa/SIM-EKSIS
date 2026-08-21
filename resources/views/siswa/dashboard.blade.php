<x-app-layout>
    <x-slot name="header">
        Selamat Datang, {{ auth()->user()->name }}!
    </x-slot>

    <div class="px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="mb-6 lg:mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal">Dashboard Siswa</p>
            <h1 class="mt-2 text-2xl font-semibold leading-tight text-eksis-ink sm:text-3xl">Ringkasan aktivitas ekstrakurikuler</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-eksis-muted">Pantau akses QR presensi, status ekskul, dan portofolio prestasi dari akun resmi sekolah Anda.</p>
        </div>

        <div class="grid gap-5 xl:grid-cols-12 xl:gap-8">
            <div class="space-y-5 xl:col-span-4">
                <section class="relative overflow-hidden rounded-eksis-card bg-gradient-to-br from-white to-eksis-ice p-6 text-center shadow-eksis-card sm:p-8">
                    <div class="absolute right-[-32px] top-[-32px] h-28 w-28 rounded-full bg-eksis-teal/10 blur-2xl"></div>
                    <div class="relative mx-auto flex h-28 w-28 items-center justify-center rounded-full border-4 border-white bg-eksis-sky text-4xl font-bold text-eksis-navy shadow-eksis-soft">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="relative mt-5">
                        <span class="inline-flex items-center rounded-full bg-eksis-warning px-3 py-1 text-[11px] font-bold uppercase tracking-normal text-eksis-ink">Siswa Aktif</span>
                        <h2 class="mt-3 break-words text-2xl font-semibold leading-tight text-eksis-ink sm:text-[32px]">{{ auth()->user()->name }}</h2>
                        <p class="mt-1 text-base text-[#276485]">Portal Siswa</p>
                        <p class="mt-2 text-xs font-semibold uppercase tracking-[0.12em] text-eksis-slate">NIS: {{ auth()->user()->nis ?: 'Belum tersedia' }}</p>
                    </div>
                    <div class="relative mt-7 grid grid-cols-3 gap-3 border-t border-eksis-line/30 pt-6">
                        <div>
                            <p class="text-xl font-semibold text-eksis-ink">{{ is_null($persenKehadiran ?? null) ? '-' : $persenKehadiran . '%' }}</p>
                            <p class="mt-1 text-xs font-semibold text-eksis-slate">Absensi</p>
                        </div>
                        <div>
                            <p class="text-xl font-semibold text-eksis-ink">{{ $prestasiTerkini ?? 0 }}</p>
                            <p class="mt-1 text-xs font-semibold text-eksis-slate">Prestasi</p>
                        </div>
                        <div>
                            <p class="text-xl font-semibold text-eksis-teal">Aktif</p>
                            <p class="mt-1 text-xs font-semibold text-eksis-slate">Status</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-eksis-card bg-white p-5 shadow-eksis-card sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Ekstrakurikuler Aktif</p>
                        <span class="h-2.5 w-2.5 rounded-full bg-eksis-success shadow-[0_0_0_6px_rgba(16,201,135,.10)]"></span>
                    </div>
                    @if (($anggotaAktif ?? collect())->isEmpty())
                        <div class="mt-5 rounded-eksis-input bg-eksis-canvas p-5 text-sm leading-6 text-eksis-muted">
                            Belum ada ekstrakurikuler aktif.
                        </div>
                    @else
                        <div class="mt-5 space-y-3">
                            @foreach ($anggotaAktif as $anggota)
                                <div class="rounded-eksis-input bg-eksis-canvas p-4">
                                    <p class="font-bold text-eksis-ink">{{ $anggota->ekstrakurikuler->nama }}</p>
                                    <p class="mt-1 text-xs text-eksis-muted">{{ $anggota->ekstrakurikuler->jadwal }} · {{ $anggota->ekstrakurikuler->lokasi }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ route('siswa.pendaftaran.index') }}" class="mt-5 inline-flex w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-3 text-xs font-bold uppercase tracking-[0.08em] text-white shadow-[0_10px_15px_-3px_rgba(9,60,93,.20)] transition hover:bg-eksis-ink">
                        Lihat Katalog Ekskul
                    </a>
                </section>
            </div>

            <div class="space-y-5 xl:col-span-8">
                <div class="grid gap-5 lg:grid-cols-2 xl:grid-cols-3">
                    <section class="rounded-eksis-card bg-eksis-navy p-6 text-white shadow-eksis-card lg:col-span-1">
                        <p class="text-center text-xs font-semibold uppercase tracking-[0.16em] text-[#7ea7cd]">QR Presensi Digital</p>
                        <div class="mx-auto mt-5 flex aspect-square w-full max-w-[180px] items-center justify-center rounded-eksis-card bg-white p-4 shadow-eksis-soft">
                            @if (isset($qrCode) && $qrCode)
                                <div class="w-full text-eksis-slate">
                                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(150)->margin(1)->generate($qrCode) !!}
                                </div>
                            @else
                                <div class="grid h-full w-full grid-cols-5 gap-1">
                                    @foreach ([1,2,3,4,5,6,10,11,15,16,20,21,22,23,24,13] as $cell)
                                        <span class="{{ in_array($loop->iteration, [16]) ? 'col-start-3 row-start-3' : '' }} rounded-[2px] bg-[#235a79]"></span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <p class="mt-5 text-center text-xs leading-5 text-[#7ea7cd]">QR aktif ditampilkan setelah keanggotaan ekskul valid.</p>
                        <a href="{{ route('siswa.pendaftaran.index') }}" class="mt-5 inline-flex w-full items-center justify-center rounded-eksis-card bg-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                            Buka Ekstrakurikuler
                        </a>
                    </section>

                    <section class="rounded-eksis-card bg-white p-6 text-center shadow-eksis-card lg:col-span-1">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-slate">Tingkat Kehadiran</p>
                        @php($kehadiranDegree = is_null($persenKehadiran ?? null) ? 0 : min(100, max(0, $persenKehadiran)) * 3.6)
                        <div class="mx-auto mt-7 flex h-40 w-40 items-center justify-center rounded-full p-[12px]" style="background: conic-gradient(#4cb1b7 {{ $kehadiranDegree }}deg, #d9eff0 0deg);">
                            <div class="flex h-full w-full flex-col items-center justify-center rounded-full bg-white">
                                <span class="text-4xl font-normal text-eksis-ink">{{ is_null($persenKehadiran ?? null) ? '-' : $persenKehadiran . '%' }}</span>
                                <span class="mt-1 text-xs font-semibold uppercase tracking-[0.08em] text-[#276485]">Kehadiran</span>
                            </div>
                        </div>
                        <p class="mt-7 text-xs leading-5 text-eksis-muted">Data kehadiran akan terisi setelah absensi tercatat.</p>
                    </section>

                    <section class="rounded-eksis-card bg-gradient-to-br from-white to-eksis-ice p-6 shadow-eksis-card lg:col-span-2 xl:col-span-1">
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-teal">Prestasi</p>
                            <span class="rounded-full bg-eksis-teal/10 px-3 py-1 text-[11px] font-bold uppercase text-eksis-teal">Portofolio</span>
                        </div>
                        <h2 class="mt-5 text-xl font-bold leading-7 text-eksis-ink">Prestasi Terkini</h2>
                        <p class="mt-2 text-sm leading-6 text-eksis-muted">
                            {{ ($prestasiTerkini ?? 0) > 0 ? $prestasiTerkini . ' sertifikat sudah disetujui dan masuk portofolio.' : 'Belum ada sertifikat yang disetujui.' }}
                        </p>
                        <a href="{{ route('siswa.portofolio.index') }}" class="mt-6 inline-flex items-center rounded-eksis-input border border-[#276485]/20 px-4 py-2 text-xs font-bold uppercase tracking-[0.08em] text-[#276485] transition hover:border-[#276485]/40 hover:bg-eksis-canvas">
                            Lihat Semua
                        </a>
                    </section>
                </div>

                <div class="grid gap-5 lg:grid-cols-3">
                    <section class="rounded-eksis-card bg-white p-6 shadow-eksis-card lg:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Jadwal Minggu Ini</p>
                        @if (($jadwalMingguIni ?? collect())->isEmpty())
                            <div class="mt-5 flex items-center gap-4 rounded-eksis-input bg-eksis-canvas p-4">
                                <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-eksis-input bg-white text-xs shadow-sm">
                                    <span class="font-bold text-eksis-ink">-</span>
                                    <span class="text-eksis-muted">--</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-eksis-ink">Belum ada jadwal minggu ini</p>
                                    <p class="mt-1 text-xs text-eksis-muted">Lihat detail melalui menu katalog ekskul.</p>
                                </div>
                            </div>
                        @else
                            <div class="mt-5 space-y-3">
                                @foreach ($jadwalMingguIni as $kegiatan)
                                    <div class="flex items-center gap-4 rounded-eksis-input bg-eksis-canvas p-4">
                                        <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-eksis-input bg-white text-xs shadow-sm">
                                            <span class="font-bold text-eksis-ink">{{ $kegiatan->tanggal->format('d') }}</span>
                                            <span class="text-eksis-muted">{{ $kegiatan->tanggal->format('M') }}</span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-eksis-ink">{{ $kegiatan->nama_kegiatan }}</p>
                                            <p class="mt-1 text-xs text-eksis-muted">
                                                {{ $kegiatan->ekstrakurikuler->nama }} · {{ $kegiatan->jam instanceof \Carbon\CarbonInterface ? $kegiatan->jam->format('H:i') : substr((string) $kegiatan->jam, 0, 5) }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    <section id="informasi" class="rounded-eksis-card border-l-4 border-eksis-teal bg-eksis-teal/10 p-6 shadow-eksis-card">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-teal">Informasi</p>
                        <h2 class="mt-4 text-lg font-bold leading-6 text-eksis-ink">Kelola aktivitas Anda</h2>
                        <p class="mt-3 text-sm leading-6 text-eksis-slate">Gunakan katalog ekskul untuk memilih maksimal dua kegiatan dan pantau sertifikat melalui e-portofolio.</p>
                        <div class="mt-5 flex flex-col gap-2 sm:flex-row lg:flex-col">
                            <a href="{{ route('siswa.pendaftaran.index') }}" class="inline-flex justify-center rounded-eksis-input bg-eksis-navy px-4 py-3 text-xs font-bold uppercase tracking-[0.08em] text-white">Katalog Ekskul</a>
                            <a href="{{ route('siswa.sertifikat.index') }}" class="inline-flex justify-center rounded-eksis-input bg-white px-4 py-3 text-xs font-bold uppercase tracking-[0.08em] text-[#276485]">Sertifikat</a>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
