<<<<<<< Updated upstream
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notifikasi') }}
            </h2>
=======
@extends(
    auth()->user()->isAdmin() ? 'layouts.admin' :
    (auth()->user()->isPembina() ? 'layouts.pembina' : 'layouts.siswa')
)
>>>>>>> Stashed changes

            <form method="POST" action="{{ route('notifikasi.read-all') }}">
                @csrf
                @method('PATCH')
                <x-primary-button>{{ __('Tandai Semua Dibaca') }}</x-primary-button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="divide-y divide-gray-100">
                    @forelse ($notifikasi as $item)
                        <div class="p-5 {{ $item->dibaca ? 'bg-white' : 'bg-indigo-50' }}">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-semibold text-gray-900">{{ $item->judul }}</h3>
                                        @unless ($item->dibaca)
                                            <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded bg-indigo-100 text-indigo-700">{{ __('Baru') }}</span>
                                        @endunless
                                    </div>
                                    <p class="mt-1 text-sm text-gray-700">{{ $item->pesan }}</p>
                                    <p class="mt-2 text-xs text-gray-500">{{ $item->created_at->format('d/m/Y H:i') }}</p>
                                </div>

                                @unless ($item->dibaca)
                                    <form method="POST" action="{{ route('notifikasi.read', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                                            {{ __('Tandai dibaca') }}
                                        </button>
                                    </form>
                                @endunless
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-sm text-gray-500">
                            {{ __('Belum ada notifikasi.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            {{ $notifikasi->links() }}
        </div>
    </div>
</x-app-layout>
