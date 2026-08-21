<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink no-print">
            {{ __('Portofolio Prestasi') }}
        </h2>
    </x-slot>

    <div class="min-w-0 overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="overflow-hidden rounded-eksis-panel border border-eksis-line/20 bg-white shadow-eksis-card no-print-area">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $siswa->name }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ __('NIS:') }} {{ $siswa->nis }}</p>
                        </div>
                        <div class="text-sm text-gray-600 flex flex-col items-end gap-2">
                            <div>{{ __('Prestasi tervalidasi:') }} <span class="font-semibold text-gray-900">{{ $portofolio->count() }}</span></div>
                            @if (!$portofolio->isEmpty())
                                <button onclick="window.print()" class="no-print inline-flex items-center rounded-eksis-input bg-eksis-navy px-3 py-1.5 text-xs font-bold uppercase tracking-[0.12em] text-white transition hover:bg-eksis-ink">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    Cetak Portofolio
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Print Section Header (Only visible in Print mode) -->
            <div class="hidden print:block mb-6 border-b-2 border-gray-800 pb-4 text-center">
                <h1 class="text-2xl font-bold uppercase tracking-wide">SIM-EKSIS</h1>
                <h2 class="text-lg font-semibold uppercase tracking-wide text-gray-700">Laporan E-Portofolio Prestasi Siswa</h2>
                <div class="mt-4 flex justify-between text-left text-sm max-w-xl mx-auto border p-4 rounded bg-gray-50">
                    <div>
                        <p><strong>Nama Siswa :</strong> {{ $siswa->name }}</p>
                        <p><strong>NIS        :</strong> {{ $siswa->nis }}</p>
                    </div>
                    <div>
                        <p><strong>Tanggal Cetak :</strong> {{ now()->translatedFormat('d F Y') }}</p>
                        <p><strong>Total Prestasi:</strong> {{ $portofolio->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-eksis-panel border border-eksis-line/20 bg-white shadow-eksis-card" id="print-area">
                <div class="p-6">
                    @if ($portofolio->isEmpty())
                        <p class="text-sm text-gray-500 no-print">{{ __('Siswa ini belum memiliki prestasi tervalidasi.') }}</p>
                        <p class="text-sm text-gray-500 hidden print:block text-center">{{ __('Belum ada prestasi tervalidasi.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Kategori') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Tingkat Lomba') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Tahun') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Validator') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider no-print">{{ __('Berkas') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider no-print">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($portofolio as $item)
                                        @php
                                            $extension = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
                                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
                                            $viewUrl = route('admin.sertifikat.view', $item);
                                            $downloadUrl = route('admin.sertifikat.download', $item);
                                        @endphp
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-4 font-semibold text-gray-900">{{ $item->kategori }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->tingkat_lomba }}</td>
                                            <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item->tahun }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->validator?->name ?: '-' }}</td>
                                            <td class="px-4 py-4 text-center no-print">
                                                <div class="flex items-center justify-center">
                                                    @if ($isImage)
                                                        <img src="{{ $viewUrl }}" 
                                                             onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', 'image')"
                                                             class="h-10 w-10 object-cover rounded cursor-pointer border border-gray-200 hover:opacity-85 hover:scale-105 transition duration-150" 
                                                             title="Klik untuk preview" />
                                                    @else
                                                        <div onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', 'pdf')" 
                                                             class="h-10 w-10 bg-rose-50 text-rose-600 rounded flex flex-col items-center justify-center text-[10px] font-bold cursor-pointer border border-rose-200 hover:bg-rose-100 transition duration-150" 
                                                             title="Klik untuk preview PDF">
                                                            <span>PDF</span>
                                                            <svg class="w-3.5 h-3.5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-center text-sm space-x-2 no-print">
                                                <button type="button" 
                                                        onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', '{{ $isImage ? 'image' : 'pdf' }}')" 
                                                        class="font-semibold text-[#276485] hover:text-eksis-navy">
                                                    {{ __('Preview') }}
                                                </button>
                                                <span class="text-gray-300">|</span>
                                                <a href="{{ $downloadUrl }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                                    {{ __('Unduh') }}
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Print Signature (Only visible in Print mode) -->
            <div class="hidden print:block mt-16">
                <div class="flex justify-between items-center text-sm px-12">
                    <div>
                        <!-- Left Placeholder -->
                    </div>
                    <div class="text-center">
                        <p>Mengetahui,</p>
                        <p class="text-gray-600 mt-1">Kepala Sekolah / Kesiswaan</p>
                        <div class="h-20"></div>
                        <p class="font-bold underline">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">Validator SIM-EKSIS</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reusable Preview Modal -->
    <div id="preview-modal" class="fixed inset-0 z-50 hidden no-print" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" onclick="closePreviewModal()"></div>
            
            <div class="relative bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all flex flex-col" style="width: 90vw; height: 85vh; max-width: none;">
                <div class="bg-gray-50 px-4 py-3 border-b flex justify-between items-center flex-none">
                    <h3 class="text-lg font-semibold text-gray-900" id="modal-title">Preview Berkas Sertifikat</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-500 focus:outline-none" onclick="closePreviewModal()">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-2 bg-gray-100 flex justify-center items-center flex-1 min-h-0 overflow-hidden" id="modal-body-content" style="flex: 1 1 auto; min-height: 0; overflow: hidden;">
                    <!-- Dynamic iframe / img content will be loaded here -->
                </div>
                <div class="bg-gray-50 px-4 py-3 border-t flex justify-end gap-3 flex-none">
                    <a id="modal-download-btn" href="#" class="inline-flex justify-center rounded-eksis-input border border-transparent bg-eksis-navy px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-eksis-ink">
                        Unduh Berkas
                    </a>
                    <button type="button" class="inline-flex justify-center px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 transition" onclick="closePreviewModal()">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Styles and Scripts for Printing & Preview -->
    <style>
        @media print {
            body {
                background-color: white !important;
                color: black !important;
            }
            .no-print, nav, header, button, .no-print-area {
                display: none !important;
            }
            .py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
            .max-w-7xl {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .shadow-sm, .border-gray-100 {
                box-shadow: none !important;
                border: none !important;
            }
            .sm\:rounded-lg {
                border-radius: 0 !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            th, td {
                border: 1px solid #ccc !important;
                padding: 10px !important;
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
                bodyContent.innerHTML = `<img src="${url}" class="max-w-full max-h-full object-contain rounded shadow" style="max-width: 100%; max-height: 100%;" alt="Preview Sertifikat" />`;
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
