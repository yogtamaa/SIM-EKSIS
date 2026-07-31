<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Siswa Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Selamat Datang, Siswa!') }}</h3>
                    <p class="text-gray-600 mb-4">{{ __('Di sini Anda dapat melihat katalog ekstrakurikuler, mendaftar maksimal 2 ekskul, dan melihat QR Code aktif setelah diterima.') }}</p>
                    
                    <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md">
                        <p class="text-sm text-emerald-700 font-medium">
                            {{ __('Detail Akun:') }}
                        </p>
                        <ul class="list-disc pl-5 mt-1 text-sm text-emerald-600">
                            <li><strong>Nama:</strong> {{ auth()->user()->name }}</li>
                            <li><strong>NIS:</strong> {{ auth()->user()->nis }}</li>
                            <li><strong>Role:</strong> {{ ucfirst(auth()->user()->role) }}</li>
                        </ul>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('siswa.pendaftaran.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            {{ __('Buka Katalog Ekskul') }}
                        </a>
                        <a href="{{ route('siswa.sertifikat.index') }}" class="ml-3 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                            {{ __('Upload Sertifikat') }}
                        </a>
                        <a href="{{ route('siswa.portofolio.index') }}" class="ml-3 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                            {{ __('E-Portofolio') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
