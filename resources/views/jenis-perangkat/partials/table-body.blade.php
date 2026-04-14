@forelse($jenisPerangkat as $item)
<tr class="data-row hover:bg-gray-50 transition-colors duration-200">
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ ($jenisPerangkat->currentPage() - 1) * $jenisPerangkat->perPage() + $loop->iteration }}
    </td>
    
    <td class="px-6 py-4">
        <p class="text-sm font-medium text-gray-900">
            @if(request('search'))
                @php
                    $search = request('search');
                    $nama = $item->nama_jenis;
                    $highlighted = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $nama);
                @endphp
                {!! $highlighted !!}
            @else
                {{ $item->nama_jenis }}
            @endif
        </p>
    </td>
    
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
    </td>
    
    <td class="px-6 py-4 text-center">
        <x-table.action-menu
            :editRoute="route('jenisperangkat.edit', $item->jenisID)"
            :deleteRoute="route('jenisperangkat.destroy', $item->jenisID)"
            :itemName="$item->nama_jenis"
            :itemId="$item->jenisID"
        />
    </td>
</tr>

@empty
<tr>
    <td colspan="4" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <i class="fas fa-tools text-4xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-1">
                {{ request('search') ? 'Tidak Ditemukan' : 'Belum Ada Data' }}
            </h3>
            <p class="text-sm text-gray-500">
                {{ request('search') ? 'Tidak ada jenis perangkat dengan kata kunci "' . request('search') . '"' : 'Mulai dengan menambahkan jenis perangkat pertama' }}
            </p>
            @if(request('search'))
                <a href="{{ route('jenisperangkat.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-undo-alt"></i> Reset Filter
                </a>
            @endif
        </div>
    </td
</tr>
@endforelse