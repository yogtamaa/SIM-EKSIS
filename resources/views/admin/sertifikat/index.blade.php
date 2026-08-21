<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink">
            {{ __('Validasi Sertifikat Prestasi') }}
        </h2>
    </x-slot>

    <div class="min-w-0 overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-100">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-eksis-panel border border-eksis-line/20 bg-white shadow-eksis-card">
                <div class="p-6">
                    @if ($sertifikat->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada sertifikat untuk divalidasi.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Siswa') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Sertifikat') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Berkas') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Alasan') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($sertifikat as $item)
                                        @php
                                            $extension = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION));
                                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
                                            $viewUrl = route('admin.sertifikat.view', $item);
                                            $downloadUrl = route('admin.sertifikat.download', $item);
                                        @endphp
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-gray-900">{{ $item->siswa->name }}</div>
                                                <div class="text-sm text-gray-500">NIS: {{ $item->siswa->nis }}</div>
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-gray-900">{{ $item->kategori }}</div>
                                                <div class="text-sm text-gray-600">{{ $item->tingkat_lomba }} / {{ $item->tahun }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-center">
                                                <div class="flex flex-col items-center justify-center gap-1">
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
                                                    <div class="flex items-center gap-1.5 mt-1">
                                                        <button type="button" onclick="openPreviewModal('{{ $viewUrl }}', '{{ $downloadUrl }}', '{{ $isImage ? 'image' : 'pdf' }}')" class="text-xs font-semibold text-[#276485] hover:underline">Preview</button>
                                                        <span class="text-gray-300 text-xs">|</span>
                                                        <a href="{{ $downloadUrl }}" class="text-xs font-semibold text-gray-600 hover:underline">Unduh</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-center">
                                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full 
                                                    {{ $item->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->alasan_penolakan ?: '-' }}</td>
                                            <td class="px-4 py-4 text-center">
                                                @if ($item->status === \App\Models\Sertifikat::STATUS_PENDING)
                                                    <div class="flex flex-col gap-2 items-center">
                                                        <form method="POST" action="{{ route('admin.sertifikat.approve', $item) }}" class="w-full">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="inline-flex min-h-[36px] w-full items-center justify-center rounded-eksis-input bg-eksis-success px-3 py-1.5 text-xs font-bold text-eksis-ink shadow-sm transition hover:bg-emerald-300">
                                                                {{ __('Setujui') }}
                                                            </button>
                                                        </form>

                                                        <form method="POST" action="{{ route('admin.sertifikat.reject', $item) }}" class="w-full space-y-1.5">
                                                            @csrf
                                                            @method('PATCH')
                                                            <textarea name="alasan_penolakan" rows="1.5" class="block w-full rounded-eksis-input border-gray-300 text-xs shadow-sm focus:border-[#276485] focus:ring-[#276485]" required placeholder="Alasan penolakan"></textarea>
                                                            <button type="submit" class="inline-flex min-h-[36px] w-full items-center justify-center rounded-eksis-input border border-red-200 bg-red-50 px-3 py-1 text-xs font-bold text-red-700 shadow-sm transition hover:bg-red-100">
                                                                {{ __('Tolak') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <div class="text-xs text-gray-500">
                                                        {{ __('Divalidasi oleh') }}<br/>
                                                        <span class="font-medium text-gray-700">{{ $item->validator?->name ?: '-' }}</span>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Reusable Preview Modal -->
    <div id="preview-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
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
