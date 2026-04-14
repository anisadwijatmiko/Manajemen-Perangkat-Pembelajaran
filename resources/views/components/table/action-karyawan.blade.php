{{-- resources/views/components/table/action-karyawan.blade.php --}}
@props(['karyawan'])

<div class="relative inline-block">
    <details class="group">
        <summary class="inline-flex items-center justify-center w-8 h-8 bg-gray-50 text-gray-500 rounded-lg hover:bg-gray-100 hover:text-gray-700 transition-all duration-200 cursor-pointer list-none">
            <i class="fas fa-ellipsis-v text-sm"></i>
        </summary>
        <div class="absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
            <a href="{{ route('karyawan.show', $karyawan->karyawanID) }}" 
               class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                <i class="fas fa-eye w-4 text-blue-500"></i>
                <span class="ml-2">Detail</span>
            </a>
            
            <a href="{{ route('karyawan.edit', $karyawan->karyawanID) }}" 
               class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 border-t border-gray-100">
                <i class="fas fa-edit w-4 text-yellow-500"></i>
                <span class="ml-2">Perbarui</span>
            </a>
            
            @if($karyawan->user && $karyawan->user->email)
                <form action="{{ route('karyawan.kirim-ulang-kredensial', $karyawan->karyawanID) }}" method="POST" class="border-t border-gray-100">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 text-left"
                            onclick="return confirm('Kirim login ke {{ $karyawan->user->email }}?')">
                        <i class="fas fa-paper-plane w-4 text-green-500"></i>
                        <span class="ml-2">Kirim Login</span>
                    </button>
                </form>
            @endif
            
            <form action="{{ route('karyawan.destroy', $karyawan->karyawanID) }}" method="POST" class="border-t border-gray-100">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full flex items-center px-3 py-2 text-sm text-red-600 hover:bg-red-50 text-left"
                        onclick="return confirm('Hapus {{ $karyawan->nama_karyawan }}?')">
                    <i class="fas fa-trash w-4 text-red-500"></i>
                    <span class="ml-2">Hapus</span>
                </button>
            </form>
        </div>
    </details>
</div>

<style>
    details summary::-webkit-details-marker {
        display: none;
    }
    details[open] summary {
        background-color: #f3f4f6;
    }
</style>