<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Ekstrakurikuler: ') }} {{ $ekstrakurikuler->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-8">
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
                            <textarea id="deskripsi" name="deskripsi" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('deskripsi', $ekstrakurikuler->deskripsi) }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>

                        <!-- Pembina -->
                        <div>
                            <x-input-label for="pembina_id" :value="__('Pembina Ekskul')" />
                            <select id="pembina_id" name="pembina_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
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
                        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-100">
                            <a href="{{ route('admin.ekstrakurikuler.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button>
                                {{ __('Simpan Perubahan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
