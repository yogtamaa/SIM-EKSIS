<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan Absensi QR') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-100">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            <div id="scan-message" class="hidden p-4 text-sm rounded-lg border"></div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">
                    @if ($kegiatan->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada kegiatan tersedia. Pembina harus membuat kegiatan sebelum absensi QR dimulai.') }}</p>
                    @else
                        <div>
                            <x-input-label for="kegiatan_id" :value="__('Kegiatan')" />
                            <select id="kegiatan_id" name="kegiatan_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                @foreach ($kegiatan as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->ekstrakurikuler->nama }} - {{ $item->nama_kegiatan }} ({{ $item->tanggal->format('d/m/Y') }} {{ \Illuminate\Support\Carbon::parse($item->jam)->format('H:i') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div id="reader" class="w-full min-h-[280px] rounded-lg border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center text-sm text-gray-500">
                                    {{ __('Kamera scanner siap dimuat.') }}
                                </div>

                                <div class="flex flex-wrap gap-3">
                                    <x-primary-button type="button" id="start-scan">
                                        {{ __('Mulai Scan Kamera') }}
                                    </x-primary-button>
                                    <x-secondary-button type="button" id="stop-scan">
                                        {{ __('Berhenti') }}
                                    </x-secondary-button>
                                </div>
                            </div>

                            <div>
                                <form id="manual-scan-form" method="POST" action="{{ route('sekretaris.absensi.store') }}" class="space-y-4">
                                    @csrf
                                    <input type="hidden" name="kegiatan_id" id="manual_kegiatan_id" value="{{ $kegiatan->first()->id }}">

                                    <div>
                                        <x-input-label for="qr_code" :value="__('Input QR Code Manual')" />
                                        <textarea id="qr_code" name="qr_code" rows="6" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm font-mono text-sm" required placeholder="Tempel hasil QR Code siswa di sini"></textarea>
                                        <x-input-error :messages="$errors->get('qr_code')" class="mt-2" />
                                    </div>

                                    <x-primary-button>
                                        {{ __('Simpan Absensi') }}
                                    </x-primary-button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($kegiatan->isNotEmpty())
        <script src="https://unpkg.com/html5-qrcode" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const kegiatanSelect = document.getElementById('kegiatan_id');
                const manualKegiatan = document.getElementById('manual_kegiatan_id');
                const manualForm = document.getElementById('manual-scan-form');
                const qrCodeInput = document.getElementById('qr_code');
                const messageBox = document.getElementById('scan-message');
                const startButton = document.getElementById('start-scan');
                const stopButton = document.getElementById('stop-scan');
                let scanner = null;
                let isSubmitting = false;

                kegiatanSelect.addEventListener('change', () => {
                    manualKegiatan.value = kegiatanSelect.value;
                });

                const showMessage = (message, isError = false) => {
                    messageBox.textContent = message;
                    messageBox.className = isError
                        ? 'p-4 text-sm rounded-lg border text-red-800 bg-red-50 border-red-100'
                        : 'p-4 text-sm rounded-lg border text-emerald-800 bg-emerald-50 border-emerald-100';
                };

                const submitScan = async (qrCode) => {
                    if (isSubmitting) {
                        return;
                    }

                    isSubmitting = true;
                    const response = await fetch(@json(route('sekretaris.absensi.store')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },
                        body: JSON.stringify({
                            kegiatan_id: kegiatanSelect.value,
                            qr_code: qrCode,
                        }),
                    });

                    const payload = await response.json();
                    showMessage(payload.message || 'Absensi berhasil dicatat.', !response.ok);
                    isSubmitting = false;
                };

                manualForm.addEventListener('submit', () => {
                    manualKegiatan.value = kegiatanSelect.value;
                });

                startButton.addEventListener('click', async () => {
                    if (!window.Html5Qrcode) {
                        showMessage('Scanner kamera belum tersedia. Gunakan input manual QR Code.', true);
                        return;
                    }

                    if (!scanner) {
                        scanner = new Html5Qrcode('reader');
                    }

                    try {
                        await scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 240, height: 240 } },
                            (decodedText) => {
                                qrCodeInput.value = decodedText;
                                submitScan(decodedText);
                            }
                        );
                        showMessage('Scanner kamera aktif.');
                    } catch (error) {
                        showMessage('Kamera tidak bisa diakses. Gunakan input manual QR Code.', true);
                    }
                });

                stopButton.addEventListener('click', async () => {
                    if (scanner) {
                        await scanner.stop().catch(() => {});
                        showMessage('Scanner kamera dihentikan.');
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
