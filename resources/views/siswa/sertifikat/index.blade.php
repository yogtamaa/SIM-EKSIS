<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Sertifikat Prestasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-100">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Upload Sertifikat') }}</h3>

                    <form method="POST" action="{{ route('siswa.sertifikat.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="kategori" :value="__('Kategori')" />
                                <x-text-input id="kategori" class="block mt-1 w-full" type="text" name="kategori" :value="old('kategori')" required placeholder="Akademik / Non-akademik" />
                                <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tingkat_lomba" :value="__('Tingkat Lomba')" />
                                <x-text-input id="tingkat_lomba" class="block mt-1 w-full" type="text" name="tingkat_lomba" :value="old('tingkat_lomba')" required placeholder="Sekolah / Kota / Provinsi" />
                                <x-input-error :messages="$errors->get('tingkat_lomba')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tahun" :value="__('Tahun')" />
                                <x-text-input id="tahun" class="block mt-1 w-full" type="number" name="tahun" :value="old('tahun', now()->year)" min="2000" max="{{ now()->year }}" required />
                                <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="file" :value="__('File Sertifikat')" />
                            <input id="file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="block mt-1 w-full text-sm text-gray-700 border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-sm text-gray-500">{{ __('Format PDF, JPG, JPEG, atau PNG. Maksimal 5MB.') }}</p>
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>

                        <x-primary-button>{{ __('Upload Sertifikat') }}</x-primary-button>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('E-Portofolio') }}</h3>
                        <a href="{{ route('siswa.portofolio.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                            {{ __('Buka Halaman Portofolio') }}
                        </a>
                    </div>

                    @if ($portofolio->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada sertifikat yang disetujui.') }}</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($portofolio as $item)
                                <div class="border rounded-lg p-4">
                                    <div class="font-semibold text-gray-900">{{ $item->kategori }}</div>
                                    <div class="mt-1 text-sm text-gray-600">{{ $item->tingkat_lomba }} / {{ $item->tahun }}</div>
                                    <a href="{{ route('siswa.sertifikat.download', $item) }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                                        {{ __('Lihat File') }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Riwayat Sertifikat') }}</h3>

                    @if ($sertifikat->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada sertifikat yang diunggah.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Kategori') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Tingkat') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Tahun') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Status') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Alasan') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('File') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($sertifikat as $item)
                                        <tr>
                                            <td class="px-4 py-4 font-semibold text-gray-900">{{ $item->kategori }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->tingkat_lomba }}</td>
                                            <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item->tahun }}</td>
                                            <td class="px-4 py-4 text-center">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-700">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->alasan_penolakan ?: '-' }}</td>
                                            <td class="px-4 py-4 text-center">
                                                <a href="{{ route('siswa.sertifikat.download', $item) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                                                    {{ __('Unduh') }}
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
