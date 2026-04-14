{{-- resources/views/guru-mapel/mapel-karyawan.blade.php --}}
<x-app-layout>
    <x-slot name="title">Mata Pelajaran Yang Diampu</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Mata Pelajaran Yang Diampu</h2>
                <p class="text-sm text-gray-600 mt-1">
                     {{ $karyawan->nama_karyawan ?? 'Guru' }}
                </p>            
            </div>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto py-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            
            {{-- Header dengan Search --}}
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-chalkboard-user text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">Daftar Mata Pelajaran</p>
                            <p class="text-xs text-gray-500">Mata pelajaran yang Anda ajar</p>
                        </div>
                    </div>
                    
                    {{-- Search Box --}}
                    <form method="GET" action="{{ route('gurumapel.mapel-saya') }}" id="searchForm">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" 
                                   name="search"
                                   id="searchInput"
                                   value="{{ request('search') }}"
                                   placeholder="Cari mapel / kelas..." 
                                   class="w-full sm:w-72 pl-10 pr-10 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                   autocomplete="off">
                            @if(request('search'))
                                <button type="button" 
                                        onclick="window.location.href='{{ route('gurumapel.mapel-saya') }}'"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Mata Pelajaran</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kelas</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tahun Ajaran</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($mapelKaryawan as $item)
                        <tr class="hover:bg-gray-50 transition-all duration-200">
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ ($mapelKaryawan->currentPage() - 1) * $mapelKaryawan->perPage() + $loop->iteration }}
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-book-open text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                                    <i class="fas fa-users mr-1 text-xs"></i>
                                    Kelas {{ $item->kelas ?? '-' }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-calendar-alt mr-1.5 text-gray-400 text-xs"></i>
                                    {{ $item->tahun_ajaran ?? '-' }}
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                @if($item->status == 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        <i class="fas fa-circle text-green-500 text-xs mr-1"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        <i class="fas fa-circle text-red-500 text-xs mr-1"></i>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                        <i class="fas fa-chalkboard-user text-2xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-sm font-medium text-gray-700 mb-1">
                                        {{ request('search') ? 'Tidak ditemukan' : 'Belum ada mata pelajaran yang diampu' }}
                                    </h3>
                                    <p class="text-xs text-gray-500">
                                        {{ request('search') ? 'Coba dengan kata kunci lain' : 'Anda belum memiliki mata pelajaran yang diampu' }}
                                    </p>
                                    @if(request('search'))
                                    <a href="{{ route('gurumapel.mapel-saya') }}" class="mt-3 text-xs text-blue-500 hover:text-blue-600">
                                        <i class="fas fa-times mr-1"></i> Reset pencarian
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($mapelKaryawan->hasPages() || $mapelKaryawan->count() > 0)
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="text-sm text-gray-600">
                        @if(request('search'))
                            <span class="font-medium">{{ $mapelKaryawan->total() }}</span> mata pelajaran ditemukan
                        @else
                            <span class="font-medium">{{ $mapelKaryawan->total() }}</span> total mata pelajaran diampu
                        @endif
                        @if($mapelKaryawan->count() > 0)
                            <span class="text-gray-400 mx-2">•</span>
                            <span class="text-gray-600">
                                Menampilkan <span class="font-medium">{{ $mapelKaryawan->firstItem() }}</span>-<span class="font-medium">{{ $mapelKaryawan->lastItem() }}</span>
                            </span>
                        @endif
                    </div>
                    @if($mapelKaryawan->hasPages())
                    <div class="flex items-center space-x-1.5">
                        {{ $mapelKaryawan->appends(request()->query())->links() }}
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <style>
        [data-tooltip] {
            position: relative;
            cursor: pointer;
        }
        
        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 4px 8px;
            background: #1f2937;
            color: white;
            font-size: 11px;
            font-weight: normal;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s;
            pointer-events: none;
            margin-bottom: 8px;
            z-index: 50;
        }
        
        [data-tooltip]:hover:before {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(-3px);
        }
    </style>

    <script>
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.closest('form').submit();
                }
            });
        }
    </script>
</x-app-layout>