<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kegiatan Ekstrakurikuler') }}
            </h2>
            <a href="{{ route('pembina.kegiatan.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-blue uppercase tracking-widest hover:bg-indigo-700">
                {{ __('Buat Kegiatan') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($kegiatan->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada kegiatan. Buat kegiatan sebelum sesi absensi dimulai.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Kegiatan') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Ekskul') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Tanggal') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Jam') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Hadir') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($kegiatan as $item)
                                        <tr>
                                            <td class="px-4 py-4 font-semibold text-gray-900">{{ $item->nama_kegiatan }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->ekstrakurikuler->nama }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->tanggal->format('d/m/Y') }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ \Illuminate\Support\Carbon::parse($item->jam)->format('H:i') }}</td>
                                            <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item->absensi->count() }}</td>
                                            <td class="px-4 py-4 text-center">
                                                <a href="{{ route('pembina.kegiatan.show', $item) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">
                                                    {{ __('Lihat Absensi') }}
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
