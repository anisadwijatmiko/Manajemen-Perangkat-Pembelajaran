@forelse($mapels as $index => $mapel)
<tr class="hover:bg-gray-50 transition-colors duration-200 cursor-pointer group"
    onclick="window.location.href='{{ route('perangkat.by.mapel', [$jenis->jenisID, $mapel->guru_mapelID]) }}'">
    <td class="px-6 py-4 text-sm text-gray-900">
        {{ ($mapels->currentPage() - 1) * $mapels->perPage() + $loop->iteration }}
    </td>
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition">
                <i class="fas fa-book text-blue-600 text-sm"></i>
            </div>
            <span class="text-sm font-medium text-gray-900">{{ $mapel->mataPelajaran->nama_mapel }}</span>
        </div>
    </td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ $mapel->karyawan->nama_karyawan ?? '-' }}<\/td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ $mapel->kelas ?? '-' }}<\/td>
    <td class="px-6 py-4 text-center">
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ ($mapel->perangkat_count ?? 0) > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
            {{ $mapel->perangkat_count ?? 0 }} file
        </span>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center">
            <div class="h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                <i class="fas fa-folder-open text-2xl text-gray-400"></i>
            </div>
            <h3 class="text-sm font-medium text-gray-700 mb-1">
                {{ request()->anyFilled(['search', 'status', 'guru_id', 'semester', 'tahun_ajaran', 'kelas']) ? 'Tidak ditemukan' : 'Belum ada data' }}
            </h3>
            <p class="text-xs text-gray-500">
                {{ request()->anyFilled(['search', 'status', 'guru_id', 'semester', 'tahun_ajaran', 'kelas']) ? 'Coba dengan filter yang berbeda' : 'Belum ada mata pelajaran yang terdaftar' }}
            </p>
        </div>
    </td>
</tr>
@endforelse