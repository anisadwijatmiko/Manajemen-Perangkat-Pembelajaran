{{-- resources/views/perangkat-pembelajaran/by-jenis.blade.php --}}
<x-app-layout>
    <x-slot name="title">{{ $jenis->nama_jenis }} - Perangkat Pembelajaran</x-slot>
    
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/components/table-actions.css') }}">
    @endpush

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center text-sm text-gray-500 mb-1">
                    <a href="{{ route('perangkat.index') }}" class="hover:text-blue-600">Perangkat</a>
                    <i class="fas fa-chevron-right text-xs text-gray-400 mx-2"></i>
                    <span class="text-gray-700 font-medium">{{ $jenis->nama_jenis }}</span>
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $jenis->nama_jenis }}</h2>
                <p class="text-sm text-gray-600 mt-1">
                    Kelola semua perangkat pembelajaran {{ $jenis->nama_jenis }}
                </p>
            </div>
            
            @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
            <a href="{{ route('perangkat.create', ['jenis' => $jenis->jenisID]) }}" 
               class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                <i class="fas fa-upload mr-2"></i> Unggah File
            </a>
            @endif
        </div>
    </x-slot>

    @php
        $isAdmin = in_array(Auth::user()->role, ['super_admin', 'admin']);
    @endphp

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        
        <!-- STATISTIK CARD SEDERHANA -->
        <div class="px-6 py-3 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center">
                            <i class="fas fa-book text-blue-600 text-xs"></i>
                        </div>
                        <span class="text-sm"><span class="font-semibold">{{ $mapels->total() }}</span> Mapel</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 bg-green-100 rounded flex items-center justify-center">
                            <i class="fas fa-file-alt text-green-600 text-xs"></i>
                        </div>
                        <span class="text-sm"><span class="font-semibold">{{ $totalFiles }}</span> File</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEARCH & FILTER BAR -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <form method="GET" action="{{ route('perangkat.by.jenis', $jenis->jenisID) }}" id="filterForm">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[200px]">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" 
                               name="search"
                               id="searchInput"
                               value="{{ request('search') }}"
                               placeholder="Cari mapel atau guru..." 
                               class="w-full pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <button type="button" onclick="toggleFilterPanel()" class="inline-flex items-center justify-center px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-filter mr-2 text-gray-500"></i>
                        <span id="filterBtnText">Filter</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transition-transform" id="filterChevron"></i>
                    </button>
                    
                    @if(request()->anyFilled(['search', 'status', 'guru_id', 'semester', 'tahun_ajaran', 'kelas']))
                    <a href="{{ route('perangkat.by.jenis', $jenis->jenisID) }}" class="inline-flex items-center justify-center px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-undo-alt mr-2"></i> Reset
                    </a>
                    @endif
                </div>
                
                <div id="filterPanel" style="display: none;" class="mt-4 pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                        <select name="status" class="filter-select px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        </select>
                        
                        <select name="guru_id" class="filter-select px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                            <option value="">Semua Guru</option>
                            @foreach($semuaGuru as $guru)
                                <option value="{{ $guru->karyawanID }}" {{ request('guru_id') == $guru->karyawanID ? 'selected' : '' }}>
                                    {{ $guru->nama_karyawan }}
                                </option>
                            @endforeach
                        </select>
                        
                        <select name="kelas" class="filter-select px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                            <option value="">Semua Kelas</option>
                            <option value="X" {{ request('kelas') == 'X' ? 'selected' : '' }}>Kelas X</option>
                            <option value="XI" {{ request('kelas') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                            <option value="XII" {{ request('kelas') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                        </select>
                        
                        <select name="semester" class="filter-select px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                            <option value="">Semua Semester</option>
                            <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                            <option value="Tahunan" {{ request('semester') == 'Tahunan' ? 'selected' : '' }}>Tahunan</option>
                        </select>
                        
                        <select name="tahun_ajaran" class="filter-select px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                            <option value="">Semua Tahun</option>
                            @foreach($daftarTahun as $tahun)
                                <option value="{{ $tahun }}" {{ request('tahun_ajaran') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                            @endforeach
                        </select>
                        
                        <div class="flex gap-2">
                            <button type="submit" formaction="{{ route('perangkat.export.by.jenis.excel', $jenis->jenisID) }}" 
                                    class="flex items-center justify-center w-10 h-10 text-green-600 bg-green-50 rounded-lg hover:bg-green-100 transition" 
                                    title="Export ke Excel">
                                <i class="fas fa-file-excel text-lg"></i>
                            </button>
                            <button type="submit" formaction="{{ route('perangkat.export.by.jenis.pdf', $jenis->jenisID) }}" 
                                    class="flex items-center justify-center w-10 h-10 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition" 
                                    title="Export ke PDF">
                                <i class="fas fa-file-pdf text-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- TABEL MAPEL -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">No</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Mata Pelajaran</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Guru Pengampu</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Kelas</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-700 uppercase">Jumlah File</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($mapels as $index => $mapel)
                    <tr class="hover:bg-gray-50 transition-colors duration-200 cursor-pointer group"
                        onclick="window.location.href='{{ route('perangkat.by.mapel', [$jenis->jenisID, $mapel->guru_mapelID]) }}'">
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ ($mapels->currentPage() - 1) * $mapels->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition">
                                    <i class="fas fa-book text-blue-600 text-sm"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $mapel->mataPelajaran->nama_mapel }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $mapel->karyawan->nama_karyawan ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $mapel->kelas ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ ($mapel->perangkat_count ?? 0) > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $mapel->perangkat_count ?? 0 }} file
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-folder-open text-2xl text-gray-400"></i>
                                </div>
                                <h3 class="text-sm font-medium text-gray-700 mb-1">
                                    {{ request()->anyFilled(['search', 'status', 'guru_id', 'semester', 'tahun_ajaran', 'kelas']) ? 'Tidak ditemukan' : 'Belum ada data' }}
                                </h3>
                                <p class="text-xs text-gray-500">
                                    {{ request()->anyFilled(['search', 'status', 'guru_id', 'semester', 'tahun_ajaran', 'kelas']) ? 'Coba dengan filter yang berbeda' : 'Belum ada mata pelajaran yang terdaftar' }}
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $mapels->appends(request()->query())->links() }}
        </div>

    </div>

    <script>
    function toggleFilterPanel() {
        var panel = document.getElementById('filterPanel');
        var chevron = document.getElementById('filterChevron');
        var btnText = document.getElementById('filterBtnText');
        
        if (panel.style.display === 'none' || panel.style.display === '') {
            panel.style.display = 'block';
            chevron.style.transform = 'rotate(180deg)';
            btnText.textContent = 'Sembunyikan';
        } else {
            panel.style.display = 'none';
            chevron.style.transform = 'rotate(0deg)';
            btnText.textContent = 'Filter';
        }
    }
    
    function debounce(func, wait) {
        let timeout;
        return function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, arguments), wait);
        };
    }
    
    function submitForm() {
        document.getElementById('filterForm').submit();
    }
    
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            submitForm();
        }, 500));
    }
    
    var hasActiveFilters = {{ request()->anyFilled(['status', 'guru_id', 'semester', 'tahun_ajaran', 'kelas']) ? 'true' : 'false' }};
    if (hasActiveFilters) {
        var panel = document.getElementById('filterPanel');
        var chevron = document.getElementById('filterChevron');
        var btnText = document.getElementById('filterBtnText');
        if (panel) {
            panel.style.display = 'block';
            if (chevron) chevron.style.transform = 'rotate(180deg)';
            if (btnText) btnText.textContent = 'Sembunyikan';
        }
    }
    
    var selects = document.querySelectorAll('.filter-select');
    for (var i = 0; i < selects.length; i++) {
        selects[i].addEventListener('change', function() {
            submitForm();
        });
    }
    </script>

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
                min-width: 700px;
            }
        }
    </style>
</x-app-layout>