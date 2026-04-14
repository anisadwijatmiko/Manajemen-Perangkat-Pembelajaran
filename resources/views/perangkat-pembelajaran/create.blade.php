<x-app-layout>
    <x-slot name="title">Tambah Perangkat Pembelajaran Baru</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Tambah Perangkat Pembelajaran Baru</h2>
                <p class="text-sm text-gray-600 mt-1">Data Perangkat Pembelajaran</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span>Ada kesalahan dalam pengisian form. Silakan periksa kembali.</span>
                    </div>
                </div>
            @endif

            <form action="{{ route('perangkat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Guru & Mata Pelajaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Guru & Mata Pelajaran <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-chalkboard-teacher text-gray-400"></i>
                            </div>
                            <select name="guru_mapelID" id="guru_mapelID"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition appearance-none bg-white @error('guru_mapelID') border-red-500 @enderror"
                                    required>
                                <option value="" disabled {{ old('guru_mapelID') ? '' : 'selected' }}>Pilih Guru & Mapel</option>
                                @foreach($guruMapelList as $gm)
                                    <option value="{{ $gm->guru_mapelID }}" 
                                        data-tahun="{{ $gm->tahun_ajaran }}"
                                        {{ old('guru_mapelID', $selectedGuruMapelID ?? '') == $gm->guru_mapelID ? 'selected' : '' }}>
                                        @if(Auth::user()->role == 'karyawan')
                                            {{ $gm->mataPelajaran->nama_mapel ?? 'Mapel' }} - Kelas {{ $gm->kelas ?? '-' }}
                                        @else
                                            {{ $gm->karyawan->nama_karyawan ?? 'Guru' }} - {{ $gm->mataPelajaran->nama_mapel ?? 'Mapel' }} (Kelas {{ $gm->kelas ?? '-' }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div>
                        @error('guru_mapelID')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis Perangkat -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Perangkat <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-tags text-gray-400"></i>
                            </div>
                            <select name="jenisID" id="jenisID"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition appearance-none bg-white @error('jenisID') border-red-500 @enderror"
                                    required>
                                <option value="" disabled {{ old('jenisID') ? '' : 'selected' }}>Pilih Jenis Perangkat</option>
                                @foreach($jenisPerangkat as $jenis)
                                    <option value="{{ $jenis->jenisID }}" 
                                        {{ old('jenisID', $selectedJenisID ?? '') == $jenis->jenisID ? 'selected' : '' }}>
                                        {{ $jenis->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div>
                        @error('jenisID')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Ajaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tahun Ajaran <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            @if(isset($selectedGuruMapel) && $selectedGuruMapel)
                                <input type="text" 
                                       value="{{ $selectedGuruMapel->tahun_ajaran }}" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 bg-gray-100 cursor-not-allowed"
                                       readonly disabled>
                                <input type="hidden" name="tahun_ajaran" value="{{ $selectedGuruMapel->tahun_ajaran }}">
                            @else
                                <select name="tahun_ajaran" id="tahun_ajaran_select"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition appearance-none bg-white @error('tahun_ajaran') border-red-500 @enderror"
                                        required>
                                    <option value="" disabled {{ old('tahun_ajaran') ? '' : 'selected' }}>Pilih Tahun Ajaran</option>
                                    @php
                                        $tahunSekarang = date('Y');
                                        for ($i = -2; $i <= 3; $i++) {
                                            $tahunMulai = $tahunSekarang + $i;
                                            $tahun = $tahunMulai . '/' . ($tahunMulai + 1);
                                            $selected = (old('tahun_ajaran') == $tahun) ? 'selected' : '';
                                            echo "<option value='{$tahun}' {$selected}>{$tahun}</option>";
                                        }
                                    @endphp
                                </select>
                            @endif
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div>
                        @error('tahun_ajaran')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Semester -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Semester <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-check text-gray-400"></i>
                            </div>
                            <select name="semester" id="semester"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition appearance-none bg-white @error('semester') border-red-500 @enderror"
                                    required>
                                <option value="" disabled {{ old('semester') ? '' : 'selected' }}>Pilih Semester</option>
                                <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                                <option value="Tahunan" {{ old('semester') == 'Tahunan' ? 'selected' : '' }}>Tahunan</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div>
                        @error('semester')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Nama Dokumen -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Dokumen <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-file-alt text-gray-400"></i>
                        </div>
                        <input type="text" name="nama_dokumen" value="{{ old('nama_dokumen') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition @error('nama_dokumen') border-red-500 @enderror"
                            placeholder="Contoh: RPP Matematika Kelas X Semester 1"
                            required>
                    </div>
                    @error('nama_dokumen')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Upload File -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        File Dokumen (PDF) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-file-pdf text-gray-400"></i>
                        </div>
                        <input type="file" name="file" id="file" accept=".pdf"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-red-50 file:text-red-700 hover:file:bg-red-100 @error('file') border-red-500 @enderror"
                            required>
                    </div>
                    <div class="mt-2 flex items-center text-xs text-gray-500">
                        <i class="fas fa-check-circle text-green-500 mr-1"></i>
                        <span>Format: <strong>PDF</strong> (Maks. 2MB)</span>
                    </div>
                    @error('file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Keterangan -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Keterangan <span class="text-gray-400 text-xs">(opsional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-start pt-3 pointer-events-none">
                            <i class="fas fa-align-left text-gray-400"></i>
                        </div>
                        <textarea name="keterangan" rows="3"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition resize-none @error('keterangan') border-red-500 @enderror"
                            placeholder="Masukkan keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>
                    @error('keterangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-xs text-gray-400">
                            <i class="fas fa-asterisk text-red-500 mr-1 text-[8px]"></i> Wajib diisi
                        </div>
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('perangkat.index') }}" 
                               class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium text-sm flex items-center">
                                <i class="fas fa-times mr-2"></i> Batal
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm flex items-center">
                                <i class="fas fa-save mr-2"></i> Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const guruMapelSelect = document.getElementById('guru_mapelID');
        const tahunSelect = document.getElementById('tahun_ajaran_select');
        
        if (guruMapelSelect && tahunSelect) {
            guruMapelSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const tahunAjaran = selectedOption.getAttribute('data-tahun');
                
                if (tahunAjaran) {
                    for(let i = 0; i < tahunSelect.options.length; i++) {
                        if(tahunSelect.options[i].value === tahunAjaran) {
                            tahunSelect.selectedIndex = i;
                            break;
                        }
                    }
                }
            });
        }
    </script>
    @endpush
</x-app-layout>