<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink">
            {{ __('Profil Akun') }}
        </h2>
    </x-slot>

    @php
        $roleLabel = match ($user->role) {
            'admin' => 'Admin / Kesiswaan',
            'pembina' => 'Pembina',
            'sekretaris' => 'Sekretaris Ekskul',
            'siswa' => 'Siswa',
            default => ucfirst($user->role),
        };
    @endphp

    <div class="min-w-0 overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="mx-auto max-w-6xl space-y-5 lg:space-y-7">
            <section class="overflow-hidden rounded-eksis-hero bg-eksis-navy text-white shadow-eksis-panel">
                <div class="p-6 sm:p-8 lg:p-10">
                    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                        <div class="min-w-0">
                            <span class="inline-flex rounded-full bg-eksis-teal px-4 py-2 text-[10px] font-bold uppercase tracking-[0.14em] text-eksis-navy">
                                SIM-EKSIS
                            </span>
                            <div class="mt-6 flex min-w-0 items-center gap-4">
                                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border-4 border-white/20 bg-eksis-teal text-3xl font-bold text-eksis-navy shadow-eksis-soft">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <h1 class="break-words text-2xl font-bold leading-tight sm:text-3xl">{{ $user->name }}</h1>
                                    <p class="mt-1 break-words text-sm text-eksis-sky">{{ $user->email }}</p>
                                    @if ($user->nis)
                                        <p class="mt-1 text-sm text-eksis-sky">NIS {{ $user->nis }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="grid w-full gap-3 sm:grid-cols-2 md:w-[360px]">
                            <span class="inline-flex min-h-[48px] items-center justify-center rounded-eksis-input border border-white/20 bg-white/10 px-4 py-3 text-sm font-bold text-white">
                                {{ $roleLabel }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[48px] w-full items-center justify-center rounded-eksis-input bg-eksis-teal px-4 py-3 text-sm font-bold text-eksis-navy shadow-eksis-soft transition hover:bg-eksis-cyan">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(320px,.82fr)]">
                <div class="space-y-5">
                    <div class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <aside class="space-y-5">
                    <div class="rounded-eksis-panel border border-eksis-line/20 bg-white p-5 shadow-eksis-card sm:p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">Ringkasan Akun</p>
                        <dl class="mt-5 space-y-4 text-sm">
                            <div class="rounded-eksis-card bg-eksis-ice p-4">
                                <dt class="font-bold text-eksis-ink">Role</dt>
                                <dd class="mt-1 text-eksis-muted">{{ $roleLabel }}</dd>
                            </div>
                            <div class="rounded-eksis-card bg-eksis-ice p-4">
                                <dt class="font-bold text-eksis-ink">Email</dt>
                                <dd class="mt-1 break-words text-eksis-muted">{{ $user->email }}</dd>
                            </div>
                            @if ($user->nis)
                                <div class="rounded-eksis-card bg-eksis-ice p-4">
                                    <dt class="font-bold text-eksis-ink">NIS</dt>
                                    <dd class="mt-1 text-eksis-muted">{{ $user->nis }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <div class="rounded-eksis-panel border border-red-100 bg-white p-5 shadow-eksis-card sm:p-6">
                        @include('profile.partials.delete-user-form')
                    </div>
                </aside>
            </section>
        </div>
    </div>
</x-app-layout>
