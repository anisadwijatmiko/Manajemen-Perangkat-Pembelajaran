{{-- resources/views/components/table/action-menu.blade.php --}}
@props([
    'editRoute',
    'deleteRoute',
    'itemName',
    'itemId',
    'editLabel' => 'Perbarui',
    'deleteLabel' => 'Hapus'
])

<div class="relative" x-data="{ open: false }" data-dropdown>
    {{-- Tombol titik tiga --}}
    <button @click="open = !open" 
            class="inline-flex items-center justify-center w-9 h-9 bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-700 transition-all duration-200 border border-gray-200 hover:border-gray-300">
        <i class="fas fa-ellipsis-v text-sm"></i>
    </button>
    
    {{-- Dropdown menu --}}
    <div x-show="open" 
         @click.away="open = false"
         x-transition:enter="dropdown-transition-enter"
         x-transition:enter-start="dropdown-transition-enter-from"
         x-transition:enter-end="dropdown-transition-enter-to"
         x-transition:leave="dropdown-transition-leave"
         x-transition:leave-start="dropdown-transition-leave-from"
         x-transition:leave-end="dropdown-transition-leave-to"
         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
        
        {{-- Edit --}}
        <a href="{{ $editRoute }}" 
           class="dropdown-item flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-150">
            <i class="fas fa-edit w-5 text-blue-500"></i>
            <span class="ml-2">{{ $editLabel }}</span>
        </a>
        
        {{-- Hapus --}}
        <form action="{{ $deleteRoute }}" 
              method="POST" 
              class="block" 
              data-delete-item 
              data-item-name="{{ $itemName }}">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="w-full dropdown-item flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-700 transition-colors duration-150">
                <i class="fas fa-trash w-5 text-red-500"></i>
                <span class="ml-2">{{ $deleteLabel }}</span>
            </button>
        </form>
    </div>
</div>