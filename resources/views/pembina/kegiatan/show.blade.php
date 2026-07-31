<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Absensi Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $kegiatan->nama_kegiatan }}</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $kegiatan->ekstrakurikuler->nama }} · {{ $kegiatan->tanggal->format('d/m/Y') }} {{ \Illuminate\Support\Carbon::parse($kegiatan->jam)->format('H:i') }}
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($kegiatan->absensi->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada absensi tercatat untuk kegiatan ini.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Siswa') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Status') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Waktu Scan') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Dicatat Oleh') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($kegiatan->absensi as $absensi)
                                        <tr>
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-gray-900">{{ $absensi->anggota->siswa->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $absensi->anggota->siswa->nis }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ ucfirst($absensi->status_hadir) }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $absensi->waktu_scan->format('d/m/Y H:i:s') }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $absensi->pencatat->name }}</td>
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
