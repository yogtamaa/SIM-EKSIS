<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink">
            {{ __('Katalog Ekstrakurikuler') }}
        </h2>
    </x-slot>

    <div class="min-w-0 overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="mx-auto max-w-7xl space-y-5 lg:space-y-7">
            @if (session('success'))
                <div class="rounded-eksis-card border border-eksis-success/25 bg-eksis-success/10 px-4 py-3 text-sm font-semibold text-eksis-ink shadow-eksis-soft">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-eksis-card border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 shadow-eksis-soft">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-eksis-hero bg-eksis-navy p-6 text-white shadow-eksis-panel sm:p-8 lg:p-10">
                <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="min-w-0">
                        <span class="inline-flex rounded-full bg-eksis-teal px-4 py-2 text-[10px] font-bold uppercase tracking-[0.14em] text-eksis-navy">
                            Pendaftaran Ekskul
                        </span>
                        <h1 class="mt-5 max-w-3xl text-2xl font-bold leading-tight sm:text-3xl lg:text-4xl">
                            Pilih ekstrakurikuler yang sesuai minatmu.
                        </h1>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-eksis-sky">
                            Kamu bisa memiliki maksimal dua pilihan dengan status pending atau diterima. Pendaftaran baru menunggu validasi Pembina.
                        </p>
                    </div>

                    <div class="rounded-eksis-panel border border-white/10 bg-white/10 p-4 text-sm text-eksis-sky lg:w-[300px]">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-eksis-teal">Batas Pilihan</p>
                        <p class="mt-3 text-3xl font-bold text-white">2</p>
                        <p class="mt-1 leading-6">Maksimal ekskul pending atau diterima.</p>
                    </div>
                </div>
            </section>

            @if ($anggota->isNotEmpty())
                <section class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                    <div class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">QR Code Aktif</p>
                            <h3 class="mt-2 text-xl font-bold text-eksis-ink">Akses absensi ekskul</h3>
                        </div>
                        <p class="text-sm text-eksis-muted">QR permanen akun siswa.</p>
                    </div>

                    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($anggota as $item)
                            <article class="rounded-eksis-card border border-eksis-line/20 bg-eksis-ice/60 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="break-words text-base font-bold text-eksis-ink">{{ $item->ekstrakurikuler->nama }}</h4>
                                        <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Anggota Aktif</p>
                                    </div>
                                </div>
                                <div class="mt-4 flex justify-center rounded-eksis-card border border-eksis-line/20 bg-white p-4" aria-label="QR Code {{ $item->ekstrakurikuler->nama }}">
                                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(180)->margin(1)->generate($item->qr_code) !!}
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                <div class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">Katalog</p>
                        <h3 class="mt-2 text-xl font-bold text-eksis-ink">Daftar Ekstrakurikuler</h3>
                    </div>
                    <p class="text-sm text-eksis-muted">Pilih ekskul, lalu tunggu validasi Pembina.</p>
                </div>

                @if ($ekskuls->isEmpty())
                    <div class="mt-5 rounded-eksis-card border border-dashed border-eksis-line bg-eksis-ice/60 p-8 text-center">
                        <p class="text-sm font-semibold text-eksis-muted">{{ __('Belum ada ekstrakurikuler tersedia.') }}</p>
                    </div>
                @else
                    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($ekskuls as $ekskul)
                            @php
                                $status = $pendaftaran->get($ekskul->id)?->status;
                                $statusClass = match ($status) {
                                    'diterima' => 'bg-eksis-success/15 text-eksis-ink',
                                    'ditolak' => 'bg-red-50 text-red-700',
                                    'pending' => 'bg-eksis-warning/20 text-eksis-ink',
                                    default => 'bg-eksis-ice text-eksis-muted',
                                };
                                $statusLabel = $status ? ucfirst($status) : 'Belum daftar';
                            @endphp

                            <article class="flex min-w-0 flex-col rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-soft transition hover:border-eksis-teal/50">
                                <div class="flex min-w-0 items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="break-words text-lg font-bold text-eksis-ink">{{ $ekskul->nama }}</h4>
                                        <p class="mt-2 line-clamp-3 text-sm leading-6 text-eksis-muted">{{ $ekskul->deskripsi ?: 'Deskripsi belum tersedia.' }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em] {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>

                                <dl class="mt-5 space-y-3 text-sm">
                                    <div class="flex gap-3">
                                        <dt class="w-20 shrink-0 font-bold text-eksis-ink">Pembina</dt>
                                        <dd class="min-w-0 break-words text-eksis-muted">{{ $ekskul->pembina?->name ?: '-' }}</dd>
                                    </div>
                                    <div class="flex gap-3">
                                        <dt class="w-20 shrink-0 font-bold text-eksis-ink">Jadwal</dt>
                                        <dd class="min-w-0 break-words text-eksis-muted">{{ $ekskul->jadwal }}</dd>
                                    </div>
                                    <div class="flex gap-3">
                                        <dt class="w-20 shrink-0 font-bold text-eksis-ink">Lokasi</dt>
                                        <dd class="min-w-0 break-words text-eksis-muted">{{ $ekskul->lokasi }}</dd>
                                    </div>
                                    <div class="flex gap-3">
                                        <dt class="w-20 shrink-0 font-bold text-eksis-ink">Kuota</dt>
                                        <dd class="min-w-0 text-eksis-muted">{{ $ekskul->kuota }} siswa</dd>
                                    </div>
                                </dl>

                                <div class="mt-5 flex-1"></div>

                                @if (! $status)
                                    <form method="POST" action="{{ route('siswa.pendaftaran.store', $ekskul) }}" class="mt-5">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-[48px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-5 py-3 text-sm font-bold text-white shadow-eksis-soft transition hover:bg-eksis-ink focus:outline-none focus:ring-2 focus:ring-[#276485] focus:ring-offset-2">
                                            Daftar Ekskul
                                        </button>
                                    </form>
                                @else
                                    <div class="mt-5 rounded-eksis-input border border-eksis-line/30 bg-eksis-ice px-4 py-3 text-center text-sm font-semibold text-eksis-muted">
                                        Pendaftaran sudah tercatat
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
