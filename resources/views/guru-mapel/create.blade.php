{{-- resources/views/guru-mapel/create.blade.php --}}
<x-app-layout>
    <x-slot name="title">Tambah Guru Mapel Baru</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Tambah Guru Mapel</h2>
                <p class="text-sm text-gray-600 mt-1">
                    @php
                        $userRole = Auth::user()->role;
                    @endphp
                    
                    @if($userRole == 'karyawan')
                        Data guru mapel
                    @else
                        Isi form berikut untuk menambahkan data guru mapel baru
                    @endif
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            
            <div class="p-6">
                {{-- Error Message --}}
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-600 mt-0.5 mr-2"></i>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-red-800 mb-2">
                                    Gagal menyimpan data. Ada {{ $errors->count() }} kesalahan:
                                </p>
                                <ul class="text-sm text-red-700 list-disc list-inside space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('gurumapel.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Nama Guru -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Guru <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <i class="fas fa-user-tie text-gray-400 text-sm"></i>
                                </div>
                                <select name="karyawanID" 
                                    id="karyawan-select"
                                    class="w-full border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white select2-custom @error('karyawanID') border-red-500 bg-red-50 @enderror"
                                    style="height: 42px;"
                                    required>
                                    <option value="" disabled {{ old('karyawanID') ? '' : 'selected' }}>Pilih Guru</option>
                                    @foreach($karyawans as $karyawan)
                                        <option value="{{ $karyawan->karyawanID }}" {{ old('karyawanID') == $karyawan->karyawanID ? 'selected' : '' }}>
                                            {{ $karyawan->nama_karyawan }} ({{ $karyawan->nip ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('karyawanID')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mata Pelajaran -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Mata Pelajaran <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <i class="fas fa-book text-gray-400 text-sm"></i>
                                </div>
                                <select name="mapelID" 
                                    id="mapel-select"
                                    class="w-full border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white select2-custom @error('mapelID') border-red-500 bg-red-50 @enderror"
                                    style="height: 42px;"
                                    required>
                                    <option value="" disabled {{ old('mapelID') ? '' : 'selected' }}>Pilih Mata Pelajaran</option>
                                    @foreach($mapels as $mapel)
                                        <option value="{{ $mapel->mapelID }}" {{ old('mapelID') == $mapel->mapelID ? 'selected' : '' }}>
                                            {{ $mapel->nama_mapel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('mapelID')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kelas -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Kelas <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-users text-gray-400 text-sm"></i>
                                </div>
                                <select name="kelas" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white appearance-none @error('kelas') border-red-500 bg-red-50 @enderror"
                                    required>
                                    <option value="" disabled {{ old('kelas') ? '' : 'selected' }}>Pilih Kelas</option>
                                    <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>X</option>
                                    <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>XI</option>
                                    <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>XII</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                            @error('kelas')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tahun Ajaran -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tahun Ajaran <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-alt text-gray-400 text-sm"></i>
                                </div>
                                <select name="tahun_ajaran" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white appearance-none @error('tahun_ajaran') border-red-500 bg-red-50 @enderror"
                                    required>
                                    <option value="" disabled {{ old('tahun_ajaran') ? '' : 'selected' }}>Pilih Tahun Ajaran</option>
                                    @php $tahun = date('Y'); @endphp
                                    <option value="{{ $tahun }}/{{ $tahun+1 }}" {{ old('tahun_ajaran') == "$tahun/".($tahun+1) ? 'selected' : '' }}>{{ $tahun }}/{{ $tahun+1 }}</option>
                                    <option value="{{ $tahun-1 }}/{{ $tahun }}" {{ old('tahun_ajaran') == ($tahun-1)."/$tahun" ? 'selected' : '' }}>{{ $tahun-1 }}/{{ $tahun }}</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                            @error('tahun_ajaran')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-toggle-on text-gray-400 text-sm"></i>
                                </div>
                                <select name="status" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white appearance-none @error('status') border-red-500 bg-red-50 @enderror"
                                    required>
                                    <option value="" disabled {{ old('status') ? '' : 'selected' }}>Pilih Status</option>
                                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('gurumapel.index') }}" 
                               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium text-sm flex items-center transition">
                                <i class="fas fa-times mr-2"></i> Batal
                            </a>
                            <button type="submit" 
                                    id="submitBtn"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm flex items-center transition disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-save mr-2"></i> Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#karyawan-select').select2({
                placeholder: 'Pilih Guru',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#karyawan-select').parent()
            });
            
            $('#mapel-select').select2({
                placeholder: 'Pilih Mata Pelajaran',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#mapel-select').parent()
            });
        });
        
        const form = document.querySelector('form');
        const submitBtn = document.getElementById('submitBtn');
        if (form && submitBtn) {
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
            });
        }
    </script>
    @endpush
</x-app-layout>