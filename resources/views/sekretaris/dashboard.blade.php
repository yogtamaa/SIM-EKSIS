<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Sekretaris Ekskul Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Selamat Datang, Sekretaris Ekskul!') }}</h3>
                    <p class="text-gray-600 mb-4">{{ __('Tugas utama Anda adalah melakukan scan QR Code anggota saat latihan atau kegiatan berlangsung.') }}</p>
                    
                    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-md">
                        <p class="text-sm text-amber-700 font-medium">
                            {{ __('Detail Akun:') }}
                        </p>
                        <ul class="list-disc pl-5 mt-1 text-sm text-amber-600">
                            <li><strong>Nama:</strong> {{ auth()->user()->name }}</li>
                            <li><strong>Email:</strong> {{ auth()->user()->email }}</li>
                            <li><strong>Role:</strong> {{ ucfirst(auth()->user()->role) }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
