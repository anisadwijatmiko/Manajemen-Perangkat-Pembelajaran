{{-- resources/views/jenis-perangkat/index.blade.php --}}
<x-app-layout>
    <x-slot name="title">Data Jenis Perangkat</x-slot>
    
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/components/table-actions.css') }}">
    @endpush
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Data Jenis Perangkat</h2>
                <p class="text-sm text-gray-600 mt-1">
                    Kelola semua data jenis perangkat
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <a href="{{ route('jenisperangkat.create') }}" 
                   class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-all duration-200 w-full md:w-auto justify-center">
                    <i class="fas fa-plus mr-2"></i> 
                    <span>Tambah Jenis Perangkat</span>
                </a>
                
                {{-- Search Box --}}
                <div class="relative w-full md:w-auto">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" 
                           id="searchInput"
                           placeholder="Cari jenis perangkat..." 
                           class="w-full md:w-80 pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           autocomplete="off"
                           value="{{ request('search') }}">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto table-container">
            <table class="w-full responsive-table">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">No</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Nama Jenis Perangkat</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Dibuat</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-700 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="jenisPerangkatTableBody">
                    @if($jenisPerangkat->isEmpty() && !request('search'))
                        <x-loading-spinner type="table" colspan="4" text="Memuat data jenis perangkat..." />
                    @else
                        @include('jenis-perangkat.partials.table-body', ['jenisPerangkat' => $jenisPerangkat])
                    @endif
                </tbody>
            </table>
        </div>

        <div id="paginationContainer">
            <x-table.pagination 
                :paginator="$jenisPerangkat" 
                :searchQuery="request('search')"
                :showInfo="true"
                :compact="true"
            />
        </div>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('jenisPerangkatTableBody');
        const paginationContainer = document.getElementById('paginationContainer');
        let debounceTimer;
        let currentSearch = '';
        
        function loadData() {
            const searchValue = searchInput.value.trim();
            
            if (searchValue === currentSearch) return;
            
            clearTimeout(debounceTimer);
            
            if (typeof LoadingSpinner !== 'undefined') {
                LoadingSpinner.showInContainer('jenisPerangkatTableBody', {
                    colspan: 4,
                    text: 'Mencari data jenis perangkat...',
                    size: 'md'
                });
            } else {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mb-3"></div>
                                <p class="text-sm text-gray-500">Mencari data...</p>
                            </div>
                        </td>
                    </tr>
                `;
            }
            
            debounceTimer = setTimeout(() => {
                currentSearch = searchValue;
                
                fetch(`{{ route('jenisperangkat.index') }}?search=${encodeURIComponent(searchValue)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.getElementById('jenisPerangkatTableBody');
                    const newPagination = doc.getElementById('paginationContainer');
                    
                    if (newContent) {
                        tableBody.innerHTML = newContent.innerHTML;
                    }
                    if (newPagination) {
                        paginationContainer.innerHTML = newPagination.innerHTML;
                    }
                    
                    const newUrl = searchValue ? `{{ route('jenisperangkat.index') }}?search=${encodeURIComponent(searchValue)}` : '{{ route('jenisperangkat.index') }}';
                    window.history.pushState({}, '', newUrl);
                })
                .catch(error => {
                    console.error('Error:', error);
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-red-500">
                                Gagal memuat data
                            </td>
                        </tr>
                    `;
                });
            }, 300);
        }
        
        if (searchInput) {
            searchInput.addEventListener('input', loadData);
        }
    });
    </script>

    <style>
        .highlight-match {
            background-color: #FEF3C7;
            padding: 0 2px;
            border-radius: 3px;
            color: #92400E;
            font-weight: 600;
        }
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
        .data-row:hover {
            background-color: #F3F4F6;
        }
        @media (max-width: 768px) {
            table {
                min-width: 640px;
            }
        }
    </style>
</x-app-layout>