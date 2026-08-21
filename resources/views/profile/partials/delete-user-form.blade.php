<section class="space-y-6">
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-500">
            Area Berisiko
        </p>
        <h2 class="mt-2 text-xl font-bold text-eksis-ink">
            {{ __('Hapus Akun') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-eksis-muted">
            {{ __('Akun yang dihapus tidak bisa dipakai kembali. Gunakan hanya jika benar-benar diperlukan.') }}
        </p>
    </header>

    <button type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex min-h-[44px] items-center justify-center rounded-eksis-input border border-red-200 bg-red-50 px-5 py-2 text-sm font-bold text-red-700 shadow-sm transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-300 focus:ring-offset-2"
    >{{ __('Hapus Akun') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-eksis-ink">
                {{ __('Yakin hapus akun?') }}
            </h2>

            <p class="mt-2 text-sm leading-6 text-eksis-muted">
                {{ __('Masukkan password untuk mengonfirmasi penghapusan akun secara permanen.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full rounded-eksis-input border-gray-300 focus:border-[#276485] focus:ring-[#276485]"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="inline-flex min-h-[44px] items-center justify-center rounded-eksis-input border border-eksis-line bg-white px-5 py-2 text-sm font-bold text-eksis-slate transition hover:bg-eksis-ice">
                    {{ __('Batal') }}
                </button>

                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-eksis-input bg-red-600 px-5 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-red-700">
                    {{ __('Hapus Akun') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
