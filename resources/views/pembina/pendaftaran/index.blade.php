<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Validasi Pendaftaran Ekstrakurikuler') }}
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
                    @if ($pendaftaran->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Belum ada pendaftaran untuk ekstrakurikuler binaan Anda.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Siswa') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Ekskul') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">{{ __('Tanggal') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Status') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($pendaftaran as $item)
                                        <tr>
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-gray-900">{{ $item->siswa->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $item->siswa->nis }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->ekstrakurikuler->nama }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700">{{ $item->tanggal_daftar->format('d/m/Y') }}</td>
                                            <td class="px-4 py-4 text-center">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-700">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4">
                                                @if ($item->status === \App\Models\Pendaftaran::STATUS_PENDING)
                                                    <div class="flex flex-col justify-center gap-2 sm:flex-row">
                                                        <form method="POST" action="{{ route('pembina.pendaftaran.accept', $item) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="inline-flex min-h-[40px] w-full items-center justify-center rounded-eksis-input bg-eksis-teal px-4 py-2 text-xs font-bold uppercase tracking-[0.08em] text-eksis-navy transition hover:bg-eksis-cyan sm:w-auto">
                                                                {{ __('Terima') }}
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="{{ route('pembina.pendaftaran.reject', $item) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="inline-flex min-h-[40px] w-full items-center justify-center rounded-eksis-input border border-[#276485]/20 bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.08em] text-[#276485] transition hover:border-[#276485]/40 hover:bg-eksis-canvas sm:w-auto">
                                                                {{ __('Tolak') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <div class="text-center text-sm text-gray-400">{{ __('Sudah divalidasi') }}</div>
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
    </div>
</x-app-layout>
