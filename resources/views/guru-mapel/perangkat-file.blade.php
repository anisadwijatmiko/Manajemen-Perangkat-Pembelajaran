<x-app-layout>
    <x-slot name="title">{{ $jenis->nama_jenis }} - {{ $guruMapel->karyawan->nama_karyawan }}</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $jenis->nama_jenis }}</h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $guruMapel->karyawan->nama_karyawan }} • {{ $guruMapel->mataPelajaran->nama_mapel }} • Kelas {{ $guruMapel->kelas }}
                </p>
            </div>
            <span class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg text-sm font-medium">
                <i class="fas fa-file mr-1"></i> {{ $perangkat->total() }} file
            </span>
        </div>
    </x-slot>

    {{-- Main Card --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        
        {{-- Header dengan Search & Filter --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <form method="GET" action="{{ route('gurumapel.perangkat.jenis', [$guruMapel->guru_mapelID, $jenis->jenisID]) }}" id="filterForm">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    
                    {{-- Search Box --}}
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari file..." 
                               class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    {{-- Filter Semester --}}
                    <div class="relative">
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <select name="semester" 
                                class="pl-10 pr-8 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white appearance-none">
                            <option value="">Semua Semester</option>
                            <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    </div>
                    
                    {{-- Tombol Aksi --}}
                    <div class="flex items-center gap-2">
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200">
                            <i class="fas fa-filter mr-2"></i> Filter
                        </button>
                        
                        @if(request('search') || request('semester'))
                        <a href="{{ route('gurumapel.perangkat.jenis', [$guruMapel->guru_mapelID, $jenis->jenisID]) }}" 
                           class="inline-flex items-center px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-all duration-200">
                            <i class="fas fa-undo mr-2"></i> Reset
                        </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel File --}}
        <div class="overflow-x-auto table-container">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Nama File</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Tahun Ajaran</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Semester</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Tanggal Upload</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-700 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($perangkat as $item)
                        @php
                            $ext = pathinfo($item->file_path, PATHINFO_EXTENSION);
                            $icon = match(strtolower($ext)) {
                                'pdf' => 'fa-file-pdf text-red-500',
                                'doc', 'docx' => 'fa-file-word text-blue-500',
                                'xls', 'xlsx' => 'fa-file-excel text-green-500',
                                'ppt', 'pptx' => 'fa-file-powerpoint text-orange-500',
                                'jpg', 'jpeg', 'png' => 'fa-file-image text-purple-500',
                                default => 'fa-file-alt text-gray-500'
                            };
                            
                            // Cek apakah user adalah admin atau pemilik file
                            $isAdmin = in_array(Auth::user()->role, ['super_admin', 'admin']);
                            $isOwner = Auth::user()->role == 'karyawan' && Auth::user()->karyawan && Auth::user()->karyawan->karyawanID == $guruMapel->karyawanID;
                            $canEdit = $isAdmin || $isOwner;
                        @endphp
                        <tr class="hover:bg-gray-50 transition-all duration-200">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas {{ $icon }}"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $item->nama_dokumen }}</p>
                                        @if($item->keterangan)
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $item->keterangan }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->tahun_ajaran }}</td>
                            
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $item->semester == 'Ganjil' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $item->semester }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Preview Button (khusus PDF) --}}
                                    @if(strtolower($ext) == 'pdf')
                                    <a href="{{ route('perangkat.preview', $item->perangkatID) }}" 
                                       target="_blank"
                                       class="inline-flex items-center justify-center w-9 h-9 bg-gray-50 text-purple-600 rounded-lg hover:bg-purple-50 hover:text-purple-700 transition-all duration-200"
                                       title="Lihat">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    @endif
                                    
                                    {{-- Download Button --}}
                                    <a href="{{ route('perangkat.download', $item->perangkatID) }}" 
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-download mr-2 text-blue-500"></i>
                                        Unduh
                                    </a>
                                    
                                    {{-- Edit Button (hanya untuk admin atau pemilik) --}}
                                    @if($canEdit)
                                    <a href="{{ route('perangkat.edit', $item->perangkatID) }}" 
                                       class="inline-flex items-center justify-center w-9 h-9 bg-gray-50 text-yellow-600 rounded-lg hover:bg-yellow-50 hover:text-yellow-700 transition-all duration-200"
                                       title="Edit">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                        <i class="fas fa-file text-2xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-sm font-medium text-gray-700 mb-1">
                                        @if(request('search') || request('semester'))
                                            Tidak ditemukan
                                        @else
                                            Belum ada file
                                        @endif
                                    </h3>
                                    <p class="text-xs text-gray-500">
                                        @if(request('search') || request('semester'))
                                            Coba dengan filter lain
                                        @else
                                            Belum ada file yang diupload
                                        @endif
                                    </p>
                                    @if(request('search') || request('semester'))
                                    <a href="{{ route('gurumapel.perangkat.jenis', [$guruMapel->guru_mapelID, $jenis->jenisID]) }}" 
                                       class="mt-3 text-xs text-blue-500 hover:text-blue-600">
                                        <i class="fas fa-times mr-1"></i> Reset filter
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
        @if($perangkat->hasPages() || $perangkat->count() > 0)
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                
                {{-- Info Total --}}
                <div class="text-sm text-gray-600">
                    @if(request('search') || request('semester'))
                        <span class="font-medium">{{ $perangkat->total() }}</span> file ditemukan
                    @else
                        <span class="font-medium">{{ $perangkat->total() }}</span> total file
                    @endif
                    
                    @if($perangkat->count() > 0)
                        <span class="text-gray-400 mx-2">•</span>
                        <span class="text-gray-600">
                            Menampilkan <span class="font-medium">{{ $perangkat->firstItem() }}</span>-<span class="font-medium">{{ $perangkat->lastItem() }}</span>
                        </span>
                    @endif
                </div>
                
                {{-- Tombol Pagination --}}
                @if($perangkat->hasPages())
                <div class="flex items-center space-x-1.5">
                    {{-- Previous --}}
                    @if($perangkat->onFirstPage())
                        <span class="inline-flex items-center justify-center w-9 h-9 text-gray-400 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-left text-xs"></i>
                        </span>
                    @else
                        <a href="{{ $perangkat->previousPageUrl() . (request()->getQueryString() ? '?' . request()->getQueryString() : '') }}" 
                           class="inline-flex items-center justify-center w-9 h-9 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-left text-xs"></i>
                        </a>
                    @endif
                    
                    {{-- Nomor Halaman --}}
                    @for ($i = 1; $i <= $perangkat->lastPage(); $i++)
                        @if($i == $perangkat->currentPage())
                            <span class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 border border-blue-600 rounded-lg">
                                {{ $i }}
                            </span>
                        @else
                            <a href="{{ $perangkat->url($i) . (request()->getQueryString() ? '&' . request()->getQueryString() : '') }}" 
                               class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                {{ $i }}
                            </a>
                        @endif
                    @endfor
                    
                    {{-- Next --}}
                    @if($perangkat->hasMorePages())
                        <a href="{{ $perangkat->nextPageUrl() . (request()->getQueryString() ? '?' . request()->getQueryString() : '') }}" 
                           class="inline-flex items-center justify-center w-9 h-9 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-right text-xs"></i>
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center w-9 h-9 text-gray-400 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-right text-xs"></i>
                        </span>
                    @endif
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const semesterSelect = document.querySelector('select[name="semester"]');
            if (semesterSelect) {
                semesterSelect.addEventListener('change', function() {
                    document.getElementById('filterForm').submit();
                });
            }
        });
    </script>
    @endpush

    <style>
        .overflow-x-auto {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }
        
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        
        @media (max-width: 768px) {
            table {
                min-width: 640px;
            }
        }
    </style>
</x-app-layout>