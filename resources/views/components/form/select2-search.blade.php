{{-- resources/views/components/select2-search.blade.php --}}
@props([
    'name' => '',
    'id' => '',
    'label' => '',
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih...',
    'required' => false,
    'icon' => 'fa-user',
    'disabled' => false,
    'searchable' => true
])

<div class="mb-6">
    @if($label)
        <label class="block text-sm font-medium text-gray-700 mb-2">
            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif
    
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-20">
            <i class="fas {{ $icon }} text-gray-400"></i>
        </div>
        <select name="{{ $name }}" 
            id="{{ $id }}"
            data-searchable="{{ $searchable }}"
            class="w-full border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white select2-custom" 
            style="height: 48px;"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}>
            <option value="">{{ $placeholder }}</option>
            @foreach($options as $value => $text)
                <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>
                    {{ $text }}
                </option>
            @endforeach
        </select>
    </div>
</div>