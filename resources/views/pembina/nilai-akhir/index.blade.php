<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekap Nilai Akhir') }}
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
                    @if ($ekskuls->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Anda belum ditetapkan sebagai pembina ekstrakurikuler mana pun.') }}</p>
                    @else
                        <form method="GET" action="{{ route('pembina.nilai-akhir.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                            <div>
                                <x-input-label for="ekskul_id" :value="__('Ekstrakurikuler')" />
                                <select id="ekskul_id" name="ekskul_id" class="mt-1 block w-full rounded-eksis-input border-gray-300 shadow-sm focus:border-[#276485] focus:ring-[#276485]" required>
                                    <option value="">{{ __('Pilih ekskul') }}</option>
                                    @foreach ($ekskuls as $ekskul)
                                        <option value="{{ $ekskul->id }}" @selected((int) request('ekskul_id') === $ekskul->id)>
                                            {{ $ekskul->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="periode" :value="__('Periode')" />
                                <x-text-input id="periode" class="block mt-1 w-full" type="text" name="periode" :value="$periode" required maxlength="50" />
                            </div>

                            <div>
                                <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-3 text-xs font-bold uppercase tracking-[0.08em] text-white transition hover:bg-eksis-ink md:w-auto">
                                    {{ __('Tampilkan') }}
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            @if ($selectedEkskul)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 space-y-5">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $selectedEkskul->nama }}</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ __('Periode') }}: {{ $periode }}.
                                    {{ __('Nilai akhir otomatis = 70% kehadiran + 30% prestasi tervalidasi.') }}
                                </p>
                            </div>

                            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">
                                <a href="{{ route('pembina.nilai-akhir.export.pdf', ['ekskul_id' => $selectedEkskul->id, 'periode' => $periode]) }}" class="inline-flex min-h-[40px] w-full items-center justify-center rounded-eksis-input border border-[#276485]/20 bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.08em] text-[#276485] transition hover:border-[#276485]/40 hover:bg-eksis-canvas sm:w-auto">
                                    {{ __('Export PDF') }}
                                </a>

                                <a href="{{ route('pembina.nilai-akhir.export.excel', ['ekskul_id' => $selectedEkskul->id, 'periode' => $periode]) }}" class="inline-flex min-h-[40px] w-full items-center justify-center rounded-eksis-input border border-[#276485]/20 bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.08em] text-[#276485] transition hover:border-[#276485]/40 hover:bg-eksis-canvas sm:w-auto">
                                    {{ __('Export Excel') }}
                                </a>
                            </div>
                        </div>

                        @if ($laporan->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('Belum ada anggota aktif untuk dihitung.') }}</p>
                        @else
                            <form method="POST" action="{{ route('pembina.nilai-akhir.store') }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="ekskul_id" value="{{ $selectedEkskul->id }}">
                                <input type="hidden" name="periode" value="{{ $periode }}">

                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Siswa') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Hadir') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Prestasi') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Nilai Kehadiran') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Nilai Prestasi') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Nilai Akhir') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach ($laporan as $item)
                                                <tr>
                                                    <td class="px-4 py-4">
                                                        <div class="font-semibold text-gray-900">{{ $item['siswa']->name }}</div>
                                                        <div class="text-sm text-gray-500">{{ $item['siswa']->nis }}</div>
                                                    </td>
                                                    <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item['jumlah_hadir'] }} / {{ $item['total_kegiatan'] }}</td>
                                                    <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $item['jumlah_prestasi'] }}</td>
                                                    <td class="px-4 py-4 text-center text-sm text-gray-700">{{ number_format($item['nilai_kehadiran'], 2) }}</td>
                                                    <td class="px-4 py-4 text-center">
                                                        <x-text-input
                                                            class="w-24 text-center"
                                                            type="number"
                                                            name="nilai_prestasi[{{ $item['anggota']->id }}]"
                                                            min="0"
                                                            max="100"
                                                            step="0.01"
                                                            :value="old('nilai_prestasi.' . $item['anggota']->id, number_format($item['nilai_prestasi'], 2, '.', ''))"
                                                            required
                                                        />
                                                    </td>
                                                    <td class="px-4 py-4 text-center text-sm font-semibold text-gray-900">{{ number_format($item['nilai_akhir'], 2) }}</td>
                                                    <td class="px-4 py-4 text-center">
                                                        @if ($item['sudah_disimpan'])
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-emerald-50 text-emerald-700">{{ __('Tersimpan') }}</span>
                                                        @else
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-amber-50 text-amber-700">{{ __('Preview') }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-eksis-input bg-eksis-navy px-4 py-3 text-xs font-bold uppercase tracking-[0.08em] text-white transition hover:bg-eksis-ink sm:w-auto">
                                    {{ __('Simpan Nilai') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
