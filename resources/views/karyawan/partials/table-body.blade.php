@forelse($karyawans as $karyawan)
<tr class="data-row hover:bg-gray-50 transition-colors duration-200">
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ ($karyawans->currentPage() - 1) * $karyawans->perPage() + $loop->iteration }}
    </td>
    
    <td class="px-6 py-4">
        <div class="flex items-center">
            <div class="h-9 w-9 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                <span class="text-blue-700 font-semibold text-sm">
                    {{ strtoupper(substr($karyawan->nama_karyawan, 0, 1)) }}
                </span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-900">
                    @if(request('search'))
                        @php
                            $search = request('search');
                            $nama = $karyawan->nama_karyawan;
                            $highlighted = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $nama);
                        @endphp
                        {!! $highlighted !!}
                    @else
                        {{ $karyawan->nama_karyawan }}
                    @endif
                </p>
                <p class="text-xs text-gray-500">
                    {{ $karyawan->user->email ?? '-' }}
                </p>
            </div>
        </div>
    </td>
    
    <td class="px-6 py-4 text-sm font-mono text-gray-900">
        @if(request('search'))
            @php
                $search = request('search');
                $nip = $karyawan->nip ?? '-';
                $highlightedNip = preg_replace("/($search)/i", '<span class="highlight-match">$1</span>', $nip);
            @endphp
            {!! $highlightedNip !!}
        @else
            {{ $karyawan->nip ?? '-' }}
        @endif
    </td>
    
    <td class="px-6 py-4">
        <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
            {{ $karyawan->jabatan->nama_jabatan ?? '-' }}
        </span>
    </td>
    
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ $karyawan->created_at->format('d/m/Y') }}
    </td>
    
    <td class="px-6 py-4 text-center">
        <x-table.action-karyawan :karyawan="$karyawan" />
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-1">
                {{ request('search') ? 'Tidak Ditemukan' : 'Belum Ada Data' }}
            </h3>
            <p class="text-sm text-gray-500">
                {{ request('search') ? 'Tidak ada karyawan dengan kata kunci "' . request('search') . '"' : 'Mulai dengan menambahkan karyawan pertama' }}
            </p>
            @if(request('search'))
                <a href="{{ route('karyawan.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-undo-alt"></i> Reset Filter
                </a>
            @endif
        </div>
    </td>
</tr>
@endforelse