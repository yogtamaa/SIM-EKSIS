<x-app-layout>
    <x-slot name="header">
        Scan Absensi QR
    </x-slot>

    <div class="px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="mb-6 lg:mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal">Presensi Lapangan</p>
            <h1 class="mt-2 text-2xl font-semibold leading-tight text-eksis-ink sm:text-3xl">Scan QR anggota ekskul</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-eksis-muted">Pilih kegiatan, aktifkan kamera, lalu arahkan ke QR siswa. Input manual tetap tersedia saat kamera tidak stabil.</p>
        </div>

        <div class="space-y-4">
            @if ($errors->any())
                <div class="rounded-eksis-card border border-red-200 bg-red-50 p-4 text-sm text-red-800 shadow-eksis-card">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="rounded-eksis-card border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800 shadow-eksis-card">
                    {{ session('success') }}
                </div>
            @endif

            <div id="scan-message" class="hidden rounded-eksis-card border p-4 text-sm font-semibold shadow-eksis-card"></div>
        </div>

        @if ($kegiatan->isEmpty())
            <section class="mt-6 rounded-eksis-card border-l-4 border-eksis-teal bg-eksis-teal/10 p-6 shadow-eksis-card sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-teal">Belum siap</p>
                <h2 class="mt-4 text-xl font-bold text-eksis-ink">Belum ada kegiatan tersedia</h2>
                <p class="mt-3 text-sm leading-6 text-eksis-slate">Pembina harus membuat kegiatan sebelum absensi QR dimulai.</p>
            </section>
        @else
            <div class="mt-6 grid gap-5 xl:grid-cols-12 xl:gap-8">
                <section class="rounded-eksis-card bg-white p-5 shadow-eksis-card sm:p-6 xl:col-span-5">
                    <label for="kegiatan_id" class="block text-xs font-semibold uppercase tracking-[0.12em] text-eksis-slate">Kegiatan</label>
                    <select id="kegiatan_id" name="kegiatan_id" class="mt-2 block min-h-[52px] w-full rounded-eksis-input border border-eksis-line/40 bg-eksis-canvas px-4 py-3 text-base font-semibold text-eksis-ink shadow-sm focus:border-[#276485] focus:ring-[#276485]" required>
                        @foreach ($kegiatan as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->ekstrakurikuler->nama }} - {{ $item->nama_kegiatan }} ({{ $item->tanggal->format('d/m/Y') }} {{ \Illuminate\Support\Carbon::parse($item->jam)->format('H:i') }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-3 text-xs leading-5 text-eksis-muted">Pastikan kegiatan sesuai sebelum mulai scan agar absensi tercatat pada sesi yang benar.</p>
                </section>

                <section class="rounded-eksis-card bg-eksis-navy p-5 text-white shadow-eksis-card sm:p-6 xl:col-span-7">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#7ea7cd]">Kamera Scanner</p>
                            <h2 class="mt-2 text-2xl font-semibold">Arahkan kamera ke QR siswa</h2>
                        </div>
                        <span class="inline-flex w-fit rounded-full bg-eksis-teal px-3 py-1 text-[11px] font-bold uppercase text-eksis-navy">Siap Scan</span>
                    </div>

                    <div id="reader" class="mt-5 flex min-h-[360px] w-full items-center justify-center overflow-hidden rounded-eksis-card border border-white/10 bg-[#062f49] text-center text-sm font-semibold leading-6 text-[#7ea7cd] shadow-inner sm:min-h-[420px] xl:min-h-[500px]">
                        Kamera scanner siap dimuat.
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <button type="button" id="start-scan" class="inline-flex min-h-[60px] items-center justify-center rounded-eksis-card bg-eksis-teal px-5 py-4 text-base font-bold text-eksis-navy shadow-[0_10px_20px_rgba(76,177,183,.25)] transition hover:bg-eksis-cyan focus:outline-none focus:ring-2 focus:ring-eksis-cyan focus:ring-offset-2 focus:ring-offset-eksis-navy">
                            Mulai Scan Kamera
                        </button>
                        <button type="button" id="stop-scan" class="inline-flex min-h-[60px] items-center justify-center rounded-eksis-card border border-white/15 bg-white/10 px-5 py-4 text-base font-bold text-white transition hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-eksis-navy">
                            Berhenti
                        </button>
                    </div>
                </section>

                <section class="rounded-eksis-card bg-gradient-to-br from-white to-eksis-ice p-5 shadow-eksis-card sm:p-6 xl:col-span-5">
                    <form id="manual-scan-form" method="POST" action="{{ route('sekretaris.absensi.store') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="kegiatan_id" id="manual_kegiatan_id" value="{{ $kegiatan->first()->id }}">

                        <div>
                            <label for="qr_code" class="block text-xs font-semibold uppercase tracking-[0.12em] text-eksis-slate">Input QR Code Manual</label>
                            <textarea id="qr_code" name="qr_code" rows="7" class="mt-2 block w-full rounded-eksis-card border border-eksis-line/40 bg-white p-4 font-mono text-base leading-6 text-eksis-ink shadow-sm placeholder:text-eksis-line focus:border-[#276485] focus:ring-[#276485]" required placeholder="Tempel hasil QR Code siswa di sini"></textarea>
                            <x-input-error :messages="$errors->get('qr_code')" class="mt-2" />
                        </div>

                        <button type="submit" class="inline-flex min-h-[60px] w-full items-center justify-center rounded-eksis-card bg-eksis-navy px-5 py-4 text-base font-bold text-white shadow-[0_10px_20px_rgba(9,60,93,.20)] transition hover:bg-eksis-ink focus:outline-none focus:ring-2 focus:ring-[#276485] focus:ring-offset-2">
                            Simpan Absensi
                        </button>
                    </form>
                </section>

                <section class="rounded-eksis-card border-l-4 border-eksis-teal bg-eksis-teal/10 p-5 shadow-eksis-card sm:p-6 xl:col-span-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-teal">Catatan Operasional</p>
                    <h2 class="mt-4 text-xl font-bold text-eksis-ink">Scan di HP dibuat untuk satu tangan</h2>
                    <p class="mt-3 text-sm leading-6 text-eksis-slate">Area kamera dibuat penuh dan tombol utama minimal 60px agar mudah ditekan. Saat QR terbaca, kode otomatis masuk ke input manual dan absensi dikirim ke server.</p>
                </section>
            </div>
        @endif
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
                        ? 'rounded-eksis-card border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800 shadow-eksis-card'
                        : 'rounded-eksis-card border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800 shadow-eksis-card';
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
                            { fps: 10, qrbox: { width: 280, height: 280 } },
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
