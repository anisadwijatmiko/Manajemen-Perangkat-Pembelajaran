@forelse($guruMapel as $group)
@php 
    $firstItem = $group->first();
    $guru = $firstItem->karyawan;
    $mapelCount = $group->count();
    $mapelNames = '';
    foreach($group as $item) {
        if(isset($item) && $item->mataPelajaran && $item->mataPelajaran->nama_mapel) {
            $mapelNames .= $item->mataPelajaran->nama_mapel . ', ';
        }
    }
    $mapelNames = rtrim($mapelNames, ', ');
@endphp

<tr class="hover:bg-gray-50 transition-all duration-200 cursor-pointer guru-row" 
    data-karyawan-id="{{ $firstItem->karyawanID }}"
    onclick="toggleMapelList(this, '{{ $firstItem->karyawanID }}')">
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
            <span class="text-sm text-gray-700">{{ $mapelNames ?: '-' }}</span>
            @if($mapelCount > 0)
            <span class="text-xs text-gray-400">({{ $mapelCount }} mapel)</span>
            @endif
        </div>
    </td>
</tr>

<tr id="mapel-list-{{ $firstItem->karyawanID }}" class="mapel-row hidden">
    <td colspan="3" class="px-6 py-4 bg-gray-50/50">
        <div class="pl-8 border-l-2 border-blue-200 ml-6">
            <div id="loading-mapel-{{ $firstItem->karyawanID }}" class="text-center py-4 hidden">
                <i class="fas fa-spinner fa-spin mr-2 text-blue-500 loading-spinner"></i>
                <span class="text-sm text-gray-500">Memuat daftar mapel...</span>
            </div>
            <div id="mapel-container-{{ $firstItem->karyawanID }}" class="space-y-2"></div>
        </div>
    </td
</tr>

@empty
<tr>
    <td colspan="3" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <i class="fas fa-chalkboard-teacher text-4xl text-gray-300 mb-3"></i>
            <h3 class="text-sm font-medium text-gray-700 mb-1">
                {{ request('search') ? 'Tidak Ditemukan' : 'Belum ada data guru mapel' }}
            </h3>
            <p class="text-xs text-gray-500">
                {{ request('search') ? 'Tidak ada guru/mapel dengan kata kunci "' . request('search') . '"' : 'Tambahkan data guru mapel untuk memulai' }}
            </p>
            @if(request('search'))
                <a href="{{ route('gurumapel.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-undo-alt"></i> Reset Filter
                </a>
            @endif
        </div>
    </td>
</tr>
@endforelse