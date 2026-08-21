<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIM-EKSIS') }} | Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#093c5d] via-[#3b7597] to-[#6fd1d7] font-sans text-[#42474e] antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-8 sm:py-12 lg:px-12">
        <section class="flex w-full max-w-[1100px] overflow-hidden rounded-2xl bg-white shadow-2xl lg:min-h-[650px] lg:rounded-3xl">
            <div class="flex w-full flex-col justify-center px-6 py-10 sm:px-10 sm:py-12 lg:w-1/2 lg:px-16 lg:py-16">
                <div class="mb-10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#093c5d]">
                            <img src="https://www.figma.com/api/mcp/asset/fabe1c30-31cc-4110-ad50-7dfd86f8c281.svg" alt="" class="h-[18px] w-[22px]">
                        </div>
                        <h1 class="text-[28px] font-extrabold tracking-[-0.8px] text-[#093c5d] sm:text-[32px]">SIM-EKSIS</h1>
                    </div>
                    <p class="mt-2 max-w-sm text-sm leading-6 text-[#42474e] sm:text-base">
                        Sistem Informasi Manajemen Ekstrakurikuler &amp; Prestasi Siswa
                    </p>
                </div>

                <div class="mb-8">
                    <h2 class="text-xl font-semibold leading-7 text-[#00263e]">Selamat Datang</h2>
                    <p class="mt-1 text-sm leading-6 text-[#42474e] sm:text-base">Silakan masuk menggunakan akun resmi sekolah Anda.</p>
                </div>

                <x-auth-session-status class="mb-4 text-sm text-emerald-600" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-[0.12em] text-[#42474e]">Username (NIS)</label>
                        <div class="relative">
                            <img src="https://www.figma.com/api/mcp/asset/bd313257-ab1c-4d84-8307-60ebcc906256.svg" alt="" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2">
                            <input id="email" name="email" type="text" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Contoh: 12345678" class="w-full rounded-xl border border-[#c2c7ce]/30 bg-[#f9f9fc] py-4 pl-12 pr-4 text-base text-[#00263e] outline-none transition placeholder:text-[#c2c7ce] focus:border-[#276485] focus:ring-2 focus:ring-[#276485]/20">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-4">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-[0.12em] text-[#42474e]">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold tracking-wide text-[#276485] hover:text-[#093c5d]">Lupa Password?</a>
                            @endif
                        </div>
                        <div class="relative">
                            <img src="https://www.figma.com/api/mcp/asset/52b8d59a-3bc1-4789-aa58-9fe228a31cfa.svg" alt="" class="pointer-events-none absolute left-4 top-1/2 h-[21px] w-4 -translate-y-1/2">
                            <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" class="w-full rounded-xl border border-[#c2c7ce]/30 bg-[#f9f9fc] py-4 pl-12 pr-12 text-base text-[#00263e] outline-none transition placeholder:text-[#c2c7ce] focus:border-[#276485] focus:ring-2 focus:ring-[#276485]/20">
                            <button type="button" aria-label="Tampilkan password" class="absolute right-4 top-1/2 -translate-y-1/2" onclick="togglePassword()">
                                <img id="password-eye" src="https://www.figma.com/api/mcp/asset/13d1668a-492c-40ed-95da-356ac3225852.svg" alt="" class="h-[15px] w-[22px]">
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <label for="remember_me" class="flex min-h-10 items-center gap-2 py-2 text-sm text-[#42474e]">
                        <input id="remember_me" name="remember" type="checkbox" class="h-5 w-5 rounded border-[#c2c7ce] text-[#093c5d] focus:ring-[#276485]">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#093c5d] px-4 py-4 text-base font-medium text-white shadow-lg shadow-[#093c5d]/20 transition hover:bg-[#00263e] focus:outline-none focus:ring-2 focus:ring-[#276485] focus:ring-offset-2">
                        <span>Masuk ke Dashboard</span>
                        <img src="https://www.figma.com/api/mcp/asset/47102870-dc5d-490d-8cc7-d5a339e281ce.svg" alt="" class="h-4 w-4 brightness-0 invert">
                    </button>
                </form>
            </div>

            <aside class="hidden w-1/2 flex-col items-center justify-center bg-[#f3f3f6] px-10 py-16 lg:flex">
                <div class="w-full max-w-[400px]">
                    <div class="relative overflow-hidden rounded-[40px] bg-gradient-to-br from-[#093c5d] to-[#a0d8ff] shadow-2xl">
                        <img src="https://www.figma.com/api/mcp/asset/5c3d27a7-6943-4215-bd45-45164ccf1ca4.png" alt="Ilustrasi aktivitas ekstrakurikuler siswa" class="aspect-square w-full object-cover mix-blend-overlay opacity-70">
                    </div>
                    <div class="mt-10 text-center">
                        <h3 class="text-base text-[#00263e]">Pantau Prestasi &amp; Ekskul Lebih Mudah</h3>
                        <p class="mt-3 text-sm leading-6 text-[#42474e]">Satu platform untuk semua pencapaian akademik dan non-akademik di lingkungan sekolah.</p>
                    </div>
                </div>
            </aside>
        </section>
    </main>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eye = document.getElementById('password-eye');
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            eye.closest('button').setAttribute('aria-label', visible ? 'Tampilkan password' : 'Sembunyikan password');
        }
    </script>
</body>
</html>
