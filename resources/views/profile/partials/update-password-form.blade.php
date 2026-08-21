<section>
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-eksis-teal">
            Keamanan
        </p>
        <h2 class="mt-2 text-xl font-bold text-eksis-ink">
            {{ __('Ubah Password') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-eksis-muted">
            {{ __('Gunakan password baru yang kuat untuk menjaga akses akun tetap aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Password Saat Ini')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-eksis-input border-gray-300 focus:border-[#276485] focus:ring-[#276485]" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('Password Baru')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-eksis-input border-gray-300 focus:border-[#276485] focus:ring-[#276485]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-eksis-input border-gray-300 focus:border-[#276485] focus:ring-[#276485]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-eksis-input bg-eksis-navy px-5 py-2 text-sm font-bold text-white shadow-eksis-soft transition hover:bg-eksis-ink focus:outline-none focus:ring-2 focus:ring-[#276485] focus:ring-offset-2">
                {{ __('Simpan Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-semibold text-eksis-success"
                >{{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
