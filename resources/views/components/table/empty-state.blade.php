{{-- resources/views/components/table/empty-state.blade.php --}}
@props([
    'icon' => 'fa-folder-open',
    'title' => 'Belum Ada Data',
    'message' => 'Belum ada data yang tersedia.',
    'searchTerm' => null,
    'resetUrl' => null,
    'colspan' => 4
])

<tr>
    <td colspan="{{ $colspan }}" class="px-6 py-16 text-center">
        <div class="flex flex-col items-center justify-center">
            {{-- Icon --}}
            <div class="h-20 w-20 rounded-full bg-gray-100 flex items-center justify-center mb-5">
                <i class="fas {{ $icon }} text-3xl text-gray-400"></i>
            </div>
            
            {{-- Title --}}
            <h3 class="text-lg font-semibold text-gray-700 mb-2">
                {{ $title }}
            </h3>
            
            {{-- Message --}}
            <p class="text-sm text-gray-500 mb-6 max-w-sm">
                {{ $message }}
                @if($searchTerm)
                    "<span class="font-medium">{{ $searchTerm }}</span>"
                @endif
            </p>
            
            {{-- Reset button jika ada pencarian --}}
            @if($resetUrl)
                <a href="{{ $resetUrl }}" 
                   data-reset-search
                   class="inline-flex items-center justify-center px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
                    <i class="fas fa-times mr-2.5"></i> Reset Pencarian
                </a>
            @endif
        </div>
    </td>
</tr>