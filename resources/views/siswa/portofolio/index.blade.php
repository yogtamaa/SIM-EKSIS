<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink no-print">
            {{ __('E-Portofolio Siswa') }}
        </h2>
    </x-slot>

    <div class="min-w-0 overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="mx-auto max-w-7xl space-y-5 lg:space-y-7">
            <section class="rounded-eksis-hero bg-eksis-navy p-6 text-white shadow-eksis-panel no-print-area sm:p-8 lg:p-10">
                <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="min-w-0">
                        <span class="inline-flex rounded-full bg-eksis-teal px-4 py-2 text-[10px] font-bold uppercase tracking-[0.14em] text-eksis-navy">
                            E-Portofolio
                        </span>
                        <h1 class="mt-5 max-w-3xl break-words text-2xl font-bold leading-tight sm:text-3xl lg:text-4xl">
                            Rekap prestasi tervalidasi.
                        </h1>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-eksis-sky">
                            Sertifikat yang sudah disetujui Kesiswaan tampil otomatis di halaman ini dan bisa dicetak sebagai portofolio siswa.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-2 lg:w-[360px]">
                        <div class="rounded-eksis-panel border border-white/10 bg-white/10 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-eksis-teal">Total Prestasi</p>
                            <p class="mt-3 text-4xl font-bold text-white">{{ $portofolio->count() }}</p>
                            <p class="mt-1 text-sm text-eksis-sky">Sertifikat disetujui.</p>
                        </div>
                        @if ($portofolio->isNotEmpty())
                            <button onclick="window.print()" class="inline-flex min-h-[52px] items-center justify-center rounded-eksis-input bg-eksis-teal px-5 py-3 text-sm font-bold text-eksis-navy shadow-eksis-soft transition hover:bg-eksis-cyan lg:self-end">
                                Cetak Portofolio
                            </button>
                        @endif
                    </div>
                </div>
            </section>

            <section class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card no-print-area sm:p-6">
                <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-eksis-teal text-2xl font-bold text-eksis-navy">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="break-words text-xl font-bold text-eksis-ink">{{ auth()->user()->name }}</h3>
                            <p class="mt-1 text-sm text-eksis-muted">NIS: {{ auth()->user()->nis ?: '-' }}</p>
                        </div>
                    </div>
                    <a href="{{ route('siswa.sertifikat.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input border border-[#276485]/20 bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.12em] text-[#276485] transition hover:bg-eksis-ice sm:w-auto">
                        Kelola Sertifikat
                    </a>
                </div>
            </section>

            <div class="hidden print:block mb-6 border-b-2 border-gray-800 pb-4 text-center">
                <h1 class="text-2xl font-bold uppercase tracking-wide">SIM-EKSIS</h1>
                <h2 class="text-lg font-semibold uppercase tracking-wide text-gray-700">Laporan E-Portofolio Prestasi Siswa</h2>
                <div class="mt-4 flex justify-between text-left text-sm max-w-xl mx-auto border p-4 rounded bg-gray-50">
                    <div>
                        <p><strong>Nama Siswa :</strong> {{ auth()->user()->name }}</p>
                        <p><strong>NIS        :</strong> {{ auth()->user()->nis }}</p>
                    </div>
                    <div>
                        <p><strong>Tanggal Cetak :</strong> {{ now()->translatedFormat('d F Y') }}</p>
                        <p><strong>Total Prestasi:</strong> {{ $portofolio->count() }}</p>
                    </div>
                </div>
            </div>

            <section class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6" id="print-area">
                <div class="min-w-0 no-print">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">Daftar Prestasi</p>
                    <h3 class="mt-2 text-xl font-bold text-eksis-ink">Sertifikat Disetujui</h3>
                </div>

                @if ($portofolio->isEmpty())
                    <div class="mt-5 rounded-eksis-card border border-dashed border-eksis-line bg-eksis-ice/60 p-8 text-center no-print">
                        <p class="text-sm font-semibold text-eksis-muted">{{ __('Belum ada prestasi tervalidasi. Sertifikat yang disetujui Kesiswaan akan tampil di sini.') }}</p>
                        <a href="{{ route('siswa.sertifikat.index') }}" class="mt-5 inline-flex min-h-[44px] items-center justify-center rounded-eksis-input bg-eksis-navy px-5 py-2 text-sm font-bold text-white transition hover:bg-eksis-ink">
                            Upload Sertifikat
                        </a>
                    </div>
                    <p class="hidden text-center text-sm text-gray-500 print:block">{{ __('Belum ada prestasi tervalidasi.') }}</p>
                @else
                    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3 no-print">
                        @foreach ($portofolio as $item)
                            @php
                                $extension = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
                                $viewUrl = route('siswa.sertifikat.view', $item);
                                $downloadUrl = route('siswa.sertifikat.download', $item);
                            @endphp
                            <article class="flex min-w-0 flex-col rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-soft transition hover:border-eksis-teal/50">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <span class="inline-flex rounded-full bg-eksis-success/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-eksis-ink">Disetujui</span>
                                        <h4 class="mt-3 break-words text-lg font-bold text-eksis-ink">{{ $item->kategori }}</h4>
                                        <p class="mt-1 text-sm text-eksis-muted">{{ $item->tingkat_lomba }} / {{ $item->tahun }}</p>
                                    </div>
                                    <button type="button"
                                            onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', '{{ $isImage ? 'image' : 'pdf' }}')"
                                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-eksis-input border border-eksis-line/30 bg-eksis-ice text-xs font-bold text-[#276485] transition hover:bg-eksis-teal/10"
                                            title="Preview berkas">
                                        @if ($isImage)
                                            IMG
                                        @else
                                            PDF
                                        @endif
                                    </button>
                                </div>

                                <div class="mt-5 flex-1"></div>

                                <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                                    <button type="button"
                                            onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', '{{ $isImage ? 'image' : 'pdf' }}')"
                                            class="inline-flex min-h-[42px] flex-1 items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-2 text-sm font-bold text-white transition hover:bg-eksis-ink">
                                        Preview
                                    </button>
                                    <a href="{{ $downloadUrl }}" class="inline-flex min-h-[42px] flex-1 items-center justify-center rounded-eksis-input border border-eksis-line bg-white px-4 py-2 text-sm font-bold text-eksis-slate transition hover:bg-eksis-ice">
                                        Unduh
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="hidden print:block">
                        <table class="w-full border-collapse text-sm">
                            <thead>
                                <tr>
                                    <th class="border px-3 py-2 text-left">Kategori</th>
                                    <th class="border px-3 py-2 text-left">Tingkat Lomba</th>
                                    <th class="border px-3 py-2 text-center">Tahun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($portofolio as $item)
                                    <tr>
                                        <td class="border px-3 py-2 font-semibold">{{ $item->kategori }}</td>
                                        <td class="border px-3 py-2">{{ $item->tingkat_lomba }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $item->tahun }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <div class="hidden print:block mt-16">
                <div class="flex justify-between items-center text-sm px-12">
                    <div></div>
                    <div class="text-center">
                        <p>Mengetahui,</p>
                        <p class="text-gray-600 mt-1">Siswa Berprestasi</p>
                        <div class="h-20"></div>
                        <p class="font-bold underline">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">NIS. {{ auth()->user()->nis }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="preview-modal" class="fixed inset-0 z-50 hidden no-print" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" onclick="closePreviewModal()"></div>

            <div class="relative flex flex-col overflow-hidden rounded-eksis-panel bg-white text-left shadow-xl" style="width: 90vw; height: 85vh; max-width: none;">
                <div class="flex flex-none items-center justify-between border-b bg-eksis-ice px-4 py-3">
                    <h3 class="text-lg font-bold text-eksis-ink" id="modal-title">Preview Berkas Sertifikat</h3>
                    <button type="button" class="text-eksis-muted hover:text-eksis-ink focus:outline-none" onclick="closePreviewModal()">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex min-h-0 flex-1 items-center justify-center overflow-hidden bg-gray-100 p-2" id="modal-body-content">
                    <!-- Dynamic iframe / img content will be loaded here -->
                </div>
                <div class="flex flex-none justify-end gap-3 border-t bg-eksis-ice px-4 py-3">
                    <a id="modal-download-btn" href="#" class="inline-flex justify-center rounded-eksis-input border border-transparent bg-eksis-navy px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-eksis-ink">
                        Unduh Berkas
                    </a>
                    <button type="button" class="inline-flex justify-center rounded-eksis-input border border-eksis-line bg-white px-4 py-2 text-sm font-semibold text-eksis-slate shadow-sm transition hover:bg-white/80" onclick="closePreviewModal()">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body {
                background-color: white !important;
                color: black !important;
            }
            .no-print, nav, header, button, .no-print-area {
                display: none !important;
            }
            .print\:block {
                display: block !important;
            }
            .shadow-eksis-card, .shadow-eksis-panel, .shadow-eksis-soft {
                box-shadow: none !important;
            }
        }
    </style>

    <script>
        function openPreviewModal(url, downloadUrl, type) {
            const modal = document.getElementById('preview-modal');
            const bodyContent = document.getElementById('modal-body-content');
            const downloadBtn = document.getElementById('modal-download-btn');

            downloadBtn.href = downloadUrl;
            bodyContent.innerHTML = '<div class="text-sm text-gray-500">Memuat berkas...</div>';

            if (type === 'pdf') {
                bodyContent.innerHTML = `<iframe src="${url}" class="rounded border bg-white" style="width: 100%; height: 100%;" frameborder="0"></iframe>`;
            } else {
                bodyContent.innerHTML = `<img src="${url}" class="max-w-full max-h-full rounded object-contain shadow" alt="Preview Sertifikat" />`;
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closePreviewModal() {
            const modal = document.getElementById('preview-modal');
            const bodyContent = document.getElementById('modal-body-content');
            bodyContent.innerHTML = '';
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    </script>
</x-app-layout>
