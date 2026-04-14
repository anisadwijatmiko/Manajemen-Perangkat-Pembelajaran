@forelse($guruMapel as $item)
@php 
    $guru = $item->karyawan;
    $mapel = $item->mataPelajaran;
@endphp

<tr class="hover:bg-gray-50 transition-all duration-200 cursor-pointer mapel-item-row" 
    data-guru-mapel-id="{{ $item->guru_mapelID }}"
    onclick="toggleJenisPerangkatKaryawan(this, '{{ $item->guru_mapelID }}', '{{ $mapel->nama_mapel ?? '' }}')">
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ ($guruMapel->currentPage() - 1) * $guruMapel->perPage() + $loop->iteration }}
    </td>
    
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 border border-blue-200 flex items-center justify-center flex-shrink-0">
                <span class="text-blue-700 font-semibold text-sm">
                    {{ strtoupper(substr($guru->nama_karyawan ?? '?', 0, 1)) }}
                </span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-900">{{ $guru->nama_karyawan ?? '-' }}</p>
                <p class="text-xs text-gray-400 mt-0.5">
                    <i class="fas fa-id-card mr-1 text-gray-400"></i>
                    NIP: {{ $guru->nip ?? '-' }}
                </p>
            </div>
        </div>
    </td>
    
    <td class="px-6 py-4">
        <div class="flex items-center gap-2">
            <i class="fas fa-book-open text-blue-400 text-sm"></i>
            <span class="text-sm font-medium text-gray-800">{{ $mapel->nama_mapel ?? '-' }}</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-600 ml-2">
                {{ $item->kelas ?? '-' }}
            </span>
        </div>
    </td
</tr>

{{-- Baris untuk jenis perangkat (nested) --}}
<tr id="jenis-list-{{ $item->guru_mapelID }}" class="jenis-row hidden">
    <td colspan="3" class="px-6 py-4 bg-gray-50/50">
        <div class="pl-8 border-l-2 border-blue-200 ml-6">
            <div id="loading-jenis-{{ $item->guru_mapelID }}" class="text-center py-4 hidden">
                <i class="fas fa-spinner fa-spin mr-2 text-blue-500 loading-spinner"></i>
                <span class="text-sm text-gray-500">Memuat perangkat pembelajaran...</span>
            </div>
            <div id="jenis-container-{{ $item->guru_mapelID }}" class="space-y-2"></div>
        </div>
    </td
</tr>

{{-- Baris untuk file (nested dari jenis) --}}
<tr id="file-list-{{ $item->guru_mapelID }}" class="file-row hidden">
    <td colspan="3" class="px-6 py-4 bg-gray-50/50">
        <div class="pl-12 border-l-2 border-amber-200 ml-12">
            <div id="file-container-{{ $item->guru_mapelID }}" class="space-y-2"></div>
        </div>
    </td
</tr>

@empty
<tr>
    <td colspan="3" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <div class="h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                <i class="fas fa-chalkboard-teacher text-2xl text-gray-400"></i>
            </div>
            <h3 class="text-sm font-medium text-gray-700 mb-1">
                {{ request('search') ? 'Tidak ditemukan' : 'Belum ada data guru mapel' }}
            </h3>
            <p class="text-xs text-gray-500">
                {{ request('search') ? 'Coba dengan kata kunci lain' : 'Anda belum memiliki mata pelajaran yang diajar' }}
            </p>
            @if(request('search'))
            <a href="{{ route('gurumapel.index') }}" class="mt-3 text-xs text-blue-500 hover:text-blue-600">
                <i class="fas fa-times mr-1"></i> Reset pencarian
            </a>
            @endif
        </div>
    </td
</tr>
@endforelse