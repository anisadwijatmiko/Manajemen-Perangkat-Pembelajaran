@props([
    'size' => 'md',
    'text' => 'Memuat data...',
    'type' => 'default', // default, table, fullscreen
    'colspan' => null
])

@php
    $sizes = [
        'sm' => 'h-6 w-6 border-2',
        'md' => 'h-10 w-10 border-3',
        'lg' => 'h-16 w-16 border-4',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

@if($type === 'table')
{{-- Mode tabel --}}
<tr>
    <td colspan="{{ $colspan ?? 10 }}" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center justify-center">
            <div class="animate-spin rounded-full {{ $sizeClass }} border-t-transparent border-blue-600 mb-3"></div>
            <p class="text-sm text-gray-500">{{ $text }}</p>
        </div>
    </td>
</tr>
@elseif($type === 'fullscreen')
{{-- Mode fullscreen --}}
<div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl p-8 flex flex-col items-center shadow-xl">
        <div class="animate-spin rounded-full {{ $sizeClass }} border-t-transparent border-blue-600 mb-4"></div>
        <p class="text-sm text-gray-600">{{ $text }}</p>
    </div>
</div>
@else
{{-- Mode default --}}
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center py-8']) }}>
    <div class="animate-spin rounded-full {{ $sizeClass }} border-t-transparent border-blue-600 mb-3"></div>
    @if($text)
        <p class="text-sm text-gray-500">{{ $text }}</p>
    @endif
</div>
@endif