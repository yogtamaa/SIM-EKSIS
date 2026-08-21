<x-app-layout>
    <x-slot name="header">
        <h2 class="min-w-0 break-words text-xl font-semibold leading-tight text-eksis-ink">
            {{ __('Portofolio Prestasi Siswa') }}
        </h2>
    </x-slot>

    <div class="min-w-0 overflow-x-hidden px-4 py-5 sm:px-6 lg:px-10 lg:py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-eksis-panel border border-eksis-line/20 bg-white shadow-eksis-card">
                <div class="p-6">
                    @if ($siswa->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada siswa dengan prestasi tervalidasi.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Siswa') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Prestasi Tervalidasi') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($siswa as $item)
                                        <tr>
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-gray-900">{{ $item->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $item->nis }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item->jumlah_prestasi_tervalidasi }}</td>
                                            <td class="px-4 py-4 text-center">
                                                <a href="{{ route('admin.portofolio.show', $item) }}" class="text-sm font-semibold text-[#276485] hover:text-eksis-navy">
                                                    {{ __('Lihat Portofolio') }}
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
