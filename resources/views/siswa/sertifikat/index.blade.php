<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink">
            {{ __('Sertifikat Prestasi') }}
        </h2>
    </x-slot>

    @php
        $jumlahPending = $sertifikat->where('status', \App\Models\Sertifikat::STATUS_PENDING)->count();
        $jumlahDisetujui = $sertifikat->where('status', \App\Models\Sertifikat::STATUS_DISETUJUI)->count();
        $jumlahDitolak = $sertifikat->where('status', \App\Models\Sertifikat::STATUS_DITOLAK)->count();
    @endphp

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
                            Validasi Prestasi
                        </span>
                        <h1 class="mt-5 max-w-3xl text-2xl font-bold leading-tight sm:text-3xl lg:text-4xl">
                            Unggah sertifikat dan pantau status validasinya.
                        </h1>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-eksis-sky">
                            Sertifikat yang disetujui Kesiswaan otomatis tampil di e-portofolio. Sertifikat yang ditolak bisa dilihat alasannya di riwayat.
                        </p>
                    </div>

                    <div class="grid w-full grid-cols-3 gap-2 lg:w-[360px]">
                        <div class="rounded-eksis-card bg-white/10 p-3 text-center">
                            <p class="text-2xl font-bold text-white">{{ $jumlahPending }}</p>
                            <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-eksis-sky">Pending</p>
                        </div>
                        <div class="rounded-eksis-card bg-white/10 p-3 text-center">
                            <p class="text-2xl font-bold text-white">{{ $jumlahDisetujui }}</p>
                            <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-eksis-sky">Disetujui</p>
                        </div>
                        <div class="rounded-eksis-card bg-white/10 p-3 text-center">
                            <p class="text-2xl font-bold text-white">{{ $jumlahDitolak }}</p>
                            <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-eksis-sky">Ditolak</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid min-w-0 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(340px,.9fr)]">
                <div class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">Upload</p>
                        <h3 class="mt-2 text-xl font-bold text-eksis-ink">Tambah Sertifikat</h3>
                        <p class="mt-2 text-sm leading-6 text-eksis-muted">Isi detail prestasi dan unggah berkas PDF/JPG/PNG untuk divalidasi Kesiswaan.</p>
                    </div>

                    <form method="POST" action="{{ route('siswa.sertifikat.store') }}" enctype="multipart/form-data" class="mt-5 space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <x-input-label for="kategori" :value="__('Kategori')" />
                                <x-text-input id="kategori" class="mt-1 block w-full rounded-eksis-input border-gray-300 focus:border-[#276485] focus:ring-[#276485]" type="text" name="kategori" :value="old('kategori')" required placeholder="Akademik / Non-akademik" />
                                <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tingkat_lomba" :value="__('Tingkat Lomba')" />
                                <x-text-input id="tingkat_lomba" class="mt-1 block w-full rounded-eksis-input border-gray-300 focus:border-[#276485] focus:ring-[#276485]" type="text" name="tingkat_lomba" :value="old('tingkat_lomba')" required placeholder="Sekolah / Kota / Provinsi" />
                                <x-input-error :messages="$errors->get('tingkat_lomba')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tahun" :value="__('Tahun')" />
                                <x-text-input id="tahun" class="mt-1 block w-full rounded-eksis-input border-gray-300 focus:border-[#276485] focus:ring-[#276485]" type="number" name="tahun" :value="old('tahun', now()->year)" min="2000" max="{{ now()->year }}" required />
                                <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="file" :value="__('File Sertifikat')" />
                            <label for="file" class="mt-1 flex cursor-pointer flex-col items-center justify-center rounded-eksis-card border-2 border-dashed border-eksis-line/60 bg-eksis-ice/50 px-4 py-8 text-center transition hover:border-eksis-teal hover:bg-eksis-teal/10">
                                <svg class="h-11 w-11 text-[#276485]" fill="none" stroke="currentColor" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M14 6h13l9 9v27H14V6Zm13 0v9h9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M20 27h10M20 33h7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span class="mt-4 text-sm font-bold text-eksis-ink">Pilih berkas sertifikat</span>
                                <span class="mt-1 text-xs text-eksis-muted" id="file-name-display">PDF, JPG, JPEG, atau PNG. Maksimal 5MB.</span>
                                <input id="file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="sr-only">
                            </label>
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>

                        <button type="submit" class="inline-flex min-h-[52px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-5 py-3 text-sm font-bold text-white shadow-eksis-soft transition hover:bg-eksis-ink focus:outline-none focus:ring-2 focus:ring-[#276485] focus:ring-offset-2 sm:w-auto">
                            Upload Sertifikat
                        </button>
                    </form>

                    <script>
                        document.getElementById('file')?.addEventListener('change', function(e) {
                            const fileName = e.target.files[0]?.name || 'Tidak ada file terpilih';
                            document.getElementById('file-name-display').textContent = 'Terpilih: ' + fileName;
                        });
                    </script>
                </div>

                <div class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                    <div class="flex min-w-0 flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">E-Portofolio</p>
                            <h3 class="mt-2 text-xl font-bold text-eksis-ink">Prestasi Disetujui</h3>
                        </div>
                        <a href="{{ route('siswa.portofolio.index') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-eksis-input bg-eksis-teal px-4 py-2 text-xs font-bold uppercase tracking-[0.12em] text-eksis-navy transition hover:bg-eksis-cyan">
                            Buka Portofolio
                        </a>
                    </div>

                    @if ($portofolio->isEmpty())
                        <div class="mt-5 rounded-eksis-card border border-dashed border-eksis-line bg-eksis-ice/60 p-8 text-center">
                            <p class="text-sm font-semibold text-eksis-muted">{{ __('Belum ada sertifikat yang disetujui.') }}</p>
                        </div>
                    @else
                        <div class="mt-5 space-y-3">
                            @foreach ($portofolio as $item)
                                <article class="rounded-eksis-card border border-eksis-line/20 bg-eksis-ice/60 p-4">
                                    <h4 class="break-words text-base font-bold text-eksis-ink">{{ $item->kategori }}</h4>
                                    <p class="mt-1 text-sm text-eksis-muted">{{ $item->tingkat_lomba }} / {{ $item->tahun }}</p>
                                    <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                                        <a href="{{ route('siswa.sertifikat.view', $item) }}" target="_blank" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-2 text-sm font-bold text-white transition hover:bg-eksis-ink">
                                            Lihat File
                                        </a>
                                        <a href="{{ route('siswa.sertifikat.download', $item) }}" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-eksis-input border border-eksis-line bg-white px-4 py-2 text-sm font-bold text-eksis-slate transition hover:bg-eksis-ice">
                                            Unduh
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">Riwayat</p>
                    <h3 class="mt-2 text-xl font-bold text-eksis-ink">Status Sertifikat</h3>
                </div>

                @if ($sertifikat->isEmpty())
                    <div class="mt-5 rounded-eksis-card border border-dashed border-eksis-line bg-eksis-ice/60 p-8 text-center">
                        <p class="text-sm font-semibold text-eksis-muted">{{ __('Belum ada sertifikat yang diunggah.') }}</p>
                    </div>
                @else
                    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($sertifikat as $item)
                            @php
                                $statusClass = match ($item->status) {
                                    \App\Models\Sertifikat::STATUS_DISETUJUI => 'bg-eksis-success/15 text-eksis-ink',
                                    \App\Models\Sertifikat::STATUS_DITOLAK => 'bg-red-50 text-red-700',
                                    default => 'bg-eksis-warning/20 text-eksis-ink',
                                };
                                $statusLabel = ucfirst($item->status);
                            @endphp

                            <article class="flex min-w-0 flex-col rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-soft">
                                <div class="flex min-w-0 items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="break-words text-lg font-bold text-eksis-ink">{{ $item->kategori }}</h4>
                                        <p class="mt-1 text-sm text-eksis-muted">{{ $item->tingkat_lomba }} / {{ $item->tahun }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em] {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>

                                <dl class="mt-5 space-y-3 text-sm">
                                    <div>
                                        <dt class="font-bold text-eksis-ink">Validator</dt>
                                        <dd class="mt-1 break-words text-eksis-muted">{{ $item->validator?->name ?: '-' }}</dd>
                                    </div>
                                    @if ($item->status === \App\Models\Sertifikat::STATUS_DITOLAK)
                                        <div class="rounded-eksis-card border border-red-100 bg-red-50 p-3">
                                            <dt class="font-bold text-red-700">Alasan Penolakan</dt>
                                            <dd class="mt-1 break-words text-sm leading-6 text-red-700">{{ $item->alasan_penolakan ?: '-' }}</dd>
                                        </div>
                                    @endif
                                </dl>

                                <div class="mt-5 flex-1"></div>
                                <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                                    <a href="{{ route('siswa.sertifikat.view', $item) }}" target="_blank" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-2 text-sm font-bold text-white transition hover:bg-eksis-ink">
                                        Lihat File
                                    </a>
                                    <a href="{{ route('siswa.sertifikat.download', $item) }}" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-eksis-input border border-eksis-line bg-white px-4 py-2 text-sm font-bold text-eksis-slate transition hover:bg-eksis-ice">
                                        Unduh
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
