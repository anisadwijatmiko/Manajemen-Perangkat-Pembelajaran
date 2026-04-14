<x-app-layout>
    <x-slot name="title">Log Aktivitas</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Log Aktivitas</h2>
                <p class="text-sm text-gray-600 mt-1">Catatan semua aktivitas pengguna</p>
            </div>
            <div></div>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        
        <!-- SEARCH & FILTER -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" 
                           id="searchInput"
                           placeholder="Cari pengguna atau target..." 
                           value="{{ request('search') }}"
                           class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <select id="aksiFilter" class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Aksi</option>
                    <option value="UPLOAD" {{ request('aksi') == 'UPLOAD' ? 'selected' : '' }}>📤 Unggah</option>
                    <option value="DOWNLOAD" {{ request('aksi') == 'DOWNLOAD' ? 'selected' : '' }}>📥 Unduh</option>
                    <option value="PREVIEW" {{ request('aksi') == 'PREVIEW' ? 'selected' : '' }}>👁️ Pratinjau</option>
                    <option value="EDIT" {{ request('aksi') == 'EDIT' ? 'selected' : '' }}>✏️ Ubah</option>
                    <option value="HAPUS" {{ request('aksi') == 'HAPUS' ? 'selected' : '' }}>🗑️ Hapus</option>
                    <option value="EXPORT" {{ request('aksi') == 'EXPORT' ? 'selected' : '' }}>📎 Export</option>
                </select>
                
                <button id="resetFilterBtn" 
                        class="inline-flex items-center px-3 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-undo-alt mr-1"></i> Reset
                </button>
            </div>
        </div>

        <!-- TABEL LOG -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Waktu</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Pengguna</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Target</th>
                    </tr>
                </thead>
                <tbody id="logsContainer" class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                    <tr class="log-row hover:bg-blue-50/30 transition-all duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400 text-xs"></i>
                                <span class="text-sm text-gray-600">{{ $log->created_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center flex-shrink-0">
                                    <span class="text-blue-700 font-semibold text-xs">
                                        {{ strtoupper(substr($log->user_nama, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $log->user_nama }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        <i class="fas fa-tag mr-1 text-gray-400"></i>
                                        {{ $log->user_role }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            @php
                                $aksiIndonesia = match($log->aksi) {
                                    'UPLOAD' => 'Unggah',
                                    'DOWNLOAD' => 'Unduh',
                                    'PREVIEW' => 'Pratinjau',
                                    'EDIT' => 'Ubah',
                                    'HAPUS' => 'Hapus',
                                    'EXPORT' => 'Export',
                                    default => $log->aksi
                                };
                                $warna = match($log->aksi) {
                                    'UPLOAD' => 'bg-green-100 text-green-700',
                                    'DOWNLOAD' => 'bg-blue-100 text-blue-700',
                                    'PREVIEW' => 'bg-purple-100 text-purple-700',
                                    'EDIT' => 'bg-yellow-100 text-yellow-700',
                                    'HAPUS' => 'bg-red-100 text-red-700',
                                    'EXPORT' => 'bg-indigo-100 text-indigo-700',
                                    default => 'bg-gray-100 text-gray-700'
                                };
                                $icon = match($log->aksi) {
                                    'UPLOAD' => 'fa-upload',
                                    'DOWNLOAD' => 'fa-download',
                                    'PREVIEW' => 'fa-eye',
                                    'EDIT' => 'fa-edit',
                                    'HAPUS' => 'fa-trash-alt',
                                    'EXPORT' => 'fa-file-export',
                                    default => 'fa-info'
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $warna }}">
                                <i class="fas {{ $icon }} text-xs"></i>
                                {{ $aksiIndonesia }}
                            </span>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-file-alt text-gray-400 text-sm"></i>
                                <span class="text-sm text-gray-700">{{ $log->target_nama ?? '-' }}</span>
                            </div>
                            @if($log->keterangan)
                            <p class="text-xs text-gray-400 mt-1">{{ $log->keterangan }}</p>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <x-table.empty-state 
                        icon="fa-history"
                        title="{{ request('search') || request('aksi') ? 'Tidak Ditemukan' : 'Belum Ada Aktivitas' }}"
                        message="{{ request('search') || request('aksi') ? 'Tidak ada aktivitas dengan filter yang dipilih' : 'Lakukan unggah atau unduh file untuk melihat log' }}"
                        :searchTerm="request('search')"
                        :resetUrl="route('perangkat.log.aktivitas')"
                        colspan="4"
                    />
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
                <x-table.pagination 
                    :paginator="$logs" 
                    :searchQuery="request('search')"
                    :showInfo="true"
                    :compact="true"
                />
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const aksiFilter = document.getElementById('aksiFilter');
        const resetBtn = document.getElementById('resetFilterBtn');
        
        let debounceTimer;
        
        function applyFilter() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const params = new URLSearchParams();
                const searchValue = searchInput.value.trim();
                const aksiValue = aksiFilter.value;
                
                if (searchValue) params.append('search', searchValue);
                if (aksiValue) params.append('aksi', aksiValue);
                
                const queryString = params.toString();
                const newUrl = queryString ? window.location.pathname + '?' + queryString : window.location.pathname;
                
                window.location.href = newUrl;
            }, 500);
        }
        
        searchInput.addEventListener('input', applyFilter);
        aksiFilter.addEventListener('change', applyFilter);
        
        resetBtn.addEventListener('click', function() {
            window.location.href = window.location.pathname;
        });
    });
    </script>
</x-app-layout>