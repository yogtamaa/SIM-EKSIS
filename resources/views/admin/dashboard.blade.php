<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard / Kesiswaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Menu Pintas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Kelola Ekskul -->
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Manajemen Ekstrakurikuler') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Kelola master data ekstrakurikuler, pembina, jadwal, lokasi, dan kuota anggota.') }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('admin.ekstrakurikuler.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                            {{ __('Buka Manajemen Ekskul') }}
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Validasi Sertifikat') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Periksa sertifikat prestasi siswa, lalu setujui atau tolak dengan alasan.') }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('admin.sertifikat.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                            {{ __('Buka Validasi Sertifikat') }}
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <a href="{{ route('admin.portofolio.index') }}" class="mt-3 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                            {{ __('Buka Portofolio Siswa') }}
                        </a>
                    </div>
                </div>

                <!-- Card Info Dashboard -->
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Status Sistem') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Sistem berjalan normal terhubung ke basis data MySQL. Hak akses kesiswaan aktif.') }}</p>
                    </div>
                    <div class="mt-6 text-sm text-gray-500 flex items-center">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                        {{ __('Database Terhubung: MySQL') }}
                    </div>
                </div>
            </div>

            <!-- Manajemen Siswa Section -->
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Manajemen Siswa: Impor Data Siswa') }}</h3>
                    
                    @if (session('success'))
                        <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 font-medium" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 font-medium" role="alert">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="max-w-xl">
                        <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Pilih File Excel (.xlsx, .xls, .csv)') }}
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-indigo-400 transition-colors">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h32a4 4 0 004-4V16m-16-8v8m0-8a9 9 0 11-18 0v8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                <span>{{ __('Unggah file') }}</span>
                                                <input id="file-upload" name="file" type="file" class="sr-only" accept=".xlsx,.xls,.csv" required>
                                            </label>
                                            <p class="pl-1">{{ __('atau seret dan lepas') }}</p>
                                        </div>
                                        <p class="text-xs text-gray-500" id="file-name-display">{{ __('XLSX, XLS, atau CSV sampai 10MB') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>
                                    {{ __('Impor Data Siswa') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

                    <script>
                        document.getElementById('file-upload').addEventListener('change', function(e) {
                            const fileName = e.target.files[0]?.name || 'Tidak ada file terpilih';
                            document.getElementById('file-name-display').textContent = 'Terpilih: ' + fileName;
                        });
                    </script>

                    <div class="mt-8 border-t pt-6">
                        <h4 class="text-sm font-semibold text-gray-800 mb-2">{{ __('Format Excel yang Diterima:') }}</h4>
                        <p class="text-sm text-gray-600 mb-4">{{ __('Pastikan baris pertama berisi header kolom berikut:') }}</p>
                        <div class="overflow-x-auto max-w-lg">
                            <table class="min-w-full divide-y divide-gray-200 border text-sm text-gray-700">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-medium border-b">{{ __('nis') }}</th>
                                        <th class="px-4 py-2 text-left font-medium border-b">{{ __('nama') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr>
                                        <td class="px-4 py-2 border-b">12345678</td>
                                        <td class="px-4 py-2 border-b">Budi Santoso</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 border-b">87654321</td>
                                        <td class="px-4 py-2 border-b">Siti Aminah</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
