<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pembina') }}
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500">{{ __('Jumlah Anggota Aktif') }}</div>
                        <div class="mt-2 text-3xl font-semibold text-gray-900">{{ $totalAnggota ?? 0 }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500">{{ __('Rata-rata Kehadiran') }}</div>
                        <div class="mt-2 text-3xl font-semibold text-gray-900">{{ $rataRataKehadiran ?? 0 }}%</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500">{{ __('Siswa Kurang Aktif') }}</div>
                        <div class="mt-2 text-3xl font-semibold text-gray-900">{{ isset($kurangAktif) ? $kurangAktif->count() : 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Kehadiran per Ekstrakurikuler') }}</h3>
                        <a href="{{ route('pembina.kegiatan.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                            {{ __('Kelola Kegiatan') }}
                        </a>
                    </div>

                    @if (empty($ringkasanEkskul) || $ringkasanEkskul->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Anda belum ditetapkan sebagai pembina ekstrakurikuler mana pun.') }}</p>
                    @else
                        <div class="space-y-5">
                            @foreach ($ringkasanEkskul as $item)
                                <div>
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $item['ekskul']->nama }}</div>
                                            <div class="text-sm text-gray-500">
                                                {{ $item['jumlah_anggota'] }} {{ __('anggota') }} /
                                                {{ $item['jumlah_kegiatan'] }} {{ __('kegiatan') }} /
                                                {{ $item['total_hadir'] }} {{ __('hadir tercatat') }}
                                            </div>
                                        </div>

                                        <form method="POST" action="{{ route('pembina.ekstrakurikuler.batas.update', $item['ekskul']) }}" class="flex items-end gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <div>
                                                <x-input-label for="batas_{{ $item['ekskul']->id }}" :value="__('Batas Absen')" />
                                                <x-text-input id="batas_{{ $item['ekskul']->id }}" class="block mt-1 w-24" type="number" name="batas_ketidakhadiran" min="1" :value="old('batas_ketidakhadiran', $item['ekskul']->batas_ketidakhadiran)" required />
                                            </div>
                                            <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                                        </form>
                                    </div>

                                    <div class="mt-3">
                                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                                            <span>{{ __('Persentase Kehadiran') }}</span>
                                            <span>{{ $item['persentase_kehadiran'] }}%</span>
                                        </div>
                                        <div class="h-3 rounded bg-gray-100 overflow-hidden">
                                            <div class="h-3 rounded bg-indigo-600" style="width: {{ min(100, $item['persentase_kehadiran']) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Daftar Kurang Aktif') }}</h3>

                    @if (empty($kurangAktif) || $kurangAktif->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada siswa yang melewati batas absen berturut-turut.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Siswa') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Ekskul') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Absen Berturut-turut') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Kehadiran') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($kurangAktif as $item)
                                        <tr>
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-gray-900">{{ $item['siswa']->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $item['siswa']->nis }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item['ekskul']->nama }}</td>
                                            <td class="px-4 py-4 text-center text-sm font-semibold text-red-700">
                                                {{ $item['absen_berturut'] }} / {{ $item['batas_ketidakhadiran'] }}
                                            </td>
                                            <td class="px-4 py-4 text-center text-sm text-gray-700">
                                                {{ $item['persentase_kehadiran'] }}%
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Rekap Kehadiran Anggota') }}</h3>

                    @if (empty($ringkasanEkskul) || $ringkasanEkskul->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada data anggota untuk direkap.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Siswa') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Ekskul') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Hadir') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Kehadiran') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($ringkasanEkskul as $ekskulItem)
                                        @forelse ($ekskulItem['anggota_stats'] as $item)
                                            <tr>
                                                <td class="px-4 py-4">
                                                    <div class="font-semibold text-gray-900">{{ $item['siswa']->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $item['siswa']->nis }}</div>
                                                </td>
                                                <td class="px-4 py-4 text-sm text-gray-700">{{ $item['ekskul']->nama }}</td>
                                                <td class="px-4 py-4 text-center text-sm text-gray-700">
                                                    {{ $item['hadir'] }} / {{ $item['total_kegiatan'] }}
                                                </td>
                                                <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item['persentase_kehadiran'] }}%</td>
                                                <td class="px-4 py-4 text-center">
                                                    @if ($item['kurang_aktif'])
                                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-red-50 text-red-700">
                                                            {{ __('Kurang Aktif') }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-emerald-50 text-emerald-700">
                                                            {{ __('Aktif') }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td class="px-4 py-4 text-sm text-gray-500" colspan="5">
                                                    {{ __('Belum ada anggota aktif di ') }}{{ $ekskulItem['ekskul']->nama }}.
                                                </td>
                                            </tr>
                                        @endforelse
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
