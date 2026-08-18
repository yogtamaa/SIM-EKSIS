@extends('layouts.siswa')

@section('title', 'Katalog Ekstrakurikuler')
@section('topbar_title', 'Katalog & Pendaftaran Ekstrakurikuler')

@section('content')
<div class="space-y-6 pt-2">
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


    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Daftar Ekstrakurikuler') }}</h3>
                <span class="text-sm text-gray-500">
                    {{ __('Maksimal 2 pilihan pending/diterima') }}
                </span>
            </div>

            @if ($ekskuls->isEmpty())
                <p class="text-sm text-gray-500">{{ __('Belum ada ekstrakurikuler tersedia.') }}</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Ekskul') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Pembina') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Jadwal') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Lokasi') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Kuota') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Status') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($ekskuls as $ekskul)
                                @php($status = $pendaftaran->get($ekskul->id)?->status)
                                <tr>
                                    <td class="px-4 py-4">
                                        <div class="font-semibold text-gray-900">{{ $ekskul->nama }}</div>
                                        <div class="text-sm text-gray-500">{{ $ekskul->deskripsi ?: '-' }}</div>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $ekskul->pembina?->name ?: '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $ekskul->jadwal }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $ekskul->lokasi }}</td>
                                    <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $ekskul->kuota }}</td>
                                    <td class="px-4 py-4 text-center">
                                        @if ($status)
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-700">
                                                {{ ucfirst($status) }}
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-400">{{ __('Belum daftar') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        @if (! $status)
                                            <form method="POST" action="{{ route('siswa.pendaftaran.store', $ekskul) }}">
                                                @csrf
                                                <x-primary-button>{{ __('Daftar') }}</x-primary-button>
                                            </form>
                                        @else
                                            <span class="text-sm text-gray-400">{{ __('-') }}</span>
                                        @endif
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
@endsection
