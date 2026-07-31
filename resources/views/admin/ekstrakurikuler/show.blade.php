<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Ekstrakurikuler') }}
            </h2>
            <a href="{{ route('admin.ekstrakurikuler.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                {{ __('Kembali') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-8">
                    <!-- Title Section -->
                    <div class="flex justify-between items-start pb-6 border-b border-gray-100">
                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 mb-2">
                                {{ __('Ekstrakurikuler') }}
                            </span>
                            <h1 class="text-3xl font-bold text-gray-900">{{ $ekstrakurikuler->nama }}</h1>
                        </div>
                        <a href="{{ route('admin.ekstrakurikuler.edit', $ekstrakurikuler) }}" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shadow-sm uppercase tracking-widest transition ease-in-out duration-150">
                            {{ __('Ubah') }}
                        </a>
                    </div>

                    <!-- Details Section -->
                    <div class="mt-6 space-y-6">
                        <!-- Deskripsi -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">{{ __('Deskripsi') }}</h3>
                            <p class="mt-2 text-gray-700 text-base leading-relaxed whitespace-pre-line">
                                {{ $ekstrakurikuler->deskripsi ?? __('Tidak ada deskripsi.') }}
                            </p>
                        </div>

                        <!-- Grid details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-gray-100">
                            <!-- Pembina -->
                            <div>
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">{{ __('Pembina') }}</h3>
                                <div class="mt-2 flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm mr-3">
                                        {{ substr($ekstrakurikuler->pembina->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $ekstrakurikuler->pembina->name ?? __('Belum ditentukan') }}</p>
                                        <p class="text-xs text-gray-500">{{ $ekstrakurikuler->pembina->email ?? '' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Kuota -->
                            <div>
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">{{ __('Kuota Anggota') }}</h3>
                                <p class="mt-2 text-2xl font-bold text-gray-900">
                                    {{ $ekstrakurikuler->kuota }} <span class="text-sm font-medium text-gray-500">{{ __('Siswa') }}</span>
                                </p>
                            </div>

                            <!-- Jadwal -->
                            <div>
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">{{ __('Jadwal Pertemuan') }}</h3>
                                <p class="mt-2 text-gray-900 font-medium flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $ekstrakurikuler->jadwal }}
                                </p>
                            </div>

                            <!-- Lokasi -->
                            <div>
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">{{ __('Lokasi Kegiatan') }}</h3>
                                <p class="mt-2 text-gray-900 font-medium flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ $ekstrakurikuler->lokasi }}
                                </p>
                            </div>
                        </div>

                        <!-- Metadata -->
                        <div class="pt-6 border-t border-gray-100 flex justify-between text-xs text-gray-400">
                            <span>Dibuat: {{ $ekstrakurikuler->created_at->format('d M Y H:i') }}</span>
                            <span>Diperbarui: {{ $ekstrakurikuler->updated_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
