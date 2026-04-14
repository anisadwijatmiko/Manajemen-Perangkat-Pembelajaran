@forelse($jabatans as $jabatan)
<tr class="data-row hover:bg-gray-50 transition" data-search="{{ strtolower($jabatan->nama_jabatan) }}">
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ ($jabatans->currentPage() - 1) * $jabatans->perPage() + $loop->iteration }}
    </td>
    <td class="px-6 py-4">
        <p class="text-sm font-medium text-gray-900">
            @if(request('search'))
                @php
                    $search = request('search');
                    $nama = $jabatan->nama_jabatan;
                    $highlighted = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $nama);
                @endphp
                {!! $highlighted !!}
            @else
                {{ $jabatan->nama_jabatan }}
            @endif
        </p>
    </td>
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ $jabatan->created_at->format('d/m/Y') }}
    </td>
    <td class="px-6 py-4 text-center">
        <x-table.action-menu
            :editRoute="route('jabatan.edit', $jabatan->jabatanID)"
            :deleteRoute="route('jabatan.destroy', $jabatan->jabatanID)"
            :itemName="$jabatan->nama_jabatan"
            :itemId="$jabatan->jabatanID"
        />
    </td>
</tr>
@empty
<tr>
    <td colspan="4" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <i class="fas fa-briefcase text-4xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-1">
                {{ request('search') ? 'Tidak Ditemukan' : 'Belum Ada Data' }}
            </h3>
            <p class="text-sm text-gray-500">
                {{ request('search') ? 'Tidak ada jabatan dengan kata kunci "' . request('search') . '"' : 'Mulai dengan menambahkan jabatan pertama' }}
            </p>
            @if(request('search'))
                <a href="{{ route('jabatan.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-undo-alt"></i> Reset Filter
                </a>
            @endif
        </div>
    </td>
</tr>
@endforelse