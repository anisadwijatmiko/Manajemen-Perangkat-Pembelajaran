<!-- resources/views/perangkat-pembelajaran/index.blade.php -->
<x-app-layout>
    <x-slot name="title">Perangkat Pembelajaran</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Perangkat Pembelajaran</h2>
                <p class="text-sm text-gray-600 mt-1">
                    @php
                        $userRole = Auth::user()->role;
                    @endphp
                    
                    @if($userRole == 'karyawan')
                        Perangkat pembelajaran saya
                    @else
                        Kelola semua perangkat pembelajaran
                    @endif
                </p>
            </div>
            
            <div class="flex items-center gap-3">
                @if(in_array($userRole, ['super_admin', 'admin']))
                    <a href="{{ route('perangkat.export.all.excel') }}?{{ http_build_query(request()->query()) }}" 
                       class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                        <i class="fas fa-file-excel mr-2"></i> 
                        Ekspor Semua Excel
                    </a>
                    
                    <a href="{{ route('perangkat.export.all.pdf') }}?{{ http_build_query(request()->query()) }}" 
                       class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                        <i class="fas fa-file-pdf mr-2"></i> 
                        Ekspor Semua PDF
                    </a>
                @endif

                @if(in_array($userRole, ['super_admin', 'admin', 'karyawan']))
                    <a href="{{ route('perangkat.create') }}" 
                       class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                        <i class="fas fa-upload mr-2"></i> 
                        Unggah File
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        @forelse($jenisPerangkat as $index => $jenis)
            @php
                $warnaList = [
                    'bg-amber-50 text-amber-600 border-amber-200',
                    'bg-blue-50 text-blue-600 border-blue-200',
                    'bg-green-50 text-green-600 border-green-200',
                    'bg-purple-50 text-purple-600 border-purple-200',
                    'bg-pink-50 text-pink-600 border-pink-200',
                    'bg-indigo-50 text-indigo-600 border-indigo-200',
                    'bg-red-50 text-red-600 border-red-200',
                    'bg-orange-50 text-orange-600 border-orange-200',
                    'bg-teal-50 text-teal-600 border-teal-200',
                    'bg-cyan-50 text-cyan-600 border-cyan-200',
                ];
                $warna = $warnaList[$index % count($warnaList)];
                $totalFiles = $jenis->perangkat_count ?? 0;
                $delay = $index * 50;
            @endphp
            
            <a href="{{ route('perangkat.by.jenis', $jenis->jenisID) }}" 
               class="card-item bg-white rounded-xl border border-gray-200 p-5 shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-200 group"
               style="animation-delay: {{ $delay }}ms;">
                <div class="flex items-center gap-4">
                    <div class="{{ $warna }} p-3 rounded-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <i class="fas fa-folder text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-base font-semibold text-gray-800 group-hover:text-blue-600 transition-colors duration-200">
                            {{ $jenis->nama_jenis }}
                        </h3>
                        <div class="flex items-center gap-2 mt-1">
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-file-alt text-xs"></i>
                                <span class="font-medium {{ $totalFiles > 0 ? 'text-blue-600' : 'text-gray-400' }}">
                                    {{ $totalFiles }} file
                                </span>
                            </p>
                            @if($totalFiles > 0)
                                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-600 rounded-full">
                                    {{ $totalFiles }} dokumen
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-1 sm:col-span-2">
                <div class="px-6 py-16 text-center bg-white rounded-xl border border-gray-200">
                    <div class="flex flex-col items-center justify-center">
                        <div class="h-20 w-20 rounded-full bg-gray-100 flex items-center justify-center mb-5">
                            <i class="fas fa-folder-open text-3xl text-gray-400"></i>
                        </div>
                        <h3 class="text-base font-semibold text-gray-700 mb-2">
                            Belum ada jenis perangkat
                        </h3>
                        <p class="text-sm text-gray-500 mb-6 max-w-sm">
                            Mulai dengan menambahkan jenis perangkat pembelajaran seperti RPP, Silabus, Modul Ajar, dll.
                        </p>
                        @if(in_array($userRole, ['super_admin', 'admin']))
                        <a href="{{ route('jenisperangkat.create') }}" 
                           class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-all duration-200">
                            <i class="fas fa-plus mr-2"></i> 
                            Tambah Jenis Perangkat
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($jenisPerangkat->isNotEmpty())
    <div class="flex flex-col sm:flex-row justify-between items-center text-xs text-gray-400 border-t border-gray-200 pt-6 mt-6 gap-3">
        <div class="flex items-center gap-4">
            <span>
                <i class="fas fa-info-circle mr-1"></i>
                Klik folder untuk melihat detail perangkat pembelajaran
            </span>
            @php
                $totalAllFiles = $jenisPerangkat->sum(function($jenis) {
                    return $jenis->perangkat_count ?? 0;
                });
            @endphp
            @if($totalAllFiles > 0)
            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full font-medium text-xs">
                Total: {{ $totalAllFiles }} file
            </span>
            @endif
        </div>
        
        <div class="flex items-center gap-2">
            <i class="fas fa-mouse-pointer text-gray-400"></i>
            <span>{{ $jenisPerangkat->count() }} jenis perangkat</span>
        </div>
    </div>
    @endif

    <style>
        @keyframes scaleUp {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .card-item {
            animation: scaleUp 0.3s ease-out both;
        }
    </style>
</x-app-layout>