<x-app-layout>
    <x-slot name="header">
        Selamat Datang, {{ auth()->user()->name }}!
    </x-slot>

    <div class="px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="mb-6 lg:mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-eksis-teal">Dashboard Sekretaris</p>
            <h1 class="mt-2 text-2xl font-semibold leading-tight text-eksis-ink sm:text-3xl">Pusat scan absensi QR</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-eksis-muted">Gunakan kamera perangkat untuk mencatat kehadiran anggota saat kegiatan berlangsung.</p>
        </div>

        <div class="grid gap-5 xl:grid-cols-12 xl:gap-8">
            <section class="relative overflow-hidden rounded-eksis-card bg-eksis-navy p-6 text-white shadow-eksis-card sm:p-8 xl:col-span-7">
                <div class="absolute right-[-48px] top-[-48px] h-40 w-40 rounded-full bg-eksis-cyan/20 blur-3xl"></div>
                <div class="relative">
                    <span class="inline-flex rounded-full bg-eksis-teal px-3 py-1 text-[11px] font-bold uppercase tracking-normal text-eksis-navy">Mode Lapangan</span>
                    <h2 class="mt-5 max-w-xl text-3xl font-semibold leading-tight sm:text-4xl">Scan cepat, input manual tetap siap.</h2>
                    <p class="mt-4 max-w-xl text-sm leading-6 text-[#7ea7cd]">Pilih kegiatan, arahkan kamera ke QR siswa, lalu sistem mencatat presensi otomatis. Jika kamera sulit dipakai, fallback manual tetap tersedia.</p>
                    <a href="{{ route('sekretaris.absensi.index') }}" class="mt-8 inline-flex min-h-[56px] w-full items-center justify-center rounded-eksis-card bg-eksis-teal px-5 py-4 text-base font-bold text-eksis-navy shadow-[0_10px_20px_rgba(76,177,183,.25)] transition hover:bg-eksis-cyan sm:w-auto">
                        Mulai Scan QR
                    </a>
                </div>
            </section>

            <section class="rounded-eksis-card bg-gradient-to-br from-white to-eksis-ice p-6 shadow-eksis-card sm:p-8 xl:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#276485]">Akses Role</p>
                <div class="mt-6 flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-eksis-card bg-eksis-sky text-2xl font-bold text-eksis-navy shadow-eksis-soft">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="truncate text-xl font-semibold text-eksis-ink">{{ auth()->user()->name }}</h2>
                        <p class="mt-1 text-sm text-eksis-muted">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <div class="mt-6 rounded-eksis-input border border-eksis-teal/20 bg-eksis-teal/10 p-4">
                    <p class="text-sm font-semibold text-eksis-ink">Hak akses terbatas</p>
                    <p class="mt-1 text-sm leading-6 text-eksis-slate">Role Sekretaris hanya membuka dashboard dan halaman scan absensi QR.</p>
                </div>
            </section>

            <section class="rounded-eksis-card bg-white p-6 shadow-eksis-card sm:p-8 xl:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-teal">Langkah 1</p>
                <h2 class="mt-4 text-xl font-bold text-eksis-ink">Pilih kegiatan aktif</h2>
                <p class="mt-3 text-sm leading-6 text-eksis-muted">Kegiatan dibuat oleh Pembina. Sekretaris memilih sesi yang sesuai sebelum memindai QR siswa.</p>
            </section>

            <section class="rounded-eksis-card bg-white p-6 shadow-eksis-card sm:p-8 xl:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-teal">Langkah 2</p>
                <h2 class="mt-4 text-xl font-bold text-eksis-ink">Scan QR siswa</h2>
                <p class="mt-3 text-sm leading-6 text-eksis-muted">Gunakan kamera belakang perangkat. Tombol scan dibuat besar agar mudah digunakan di layar HP.</p>
            </section>

            <section class="rounded-eksis-card border-l-4 border-eksis-teal bg-eksis-teal/10 p-6 shadow-eksis-card sm:p-8 xl:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-eksis-teal">Fallback</p>
                <h2 class="mt-4 text-xl font-bold text-eksis-ink">Input manual QR</h2>
                <p class="mt-3 text-sm leading-6 text-eksis-slate">Jika kamera gagal membaca QR, tempel kode QR di input manual dan simpan absensi.</p>
            </section>
        </div>
    </div>
</x-app-layout>
