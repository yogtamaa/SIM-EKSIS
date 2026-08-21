<x-app-layout>
    <x-slot name="header">
        Dashboard Pembina
    </x-slot>

    @php
        $jumlahEkskul = $ringkasanEkskul->count();
        $jumlahKegiatan = $ringkasanEkskul->sum('jumlah_kegiatan');
        $totalHadir = $ringkasanEkskul->sum('total_hadir');
        $anggotaRows = $ringkasanEkskul->flatMap(fn ($ekskulItem) => $ekskulItem['anggota_stats'])->values();
        $kegiatanMendatang = $ringkasanEkskul
            ->flatMap(fn ($ekskulItem) => $ekskulItem['ekskul']->kegiatan->map(fn ($kegiatan) => [
                'kegiatan' => $kegiatan,
                'ekskul' => $ekskulItem['ekskul'],
            ]))
            ->filter(fn ($item) => $item['kegiatan']->tanggal->isToday() || $item['kegiatan']->tanggal->isFuture())
            ->sortBy(fn ($item) => $item['kegiatan']->tanggal->format('Ymd') . $item['kegiatan']->jam->format('Hi'))
            ->take(3)
            ->values();
        $kehadiranRing = max(0, min(100, (float) $rataRataKehadiran));
    @endphp

    <div class="max-w-full overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="mb-6 lg:mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal">Dashboard Pembina</p>
            <h1 class="mt-2 text-2xl font-semibold leading-tight text-eksis-ink sm:text-3xl">Monitoring ekskul binaan</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-eksis-muted">Pantau anggota, kehadiran, siswa kurang aktif, dan tindak lanjut kegiatan ekstrakurikuler.</p>
        </div>

        <div class="space-y-4">
            @if (session('success'))
                <div class="rounded-eksis-card border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800 shadow-eksis-card">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-eksis-card border border-red-200 bg-red-50 p-4 text-sm text-red-800 shadow-eksis-card">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="mt-6 grid min-w-0 max-w-full gap-5 xl:grid-cols-12 xl:gap-8">
            <section class="relative min-w-0 max-w-full overflow-hidden rounded-eksis-card bg-eksis-navy p-5 text-white shadow-eksis-card sm:p-8 xl:col-span-7">
                <div class="absolute right-[-48px] top-[-48px] h-40 w-40 rounded-full bg-eksis-cyan/20 blur-3xl"></div>
                <div class="relative min-w-0 max-w-full">
                    <span class="inline-flex rounded-full bg-eksis-teal px-3 py-1 text-[11px] font-bold uppercase tracking-normal text-eksis-navy">Prioritas Hari Ini</span>
                    <h2 class="mt-5 max-w-full break-words text-2xl font-semibold leading-tight sm:text-3xl lg:text-4xl">Validasi pendaftaran dan pantau siswa kurang aktif.</h2>
                    <p class="mt-4 max-w-full break-words text-sm leading-6 text-[#7ea7cd]">Dashboard ini menaruh tindakan penting di bagian atas: validasi pendaftaran, pembuatan kegiatan, dan monitoring kehadiran anggota.</p>
                    <div class="mt-8 grid min-w-0 max-w-full grid-cols-1 gap-3 md:grid-cols-2">
                        <a href="{{ route('pembina.pendaftaran.index') }}" class="inline-flex min-h-[56px] w-full min-w-0 items-center justify-center rounded-eksis-card bg-eksis-teal px-4 py-4 text-center text-sm font-bold leading-5 text-eksis-navy shadow-[0_10px_20px_rgba(76,177,183,.25)] transition hover:bg-eksis-cyan sm:text-base">
                            Validasi Pendaftaran
                        </a>
                        <a href="{{ route('pembina.kegiatan.create') }}" class="inline-flex min-h-[56px] w-full min-w-0 items-center justify-center rounded-eksis-card border border-white/15 bg-white/10 px-4 py-4 text-center text-sm font-bold leading-5 text-white transition hover:bg-white/15 sm:text-base">
                            Buat Kegiatan
                        </a>
                    </div>
                </div>
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card bg-white p-6 text-center shadow-eksis-card sm:p-8 xl:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-slate">Rata-rata Kehadiran</p>
                <div class="mx-auto mt-7 flex h-40 w-40 items-center justify-center rounded-full p-[12px]" style="background: conic-gradient(#4cb1b7 {{ $kehadiranRing * 3.6 }}deg, #d9eff0 0deg);">
                    <div class="flex h-full w-full flex-col items-center justify-center rounded-full bg-white">
                        <span class="text-4xl font-normal text-eksis-ink">{{ $rataRataKehadiran }}%</span>
                        <span class="mt-1 text-xs font-semibold uppercase tracking-[0.08em] text-[#276485]">Kehadiran</span>
                    </div>
                </div>
                <p class="mt-7 text-xs leading-5 text-eksis-muted">{{ $totalHadir }} hadir tercatat dari seluruh kegiatan binaan.</p>
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card bg-gradient-to-br from-white to-eksis-ice p-6 shadow-eksis-card sm:p-8 xl:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Jumlah Anggota Aktif</p>
                <div class="mt-4 text-4xl font-semibold text-eksis-ink">{{ $totalAnggota }}</div>
                <p class="mt-3 text-sm leading-6 text-eksis-muted">Tersebar di {{ $jumlahEkskul }} ekstrakurikuler binaan.</p>
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card bg-white p-6 shadow-eksis-card sm:p-8 xl:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Kegiatan Tercatat</p>
                <div class="mt-4 text-4xl font-semibold text-eksis-ink">{{ $jumlahKegiatan }}</div>
                <p class="mt-3 text-sm leading-6 text-eksis-muted">Kelola jadwal kegiatan untuk membuka sesi absensi QR.</p>
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card border-l-4 {{ $kurangAktif->isEmpty() ? 'border-eksis-teal bg-eksis-teal/10' : 'border-red-500 bg-red-50' }} p-6 shadow-eksis-card sm:p-8 xl:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] {{ $kurangAktif->isEmpty() ? 'text-eksis-teal' : 'text-red-700' }}">Siswa Kurang Aktif</p>
                <div class="mt-4 text-4xl font-semibold text-eksis-ink">{{ $kurangAktif->count() }}</div>
                <p class="mt-3 text-sm leading-6 {{ $kurangAktif->isEmpty() ? 'text-eksis-slate' : 'text-red-800' }}">
                    {{ $kurangAktif->isEmpty() ? 'Belum ada siswa yang melewati batas absen berturut-turut.' : 'Perlu ditindaklanjuti berdasarkan batas ketidakhadiran.' }}
                </p>
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card bg-white p-6 shadow-eksis-card sm:p-8 xl:col-span-7">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Kehadiran per Ekstrakurikuler</p>
                        <h2 class="mt-2 text-xl font-bold text-eksis-ink">Ringkasan ekskul binaan</h2>
                    </div>
                    <a href="{{ route('pembina.kegiatan.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-2 text-center text-xs font-bold uppercase tracking-[0.08em] text-white sm:w-auto">Kelola Kegiatan</a>
                </div>

                @if ($ringkasanEkskul->isEmpty())
                    <p class="mt-6 rounded-eksis-input bg-eksis-canvas p-5 text-sm leading-6 text-eksis-muted">Anda belum ditetapkan sebagai pembina ekstrakurikuler mana pun.</p>
                @else
                    <div class="mt-6 space-y-5">
                        @foreach ($ringkasanEkskul as $item)
                            <article class="min-w-0 rounded-eksis-card border border-eksis-line/20 bg-gradient-to-br from-white to-eksis-ice p-5">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                    <div>
                                        <h3 class="text-lg font-bold text-eksis-ink">{{ $item['ekskul']->nama }}</h3>
                                        <p class="mt-1 text-sm leading-6 text-eksis-muted">
                                            {{ $item['jumlah_anggota'] }} anggota /
                                            {{ $item['jumlah_kegiatan'] }} kegiatan /
                                            {{ $item['total_hadir'] }} hadir tercatat
                                        </p>
                                    </div>

                                    <form method="POST" action="{{ route('pembina.ekstrakurikuler.batas.update', $item['ekskul']) }}" class="grid min-w-0 grid-cols-[minmax(0,1fr)_auto] items-end gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <div>
                                            <label for="batas_{{ $item['ekskul']->id }}" class="block text-xs font-semibold uppercase tracking-[0.08em] text-eksis-slate">Batas Absen</label>
                                            <input id="batas_{{ $item['ekskul']->id }}" class="mt-2 block h-11 w-full rounded-eksis-input border border-eksis-line/40 bg-white px-3 text-sm font-semibold text-eksis-ink focus:border-[#276485] focus:ring-[#276485]" type="number" name="batas_ketidakhadiran" min="1" value="{{ old('batas_ketidakhadiran', $item['ekskul']->batas_ketidakhadiran) }}" required>
                                        </div>
                                        <button type="submit" class="inline-flex h-11 items-center rounded-eksis-input bg-eksis-teal px-4 text-sm font-bold text-eksis-navy">Simpan</button>
                                    </form>
                                </div>

                                <div class="mt-5">
                                    <div class="mb-2 flex justify-between text-xs font-semibold text-eksis-slate">
                                        <span>Persentase Kehadiran</span>
                                        <span>{{ $item['persentase_kehadiran'] }}%</span>
                                    </div>
                                    <div class="h-3 overflow-hidden rounded-full bg-eksis-line/30">
                                        <div class="h-3 rounded-full bg-eksis-teal" style="width: {{ min(100, $item['persentase_kehadiran']) }}%"></div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card bg-white p-6 shadow-eksis-card sm:p-8 xl:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Kegiatan Mendatang</p>
                <h2 class="mt-2 text-xl font-bold text-eksis-ink">Sesi absensi terdekat</h2>

                @if ($kegiatanMendatang->isEmpty())
                    <p class="mt-6 rounded-eksis-input bg-eksis-canvas p-5 text-sm leading-6 text-eksis-muted">Belum ada kegiatan mendatang. Buat kegiatan sebelum sesi absensi dimulai.</p>
                @else
                    <div class="mt-6 space-y-3">
                        @foreach ($kegiatanMendatang as $item)
                            <div class="flex min-w-0 gap-4 rounded-eksis-input bg-eksis-canvas p-4">
                                <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-eksis-input bg-white text-xs shadow-sm">
                                    <span class="font-bold text-eksis-ink">{{ $item['kegiatan']->tanggal->format('d') }}</span>
                                    <span class="text-eksis-muted">{{ $item['kegiatan']->tanggal->format('m') }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-eksis-ink">{{ $item['kegiatan']->nama_kegiatan }}</p>
                                    <p class="mt-1 break-words text-xs leading-5 text-eksis-muted">{{ $item['ekskul']->nama }} · {{ \Illuminate\Support\Carbon::parse($item['kegiatan']->jam)->format('H:i') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card bg-white p-6 shadow-eksis-card sm:p-8 xl:col-span-12">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-red-700">Daftar Kurang Aktif</p>
                        <h2 class="mt-2 text-xl font-bold text-eksis-ink">Anggota melewati batas absen</h2>
                    </div>
                    <a href="{{ route('notifikasi.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input border border-[#276485]/20 px-4 py-2 text-center text-xs font-bold uppercase tracking-[0.08em] text-[#276485] sm:w-auto">Lihat Notifikasi</a>
                </div>

                @if ($kurangAktif->isEmpty())
                    <p class="mt-6 rounded-eksis-input bg-eksis-canvas p-5 text-sm leading-6 text-eksis-muted">Belum ada siswa yang melewati batas absen berturut-turut.</p>
                @else
                    <div class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($kurangAktif as $item)
                            <article class="min-w-0 rounded-eksis-card border border-red-100 bg-red-50 p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <h3 class="truncate font-bold text-eksis-ink">{{ $item['siswa']->name }}</h3>
                                        <p class="mt-1 break-words text-sm text-eksis-muted">{{ $item['siswa']->nis }} · {{ $item['ekskul']->nama }}</p>
                                    </div>
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">Kurang Aktif</span>
                                </div>
                                <div class="mt-4 grid min-w-0 grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                                    <div class="rounded-eksis-input bg-white p-3">
                                        <p class="text-xs font-semibold uppercase tracking-[0.08em] text-red-700">Absen Berturut</p>
                                        <p class="mt-1 text-lg font-bold text-eksis-ink">{{ $item['absen_berturut'] }} / {{ $item['batas_ketidakhadiran'] }}</p>
                                    </div>
                                    <div class="rounded-eksis-input bg-white p-3">
                                        <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#276485]">Kehadiran</p>
                                        <p class="mt-1 text-lg font-bold text-eksis-ink">{{ $item['persentase_kehadiran'] }}%</p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="min-w-0 max-w-full rounded-eksis-card bg-white p-6 shadow-eksis-card sm:p-8 xl:col-span-12">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Rekap Kehadiran Anggota</p>
                        <h2 class="mt-2 text-xl font-bold text-eksis-ink">Status semua anggota aktif</h2>
                    </div>
                    <a href="{{ route('pembina.nilai-akhir.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-2 text-center text-xs font-bold uppercase tracking-[0.08em] text-white sm:w-auto">Kelola Nilai Akhir</a>
                </div>

                @if ($ringkasanEkskul->isEmpty())
                    <p class="mt-6 rounded-eksis-input bg-eksis-canvas p-5 text-sm leading-6 text-eksis-muted">Belum ada data anggota untuk direkap.</p>
                @else
                    <div class="mt-6 overflow-x-auto">
                        <table class="min-w-full overflow-hidden rounded-eksis-card text-left">
                            <thead class="bg-eksis-canvas text-xs font-semibold uppercase tracking-[0.08em] text-eksis-slate">
                                <tr>
                                    <th class="px-4 py-3">Siswa</th>
                                    <th class="px-4 py-3">Ekskul</th>
                                    <th class="px-4 py-3 text-center">Hadir</th>
                                    <th class="px-4 py-3 text-center">Kehadiran</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-eksis-line/20 bg-white">
                                @forelse ($anggotaRows as $item)
                                    <tr>
                                        <td class="px-4 py-4">
                                            <div class="font-semibold text-eksis-ink">{{ $item['siswa']->name }}</div>
                                            <div class="text-sm text-eksis-muted">{{ $item['siswa']->nis }}</div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-eksis-slate">{{ $item['ekskul']->nama }}</td>
                                        <td class="px-4 py-4 text-center text-sm text-eksis-slate">{{ $item['hadir'] }} / {{ $item['total_kegiatan'] }}</td>
                                        <td class="px-4 py-4 text-center text-sm text-eksis-slate">{{ $item['persentase_kehadiran'] }}%</td>
                                        <td class="px-4 py-4 text-center">
                                            @if ($item['kurang_aktif'])
                                                <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">Kurang Aktif</span>
                                            @else
                                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Aktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-4 py-4 text-sm text-eksis-muted" colspan="5">Belum ada anggota aktif di ekskul binaan Anda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
