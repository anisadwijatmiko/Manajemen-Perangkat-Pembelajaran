{{-- resources/views/guru-mapel/perangkat.blade.php --}}
<x-app-layout>
    <x-slot name="title">Perangkat Pembelajaran - {{ $guruMapel->karyawan->nama_karyawan }}</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $guruMapel->karyawan->nama_karyawan }}</h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $guruMapel->mataPelajaran->nama_mapel }} • Kelas {{ $guruMapel->kelas }} • {{ $guruMapel->tahun_ajaran }}
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                        <i class="fas fa-book mr-1 text-xs"></i> {{ $guruMapel->mataPelajaran->nama_mapel }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                        <i class="fas fa-users mr-1 text-xs"></i> Kelas {{ $guruMapel->kelas }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                        <i class="fas fa-calendar mr-1 text-xs"></i> {{ $guruMapel->tahun_ajaran }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $guruMapel->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        <i class="fas {{ $guruMapel->status == 'aktif' ? 'fa-check-circle' : 'fa-times-circle' }} mr-1 text-xs"></i>
                        {{ ucfirst($guruMapel->status) }}
                    </span>
                </div>
            </div>
            <div>
                <a href="{{ route('perangkat.create', ['guru_mapelID' => $guruMapel->guru_mapelID]) }}" 
                   class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200">
                    <i class="fas fa-upload mr-2.5"></i> 
                    <span>Upload Perangkat</span>
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Main Card --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        
        @if(empty($jenisList))
            {{-- Empty State --}}
            <div class="px-6 py-12 text-center">
                <div class="flex flex-col items-center">
                    <div class="h-20 w-20 rounded-full bg-gray-100 flex items-center justify-center mb-5">
                        <i class="fas fa-folder-open text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Perangkat</h3>
                    <p class="text-sm text-gray-500 mb-6 max-w-sm">
                        Guru ini belum mengupload perangkat pembelajaran untuk mata pelajaran {{ $guruMapel->mataPelajaran->nama_mapel }}.
                    </p>
                    <a href="{{ route('perangkat.create', ['guru_mapelID' => $guruMapel->guru_mapelID]) }}" 
                       class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200">
                        <i class="fas fa-upload mr-2.5"></i> 
                        <span>Upload Perangkat</span>
                    </a>
                </div>
            </div>
        @else
            {{-- Grid Jenis Perangkat --}}
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($jenisList as $jenis)
                        @php
                            $icons = [
                                'RPP' => 'fa-file-alt',
                                'Modul Ajar' => 'fa-book-open',
                                'Bahan Ajar' => 'fa-copy',
                                'Prota' => 'fa-calendar-alt',
                                'Promes' => 'fa-calendar-week',
                                'ATP' => 'fa-road',
                                'CP' => 'fa-bullseye',
                                'Silabus' => 'fa-list',
                            ];
                            $icon = $icons[$jenis['nama_jenis']] ?? 'fa-folder';
                            
                            $colors = [
                                'bg-amber-50 text-amber-600 border-amber-100',
                                'bg-blue-50 text-blue-600 border-blue-100', 
                                'bg-green-50 text-green-600 border-green-100',
                                'bg-purple-50 text-purple-600 border-purple-100',
                                'bg-pink-50 text-pink-600 border-pink-100',
                                'bg-indigo-50 text-indigo-600 border-indigo-100'
                            ];
                            $color = $colors[$loop->index % count($colors)];
                        @endphp
                        
                        <a href="{{ route('gurumapel.perangkat.jenis', [$guruMapel->guru_mapelID, $jenis['jenisID']]) }}" 
                           class="block bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-blue-300 transition-all duration-200 group">
                            <div class="flex items-center gap-4">
                                <div class="{{ $color }} p-3 rounded-lg group-hover:scale-110 transition-transform duration-200">
                                    <i class="fas {{ $icon }} text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">
                                        {{ $jenis['nama_jenis'] }}
                                    </h3>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">
                                            <i class="fas fa-file mr-1 text-xs"></i> {{ $jenis['total_file'] }} file
                                        </span>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300 group-hover:text-blue-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            </div>
                        </a>
                    @endforeach
                </div>
                
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <i class="fas fa-info-circle"></i>
                        <span>Klik folder untuk melihat daftar file</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>