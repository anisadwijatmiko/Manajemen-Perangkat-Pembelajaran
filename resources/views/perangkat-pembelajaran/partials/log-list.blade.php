@forelse($logs as $log)
<tr class="log-row hover:bg-blue-50/30 transition-all duration-200" data-search="{{ strtolower($log->user_nama . ' ' . ($log->target_nama ?? '')) }}">
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center gap-2">
            <i class="fas fa-clock text-gray-400 text-xs"></i>
            <span class="text-sm text-gray-600">{{ $log->created_at->format('d/m/Y H:i:s') }}</span>
        </div>
    </td>
    
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center flex-shrink-0">
                <span class="text-blue-700 font-semibold text-xs">
                    {{ strtoupper(substr($log->user_nama, 0, 1)) }}
                </span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-900">
                    @if(request('search'))
                        @php
                            $search = request('search');
                            $nama = $log->user_nama;
                            $highlighted = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $nama);
                        @endphp
                        {!! $highlighted !!}
                    @else
                        {{ $log->user_nama }}
                    @endif
                </p>
                <p class="text-xs text-gray-400 mt-0.5">
                    <i class="fas fa-tag mr-1 text-gray-400"></i>
                    {{ $log->user_role }}
                </p>
            </div>
        </div>
    </td>
    
    <td class="px-6 py-4">
        @php
            $aksiIndonesia = match($log->aksi) {
                'UPLOAD' => 'Unggah',
                'DOWNLOAD' => 'Unduh',
                'PREVIEW' => 'Pratinjau',
                'EDIT' => 'Ubah',
                'HAPUS' => 'Hapus',
                'EXPORT' => 'Export',
                default => $log->aksi
            };
            $warna = match($log->aksi) {
                'UPLOAD' => 'bg-green-100 text-green-700',
                'DOWNLOAD' => 'bg-blue-100 text-blue-700',
                'PREVIEW' => 'bg-purple-100 text-purple-700',
                'EDIT' => 'bg-yellow-100 text-yellow-700',
                'HAPUS' => 'bg-red-100 text-red-700',
                'EXPORT' => 'bg-indigo-100 text-indigo-700',
                default => 'bg-gray-100 text-gray-700'
            };
            $icon = match($log->aksi) {
                'UPLOAD' => 'fa-upload',
                'DOWNLOAD' => 'fa-download',
                'PREVIEW' => 'fa-eye',
                'EDIT' => 'fa-edit',
                'HAPUS' => 'fa-trash-alt',
                'EXPORT' => 'fa-file-export',
                default => 'fa-info'
            };
        @endphp
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $warna }}">
            <i class="fas {{ $icon }} text-xs"></i>
            {{ $aksiIndonesia }}
        </span>
    </td>
    
    <td class="px-6 py-4">
        <div class="flex items-center gap-2">
            <i class="fas fa-file-alt text-gray-400 text-sm"></i>
            <span class="text-sm text-gray-700">
                @if(request('search'))
                    @php
                        $search = request('search');
                        $target = $log->target_nama ?? '-';
                        $highlightedTarget = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $target);
                    @endphp
                    {!! $highlightedTarget !!}
                @else
                    {{ $log->target_nama ?? '-' }}
                @endif
            </span>
        </div>
        @if($log->keterangan)
        <p class="text-xs text-gray-400 mt-1">{{ $log->keterangan }}</p>
        @endif
    </td>
</tr>

@empty
<tr>
    <td colspan="4" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <i class="fas fa-history text-4xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-1">
                {{ request('search') || request('aksi') ? 'Tidak Ditemukan' : 'Belum Ada Aktivitas' }}
            </h3>
            <p class="text-sm text-gray-500">
                {{ request('search') || request('aksi') ? 'Tidak ada aktivitas dengan filter yang dipilih' : 'Lakukan unggah atau unduh file untuk melihat log' }}
            </p>
            @if(request('search') || request('aksi'))
                <a href="{{ route('perangkat.log.aktivitas') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-undo-alt"></i> Reset Filter
                </a>
            @endif
        </div>
    </td>
</tr>
@endforelse