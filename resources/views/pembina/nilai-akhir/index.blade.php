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
                                <select id="ekskul_id" name="ekskul_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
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
                                <x-primary-button>{{ __('Tampilkan') }}</x-primary-button>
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

                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('pembina.nilai-akhir.export.pdf', ['ekskul_id' => $selectedEkskul->id, 'periode' => $periode]) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                    {{ __('Export PDF') }}
                                </a>

                                <a href="{{ route('pembina.nilai-akhir.export.excel', ['ekskul_id' => $selectedEkskul->id, 'periode' => $periode]) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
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

                                <x-primary-button>{{ __('Simpan Nilai') }}</x-primary-button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
<<<<<<< Updated upstream
</x-app-layout>
=======

@elseif($selectedEkskul && $laporan->isEmpty())
    <div class="empty-wrap">
        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        <h3>Belum Ada Anggota Aktif</h3>
        <p>Belum ada siswa aktif di {{ $selectedEkskul->nama }} untuk periode ini.</p>
    </div>

@elseif($selectedEkskul)
    <form method="POST" action="{{ route('pembina.nilai-akhir.store') }}" id="nilai-form">
        @csrf
        <input type="hidden" name="ekskul_id" value="{{ $selectedEkskul->id }}">
        <input type="hidden" name="periode" value="{{ $periode }}">

        <div class="main-card">
            <div class="tbl-wrap">
                <table class="ntbl">
                    <thead>
                        <tr>
                            <th class="center" style="padding-left:1.25rem">No.</th>
                            <th>Nama Siswa</th>
                            <th class="center">Kehadiran (%)</th>
                            <th class="center">Sikap (1-100)</th>
                            <th class="center">Keterampilan (1-100)</th>
                            <th class="center">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $avPalette = [
                                '#0369a1','#7c3aed','#059669','#db2777','#d97706',
                                '#be185d','#0891b2','#65a30d','#dc2626','#9333ea',
                            ];
                        @endphp
                        @foreach($laporan as $i => $item)
                        @php
                            $ci  = $i % count($avPalette);
                            $words = explode(' ', trim($item['siswa']->name));
                            $ini = count($words) >= 2
                                ? strtoupper(substr($words[0],0,1).substr($words[1],0,1))
                                : strtoupper(substr($item['siswa']->name,0,2));
                            $na = $item['nilai_akhir'];
                            if($na >= 90)      $naClass = 'na-a';
                            elseif($na >= 80)  $naClass = 'na-b';
                            elseif($na >= 70)  $naClass = 'na-c';
                            elseif($na > 0)    $naClass = 'na-d';
                            else               $naClass = 'na-empty';
                            $kehadiran = $item['total_kegiatan'] > 0
                                ? round(($item['jumlah_hadir'] / $item['total_kegiatan']) * 100)
                                : 0;
                        @endphp
                        <tr>
                            <td class="no-cell" style="padding-left:1.25rem">
                                {{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.75rem">
                                    <div class="av" style="background:{{ $avPalette[$ci] }}">{{ $ini }}</div>
                                    <div>
                                        <div class="s-name">{{ $item['siswa']->name }}</div>
                                        <div class="s-nis">NISN: {{ $item['siswa']->nis ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="score-cell">
                                <span class="score-val {{ $kehadiran === 0 ? 'empty' : '' }}">
                                    {{ $kehadiran ?: 0 }}
                                </span>
                            </td>
                            <td class="score-cell">
                                {{-- Sikap = nilai_kehadiran dari service --}}
                                <span class="score-val {{ $item['nilai_kehadiran'] == 0 ? 'empty' : '' }}">
                                    {{ $item['nilai_kehadiran'] > 0 ? round($item['nilai_kehadiran']) : 0 }}
                                </span>
                            </td>
                            <td class="score-cell">
                                {{-- Keterampilan = nilai_prestasi (editable) --}}
                                <input class="score-inp"
                                       type="number"
                                       name="nilai_prestasi[{{ $item['anggota']->id }}]"
                                       min="0" max="100" step="1"
                                       value="{{ old('nilai_prestasi.'.$item['anggota']->id, round($item['nilai_prestasi'])) }}"
                                       oninput="hitungNilai(this)">
                            </td>
                            <td>
                                @if($na > 0)
                                    <div class="na-val {{ $naClass }}">{{ round($na) }}</div>
                                @else
                                    <div class="na-val na-empty">—</div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- FOOTER --}}
            <div class="tbl-foot">
                <div class="legend">
                    <div class="legend-item"><span class="leg-dot" style="background:#0eb8c8"></span> A: ≥ 90</div>
                    <div class="legend-item"><span class="leg-dot" style="background:#22c55e"></span> B: 80–89</div>
                    <div class="legend-item"><span class="leg-dot" style="background:#f59e0b"></span> C: 70–79</div>
                    <div class="legend-item"><span class="leg-dot" style="background:#ef4444"></span> D: &lt; 70</div>
                </div>
                <div class="foot-btns">
                    <button type="submit" name="action" value="draft" class="btn-draft">Simpan Draft</button>
                    <button type="submit" name="action" value="kirim" class="btn-kirim">
                        <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Kirim ke Kesiswaan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endif

{{-- INFO CARDS --}}
<div class="info-grid">
    <div class="info-card">
        <div class="info-ico" style="background:#e0f7fa;color:#0097a7">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div class="info-title">Petunjuk Pengisian</div>
        <div class="info-text">
            Nilai akhir dihitung otomatis berdasarkan rata-rata nilai sikap (40%) dan nilai keterampilan (60%).
            Pastikan kehadiran siswa memenuhi syarat minimum 75%.
        </div>
    </div>
    <div class="info-card">
        <div class="info-ico" style="background:#e0f7fa;color:#0097a7">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div class="info-title">Batas Pengisian</div>
        <div class="info-text">
            Pengisian nilai akhir paling lambat dilakukan pada tanggal
            <strong>15 Desember {{ date('Y') }}</strong>.
            Perubahan setelah dikirim memerlukan persetujuan admin.
        </div>
    </div>
    <div class="info-card dark">
        <div class="info-ico" style="background:rgba(77,217,228,.15);color:#4dd9e4">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
        </div>
        <div class="info-title white">Riwayat Prestasi</div>
        <div class="info-text white">
            Lihat prestasi siswa untuk menambah pertimbangan nilai sikap dan keaktifan.
        </div>
        <a href="{{ route('pembina.sertifikat.index') }}" class="btn-arsip">
            Buka Arsip Prestasi
            <svg viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        </a>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Live preview nilai akhir saat input keterampilan berubah
// (kalkulasi sederhana: nilai_akhir = (sikap*40 + keterampilan*60) / 100 )
function hitungNilai(input) {
    const row = input.closest('tr');
    if (!row) return;
    const sikapEl = row.querySelectorAll('td')[3];
    const sikapTxt = sikapEl ? sikapEl.innerText.trim() : '0';
    const sikap = parseFloat(sikapTxt) || 0;
    const keterampilan = parseFloat(input.value) || 0;
    const na = Math.round((sikap * 0.4) + (keterampilan * 0.6));
    const naCell = row.querySelectorAll('td')[5];
    if (!naCell) return;
    let cls = 'na-empty';
    let txt = '—';
    if (keterampilan > 0 || sikap > 0) {
        txt = na;
        if (na >= 90) cls = 'na-a';
        else if (na >= 80) cls = 'na-b';
        else if (na >= 70) cls = 'na-c';
        else cls = 'na-d';
    }
    naCell.innerHTML = `<div class="na-val ${cls}">${txt}</div>`;
}
</script>
@endsection
>>>>>>> Stashed changes
