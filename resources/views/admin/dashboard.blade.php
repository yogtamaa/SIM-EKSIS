<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink">
            {{ __('Dashboard Admin / Kesiswaan') }}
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
                        <span class="inline-flex rounded-full bg-eksis-teal px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-eksis-navy">
                            Prioritas Kesiswaan
                        </span>
                        <h1 class="mt-5 max-w-3xl text-2xl font-bold leading-tight sm:text-3xl lg:text-4xl">
                            Validasi sertifikat dan rapikan data master ekstrakurikuler.
                        </h1>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-eksis-sky">
                            Dashboard ini mengarah ke pekerjaan utama Admin: impor siswa, kelola ekskul, validasi prestasi, dan pantau portofolio siswa.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-2 lg:w-[360px] lg:grid-cols-1">
                        <a href="{{ route('admin.sertifikat.index') }}" class="inline-flex min-h-[52px] w-full items-center justify-center rounded-eksis-input bg-eksis-teal px-5 py-3 text-sm font-bold text-eksis-navy shadow-eksis-soft transition hover:bg-eksis-cyan">
                            Validasi Sertifikat
                        </a>
                        <a href="#impor-siswa" class="inline-flex min-h-[52px] w-full items-center justify-center rounded-eksis-input border border-white/20 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/15">
                            Impor Data Siswa
                        </a>
                    </div>
                </div>
            </section>

            <section class="grid min-w-0 gap-5 xl:grid-cols-[minmax(0,1.1fr)_minmax(320px,.9fr)]">
                <div id="impor-siswa" class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">Data Siswa</p>
                        <h3 class="mt-2 text-xl font-bold text-eksis-ink">Impor Data Siswa</h3>
                        <p class="mt-2 text-sm leading-6 text-eksis-muted">Unggah file Excel/CSV dengan kolom sesuai format. Akun siswa dibuat mengikuti skema user yang sudah ada.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        <label for="file-upload" class="flex cursor-pointer flex-col items-center justify-center rounded-eksis-card border-2 border-dashed border-eksis-line/60 bg-eksis-ice/50 px-4 py-8 text-center transition hover:border-eksis-teal hover:bg-eksis-teal/10">
                            <svg class="h-12 w-12 text-[#276485]" fill="none" stroke="currentColor" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h32a4 4 0 004-4V16m-16-8v8m0-8a9 9 0 11-18 0v8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="mt-4 text-sm font-bold text-eksis-ink">Pilih file Excel</span>
                            <span class="mt-1 text-xs text-eksis-muted" id="file-name-display">XLSX, XLS, atau CSV sampai 10MB</span>
                            <input id="file-upload" name="file" type="file" class="sr-only" accept=".xlsx,.xls,.csv" required>
                        </label>

                        <button type="submit" class="inline-flex min-h-[52px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-5 py-3 text-sm font-bold text-white shadow-eksis-soft transition hover:bg-eksis-ink sm:w-auto">
                            Impor Data Siswa
                        </button>
                    </form>

                    <script>
                        document.getElementById('file-upload')?.addEventListener('change', function(e) {
                            const fileName = e.target.files[0]?.name || 'Tidak ada file terpilih';
                            document.getElementById('file-name-display').textContent = 'Terpilih: ' + fileName;
                        });
                    </script>
                </div>

                <div class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">Format Excel</p>
                    <h3 class="mt-2 text-xl font-bold text-eksis-ink">Kolom yang diterima</h3>
                    <p class="mt-2 text-sm leading-6 text-eksis-muted">Baris pertama wajib berisi header berikut.</p>
                    <div class="mt-5 overflow-x-auto rounded-eksis-card border border-eksis-line/30">
                        <table class="min-w-full divide-y divide-eksis-line/30 text-sm">
                            <thead class="bg-eksis-ice">
                                <tr>
                                    <th class="px-4 py-3 text-left font-bold text-eksis-ink">nis</th>
                                    <th class="px-4 py-3 text-left font-bold text-eksis-ink">nama</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-eksis-line/20 bg-white text-eksis-slate">
                                <tr>
                                    <td class="px-4 py-3">12345678</td>
                                    <td class="px-4 py-3">Budi Santoso</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3">87654321</td>
                                    <td class="px-4 py-3">Siti Aminah</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="grid min-w-0 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('admin.ekstrakurikuler.index') }}" class="group rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card transition hover:-translate-y-0.5 hover:border-eksis-teal/50">
                    <span class="inline-flex rounded-full bg-eksis-teal/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-[#276485]">Manajemen</span>
                    <h3 class="mt-4 text-lg font-bold text-eksis-ink">Kelola Ekskul</h3>
                    <p class="mt-2 text-sm leading-6 text-eksis-muted">Tambah, ubah, hapus, dan atur pembina, jadwal, lokasi, kuota, deskripsi.</p>
                </a>

                <a href="{{ route('admin.sertifikat.index') }}" class="group rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card transition hover:-translate-y-0.5 hover:border-eksis-teal/50">
                    <span class="inline-flex rounded-full bg-eksis-warning/20 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-eksis-ink">Validasi</span>
                    <h3 class="mt-4 text-lg font-bold text-eksis-ink">Validasi Sertifikat</h3>
                    <p class="mt-2 text-sm leading-6 text-eksis-muted">Preview berkas, setujui, atau tolak sertifikat dengan alasan.</p>
                </a>

                <a href="{{ route('admin.portofolio.index') }}" class="group rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card transition hover:-translate-y-0.5 hover:border-eksis-teal/50">
                    <span class="inline-flex rounded-full bg-eksis-ice px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-eksis-navy">Portofolio</span>
                    <h3 class="mt-4 text-lg font-bold text-eksis-ink">Portofolio</h3>
                    <p class="mt-2 text-sm leading-6 text-eksis-muted">Lihat prestasi tervalidasi yang otomatis masuk e-portofolio siswa.</p>
                </a>

                <a href="{{ route('notifikasi.index') }}" class="group rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card transition hover:-translate-y-0.5 hover:border-eksis-teal/50">
                    <span class="inline-flex rounded-full bg-eksis-success/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-eksis-ink">Notifikasi</span>
                    <h3 class="mt-4 text-lg font-bold text-eksis-ink">Notifikasi</h3>
                    <p class="mt-2 text-sm leading-6 text-eksis-muted">Pantau notifikasi in-app yang relevan untuk Kesiswaan.</p>
                </a>
            </section>
        </div>
    </div>
</x-app-layout>
