@forelse($perangkat as $item)
@php
    $extension = pathinfo($item->file_path, PATHINFO_EXTENSION);
    $fileIcon = match(strtolower($extension)) {
        'pdf' => 'fa-file-pdf text-red-500',
        'doc', 'docx' => 'fa-file-word text-blue-500',
        'xls', 'xlsx' => 'fa-file-excel text-green-500',
        default => 'fa-file-alt text-gray-500'
    };
    $isAdmin = in_array(Auth::user()->role, ['super_admin', 'admin']);
    $isKaryawan = Auth::user()->role === 'karyawan';
    $canEditItem = $isAdmin || ($isKaryawan && $item->guruMapel->karyawanID == Auth::user()->karyawan->karyawanID);    
    $statusColor = match($item->status) {
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'perbaikan' => 'bg-orange-100 text-orange-800',
        'disetujui' => 'bg-green-100 text-green-800',
        default => 'bg-gray-100 text-gray-800'
    };
    $statusText = match($item->status) {
        'menunggu' => 'Menunggu',
        'perbaikan' => 'Perbaikan',
        'disetujui' => 'Disetujui',
        default => '-'
    };
@endphp
<tr class="hover:bg-gray-50 transition-colors duration-200">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                <i class="fas {{ $fileIcon }}"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-900">{{ $item->nama_dokumen }}</p>
                <p class="text-xs text-gray-400">📄 {{ $item->kode_arsip ?? 'Belum ada kode' }}</p>
                @if($item->keterangan)
                <p class="text-xs text-gray-400">{{ $item->keterangan }}</p>
                @endif
                @if($item->catatan_revisi && $item->status == 'perbaikan')
                <p class="text-xs text-red-500 mt-1">
                    <i class="fas fa-comment-dots mr-1"></i> Catatan: {{ $item->catatan_revisi }}
                </p>
                @endif
            </div>
        </div>
    </td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tahun_ajaran }}</td>
    <td class="px-6 py-4">
        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $item->semester == 'Ganjil' ? 'bg-yellow-100 text-yellow-700' : ($item->semester == 'Genap' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600') }}">
            {{ $item->semester }}
        </span>
    </td>
    <td class="px-6 py-4">
        <div class="flex items-center gap-2">
            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColor }}">{{ $statusText }}</span>
            @if($item->status == 'perbaikan')
            <span class="text-xs text-red-500 animate-pulse">●</span>
            @endif
        </div>
    </td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->created_at->format('d/m/Y') }}</td>
    <td class="px-6 py-4 text-center">
        <div class="relative inline-block">
            <button onclick="bukaDropdown({{ $item->perangkatID }})" class="p-1 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <div id="dropdown-{{ $item->perangkatID }}" class="hidden absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-20">
                <a href="{{ route('perangkat.download', $item->perangkatID) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-download w-4 text-blue-500"></i>
                    <span>Unduh</span>
                </a>
                @if(strtolower($extension) == 'pdf')
                <a href="{{ route('perangkat.preview', $item->perangkatID) }}" target="_blank" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-eye w-4 text-purple-500"></i>
                    <span>Lihat</span>
                </a>
                @endif
                @if($canEditItem)
                <a href="{{ route('perangkat.edit', $item->perangkatID) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-edit w-4 text-yellow-500"></i>
                    <span>Perbarui</span>
                </a>
                <form action="{{ route('perangkat.destroy', $item->perangkatID) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus {{ $item->nama_dokumen }}?')" class="flex items-center gap-2 px-3 py-2 text-sm text-red-600 hover:bg-red-50 w-full text-left">
                        <i class="fas fa-trash w-4"></i>
                        <span>Hapus</span>
                    </button>
                </form>
                @endif
                @if($isAdmin)
                <button onclick="openReviewModal({{ $item->perangkatID }}, '{{ $item->status }}', '{{ addslashes($item->catatan_revisi) }}')" class="flex items-center gap-2 px-3 py-2 text-sm text-purple-600 hover:bg-purple-50 w-full text-left">
                    <i class="fas fa-comment w-4"></i>
                    <span>Ulasan</span>
                </button>
                @endif

                <!-- Tombol Favorit -->
<form action="{{ route('favorit.toggle', $item->perangkatID) }}" method="POST" class="w-full">
    @csrf
    <button type="submit" class="flex items-center gap-2 px-3 py-2 text-sm text-yellow-600 hover:bg-yellow-50 w-full text-left">
        @php
            $isFavorit = \App\Models\Favorit::where('userID', Auth::id())
                            ->where('perangkatID', $item->perangkatID)
                            ->exists();
        @endphp
        <span class="text-base">{{ $isFavorit ? '☆' : '⭐' }}</span>
        <span>{{ $isFavorit ? 'Unfavorit' : 'Favorit' }}</span>
    </button>
</form>
            </div>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <i class="fas fa-file-alt text-4xl text-gray-300 mb-3"></i>
            <p class="text-sm text-gray-500">Tidak ada file</p>
        </div>
    </td>
</tr>
@endforelse