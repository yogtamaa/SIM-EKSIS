@extends(
    auth()->user()->isAdmin() ? 'layouts.admin' :
    (auth()->user()->isPembina() ? 'layouts.pembina' : 'layouts.siswa')
)

@section('title', 'Notifikasi')
@section('topbar_title', 'Notifikasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
        <div>
            <h2 class="font-bold text-lg text-gray-900">Pemberitahuan System</h2>
            <p class="text-xs text-gray-500">Daftar notifikasi aktivitas dan pengumuman untuk Anda.</p>
        </div>
        <form method="POST" action="{{ route('notifikasi.read-all') }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="px-3.5 py-2 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition">
                Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @if (session('success'))
        <div class="p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-100">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 divide-y divide-gray-100">
        @forelse ($notifikasi as $item)
            <div class="p-5 {{ $item->dibaca ? 'bg-white' : 'bg-indigo-50/60' }}">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $item->judul }}</h3>
                            @unless ($item->dibaca)
                                <span class="inline-flex px-2 py-0.5 text-[10px] font-bold rounded bg-indigo-100 text-indigo-700">Baru</span>
                            @endunless
                        </div>
                        <p class="mt-1 text-xs text-gray-600 leading-relaxed">{{ $item->pesan }}</p>
                        <p class="mt-2 text-[11px] text-gray-400">{{ $item->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    @unless ($item->dibaca)
                        <form method="POST" action="{{ route('notifikasi.read', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs font-semibold text-indigo-600 hover:text-indigo-900 whitespace-nowrap">
                                Tandai dibaca
                            </button>
                        </form>
                    @endunless
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-gray-500">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>

    <div>
        {{ $notifikasi->links() }}
    </div>
</div>
@endsection
