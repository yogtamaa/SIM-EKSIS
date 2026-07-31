<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($ekskuls->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Anda belum ditetapkan sebagai pembina ekstrakurikuler mana pun.') }}</p>
                    @else
                        <form method="POST" action="{{ route('pembina.kegiatan.store') }}" class="space-y-6">
                            @csrf

                            <div>
                                <x-input-label for="ekskul_id" :value="__('Ekstrakurikuler')" />
                                <select id="ekskul_id" name="ekskul_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">{{ __('-- Pilih Ekskul --') }}</option>
                                    @foreach ($ekskuls as $ekskul)
                                        <option value="{{ $ekskul->id }}" {{ old('ekskul_id') == $ekskul->id ? 'selected' : '' }}>
                                            {{ $ekskul->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('ekskul_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="nama_kegiatan" :value="__('Nama Kegiatan')" />
                                <x-text-input id="nama_kegiatan" class="block mt-1 w-full" type="text" name="nama_kegiatan" :value="old('nama_kegiatan')" required autofocus />
                                <x-input-error :messages="$errors->get('nama_kegiatan')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="tanggal" :value="__('Tanggal')" />
                                    <x-text-input id="tanggal" class="block mt-1 w-full" type="date" name="tanggal" :value="old('tanggal', now()->toDateString())" required />
                                    <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="jam" :value="__('Jam')" />
                                    <x-text-input id="jam" class="block mt-1 w-full" type="time" name="jam" :value="old('jam', now()->format('H:i'))" required />
                                    <x-input-error :messages="$errors->get('jam')" class="mt-2" />
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 pt-4">
                                <a href="{{ route('pembina.kegiatan.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                    {{ __('Batal') }}
                                </a>
                                <x-primary-button>{{ __('Simpan Kegiatan') }}</x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
