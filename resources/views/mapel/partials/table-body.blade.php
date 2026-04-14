@forelse($mapels as $mapel)
<tr class="data-row hover:bg-gray-50 transition" data-search="{{ strtolower($mapel->nama_mapel) }}">
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ ($mapels->currentPage() - 1) * $mapels->perPage() + $loop->iteration }}
    </td>
    
    <td class="px-6 py-4">
        <p class="text-sm font-medium text-gray-900">
            @if(request('search'))
                @php
                    $search = request('search');
                    $nama = $mapel->nama_mapel;
                    $highlighted = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $nama);
                @endphp
                {!! $highlighted !!}
            @else
                {{ $mapel->nama_mapel }}
            @endif
        </p>
    </td>
    
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ $mapel->created_at ? $mapel->created_at->format('d/m/Y') : '-' }}
    </td>
    
    <td class="px-6 py-4 text-center">
        <x-table.action-menu
            :editRoute="route('mapel.edit', $mapel->mapelID)"
            :deleteRoute="route('mapel.destroy', $mapel->mapelID)"
            :itemName="$mapel->nama_mapel"
            :itemId="$mapel->mapelID"
        />
    </td>
</tr>
@empty
<tr>
    <td colspan="4" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <i class="fas fa-book text-4xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-1">
                {{ request('search') ? 'Tidak Ditemukan' : 'Belum Ada Data' }}
            </h3>
            <p class="text-sm text-gray-500">
                {{ request('search') ? 'Tidak ada mata pelajaran dengan kata kunci "' . request('search') . '"' : 'Mulai dengan menambahkan mata pelajaran pertama' }}
            </p>
            @if(request('search'))
                <a href="{{ route('mapel.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-undo-alt"></i> Reset Filter
                </a>
            @endif
        </div>
    </td>
</tr>
@endforelse