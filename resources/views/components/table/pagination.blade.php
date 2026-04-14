@props([
    'paginator',
    'searchQuery' => null,
    'showInfo' => true,
    'compact' => false,
])

@if($paginator->hasPages() || $paginator->count() > 0)
<div {{ $attributes->merge(['class' => 'px-6 py-3 border-t border-gray-200 bg-gray-50']) }}>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        
        {{-- Info Total --}}
        @if($showInfo)
        <div class="text-sm text-gray-600">
            @if($searchQuery)
                <span class="font-medium">{{ $paginator->total() }}</span> hasil ditemukan
            @else
                <span class="font-medium">{{ $paginator->total() }}</span> total data
            @endif
            
            @if(!$compact && $paginator->count() > 0)
                <span class="text-gray-400 mx-1">•</span>
                <span class="text-gray-600">
                    {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }}
                </span>
            @endif
        </div>
        @endif
        
        {{-- Tombol Pagination --}}
        @if($paginator->hasPages())
        <div class="flex items-center space-x-1">
            {{-- Previous --}}
            @if($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center w-8 h-8 text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                    <i class="fas fa-chevron-left text-xs"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() . ($searchQuery ? '&search=' . $searchQuery : '') }}" 
                   class="inline-flex items-center justify-center w-8 h-8 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
            @endif
            
            {{-- Nomor Halaman (max 5) --}}
            @php
                $currentPage = $paginator->currentPage();
                $lastPage = $paginator->lastPage();
                
                if ($lastPage <= 5) {
                    $start = 1;
                    $end = $lastPage;
                } else {
                    if ($currentPage <= 3) {
                        $start = 1;
                        $end = 5;
                    } elseif ($currentPage >= $lastPage - 2) {
                        $start = $lastPage - 4;
                        $end = $lastPage;
                    } else {
                        $start = $currentPage - 2;
                        $end = $currentPage + 2;
                    }
                }
            @endphp
            
            @if($start > 1)
                <span class="text-gray-400 px-1">...</span>
            @endif
            
            @for($i = $start; $i <= $end; $i++)
                @if($i == $currentPage)
                    <span class="inline-flex items-center justify-center w-8 h-8 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-md">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $paginator->url($i) . ($searchQuery ? '&search=' . $searchQuery : '') }}" 
                       class="inline-flex items-center justify-center w-8 h-8 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        {{ $i }}
                    </a>
                @endif
            @endfor
            
            @if($end < $lastPage)
                <span class="text-gray-400 px-1">...</span>
            @endif
            
            {{-- Next --}}
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() . ($searchQuery ? '&search=' . $searchQuery : '') }}" 
                   class="inline-flex items-center justify-center w-8 h-8 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    <i class="fas fa-chevron-right text-xs"></i>
                </a>
            @else
                <span class="inline-flex items-center justify-center w-8 h-8 text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                    <i class="fas fa-chevron-right text-xs"></i>
                </span>
            @endif
        </div>
        @endif
    </div>
</div>
@endif