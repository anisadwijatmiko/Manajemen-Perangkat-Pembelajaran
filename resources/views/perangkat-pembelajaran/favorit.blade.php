<x-app-layout>
    <x-slot name="title">Favorit Saya</x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Favorit Saya</h2>
                <p class="text-sm text-gray-600 mt-1">Kumpulan file yang sudah Anda tandai</p>
            </div>
        </div>
    </x-slot>

    <x-slot name="sidebar">
        @include('layouts.sidebar')
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                
                {{-- Header dengan Search --}}
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        
                        {{-- Search Box --}}
                        <form method="GET" action="{{ route('favorit.saya') }}" id="searchForm" class="w-full md:w-auto">
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" 
                                       name="search"
                                       id="searchInput"
                                       value="{{ request('search') }}"
                                       placeholder="Cari favorit..." 
                                       class="w-full md:w-80 pl-10 pr-10 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       autocomplete="off">
                                @if(request('search'))
                                <button type="button" 
                                        onclick="window.location.href='{{ route('favorit.saya') }}'"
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
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">No</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Nama File</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Kode Arsip</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Jenis</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Tanggal Ditandai</th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-700 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($favorit as $index => $item)
                            <tr class="hover:bg-gray-50 transition data-row">
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ ($favorit->currentPage() - 1) * $favorit->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-file-pdf text-red-400"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">
                                                @if(request('search'))
                                                    @php
                                                        $search = request('search');
                                                        $nama = $item->perangkat->nama_dokumen;
                                                        $highlighted = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $nama);
                                                    @endphp
                                                    {!! $highlighted !!}
                                                @else
                                                    {{ $item->perangkat->nama_dokumen }}
                                                @endif
                                            </p>
                                            <p class="text-xs text-gray-400">{{ $item->perangkat->guruMapel->mataPelajaran->nama_mapel ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->perangkat->kode_arsip ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->perangkat->jenisPerangkat->nama_jenis ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="relative inline-block">
                                        <button onclick="bukaDropdown({{ $item->perangkatID }})" 
                                                class="p-1 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div id="dropdown-{{ $item->perangkatID }}" 
                                             class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-20">
                                            <a href="{{ route('perangkat.download', $item->perangkatID) }}" 
                                               class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                <i class="fas fa-download w-4 text-blue-500"></i>
                                                <span>Unduh</span>
                                            </a>
                                            <a href="{{ route('perangkat.preview', $item->perangkatID) }}" target="_blank" 
                                               class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                <i class="fas fa-eye w-4 text-purple-500"></i>
                                                <span>Pratinjau</span>
                                            </a>
                                            <form action="{{ route('favorit.toggle', $item->perangkatID) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit" class="flex items-center gap-2 px-3 py-2 text-sm text-yellow-600 hover:bg-yellow-50 w-full text-left">
                                                    <i class="fa-regular fa-star w-4"></i>
                                                    <span>Unfavorit</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-star-o text-4xl text-gray-300 mb-3"></i>
                                        <p class="text-sm text-gray-500">Belum ada file favorit</p>
                                        <p class="text-xs text-gray-400 mt-1">Klik ⭐ pada file untuk menandai favorit</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                 {{-- Pagination --}}
                <x-table.pagination 
                    :paginator="$favorit" 
                    :searchQuery="request('search')"
                    :showInfo="true"
                    :compact="true"
                />
            </div>
        </div>
    </div>

    <style>
        .highlight-match {
            background-color: #FEF3C7;
            padding: 0 2px;
            border-radius: 3px;
            color: #92400E;
            font-weight: 600;
        }
        .data-row:hover {
            background-color: #F3F4F6;
        }
        @media (max-width: 768px) {
            table { min-width: 640px; }
        }
    </style>

    <script>
    function bukaDropdown(id) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
            if (el.id !== `dropdown-${id}`) el.classList.add('hidden');
        });
        const dropdown = document.getElementById(`dropdown-${id}`);
        if (dropdown) dropdown.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        if (!event.target.closest('[onclick^="bukaDropdown"]') && !event.target.closest('[id^="dropdown-"]')) {
            document.querySelectorAll('[id^="dropdown-"]').forEach(el => el.classList.add('hidden'));
        }
    });

    // Search on enter
    document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('searchForm').submit();
        }
    });
    </script>
</x-app-layout>