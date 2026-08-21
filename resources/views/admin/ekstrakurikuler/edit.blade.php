<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink">
            {{ __('Ubah Ekstrakurikuler: ') }} {{ $ekstrakurikuler->nama }}
        </h2>
    </x-slot>

    <div class="min-w-0 overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-eksis-panel border border-eksis-line/20 bg-white shadow-eksis-card">
                <div class="p-5 sm:p-8">
                    <form method="POST" action="{{ route('admin.ekstrakurikuler.update', $ekstrakurikuler) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nama Ekskul -->
                        <div>
                            <x-input-label for="nama" :value="__('Nama Ekstrakurikuler')" />
                            <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama', $ekstrakurikuler->nama)" required autofocus />
                            <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <x-input-label for="deskripsi" :value="__('Deskripsi')" />
                            <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full rounded-eksis-input border-gray-300 shadow-sm focus:border-[#276485] focus:ring-[#276485]">{{ old('deskripsi', $ekstrakurikuler->deskripsi) }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>

                        <!-- Pembina -->
                        <div>
                            <x-input-label for="pembina_id" :value="__('Pembina Ekskul')" />
                            <select id="pembina_id" name="pembina_id" class="mt-1 block w-full rounded-eksis-input border-gray-300 shadow-sm focus:border-[#276485] focus:ring-[#276485]" required>
                                <option value="">{{ __('-- Pilih Pembina --') }}</option>
                                @foreach($pembinas as $pembina)
                                    <option value="{{ $pembina->id }}" {{ old('pembina_id', $ekstrakurikuler->pembina_id) == $pembina->id ? 'selected' : '' }}>
                                        {{ $pembina->name }} ({{ $pembina->email }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('pembina_id')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Jadwal -->
                            <div>
                                <x-input-label for="jadwal" :value="__('Jadwal')" />
                                <x-text-input id="jadwal" class="block mt-1 w-full" type="text" name="jadwal" :value="old('jadwal', $ekstrakurikuler->jadwal)" required />
                                <x-input-error :messages="$errors->get('jadwal')" class="mt-2" />
                            </div>

                            <!-- Lokasi -->
                            <div>
                                <x-input-label for="lokasi" :value="__('Lokasi')" />
                                <x-text-input id="lokasi" class="block mt-1 w-full" type="text" name="lokasi" :value="old('lokasi', $ekstrakurikuler->lokasi)" required />
                                <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
                            </div>

                            <!-- Kuota -->
                            <div>
                                <x-input-label for="kuota" :value="__('Kuota Anggota')" />
                                <x-text-input id="kuota" class="block mt-1 w-full" type="number" name="kuota" :value="old('kuota', $ekstrakurikuler->kuota)" required min="1" />
                                <x-input-error :messages="$errors->get('kuota')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:items-center sm:justify-end">
                            <a href="{{ route('admin.ekstrakurikuler.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input border border-eksis-line bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.12em] text-eksis-slate shadow-sm transition hover:bg-eksis-ice focus:outline-none focus:ring-2 focus:ring-[#276485] focus:ring-offset-2 sm:w-auto">
                                {{ __('Batal') }}
                            </a>
                            <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-2 text-xs font-bold uppercase tracking-[0.12em] text-white shadow-eksis-soft transition hover:bg-eksis-ink focus:outline-none focus:ring-2 focus:ring-[#276485] focus:ring-offset-2 sm:w-auto">
                                {{ __('Simpan Perubahan') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
