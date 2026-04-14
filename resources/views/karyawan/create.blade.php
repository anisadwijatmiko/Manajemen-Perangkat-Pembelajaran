{{-- resources/views/karyawan/create.blade.php --}}
<x-app-layout>
    <x-slot name="title">Tambah Karyawan Baru</x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Tambah Karyawan Baru</h2>
                <p class="text-sm text-gray-600 mt-1">Data Karyawan</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            
            <!-- Error Message -->
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span>Ada kesalahan dalam pengisian form. Silakan periksa kembali.</span>
                    </div>
                </div>
            @endif

            <form action="{{ route('karyawan.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama Akun --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Akun <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                placeholder="Masukkan nama akun"
                                required>
                        </div>
                        @error('name') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                placeholder="Masukkan email"
                                required>
                        </div>
                        @error('email') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- NIP --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            NIP <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" name="nip" value="{{ old('nip') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                placeholder="Masukkan NIP"
                                required>
                        </div>
                        @error('nip') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Nama Karyawan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Karyawan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-tie text-gray-400"></i>
                            </div>
                            <input type="text" name="nama_karyawan" value="{{ old('nama_karyawan') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                placeholder="Masukkan nama lengkap"
                                required>
                        </div>
                        @error('nama_karyawan') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Jenis Kelamin (Radio Button) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-6 pt-2.5">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="laki_laki" 
                                    class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                                    {{ old('jenis_kelamin') == 'laki_laki' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">
                                    <i class="fas fa-mars text-blue-500 mr-1"></i> Laki-laki
                                </span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="perempuan" 
                                    class="w-4 h-4 text-pink-600 focus:ring-pink-500 border-gray-300"
                                    {{ old('jenis_kelamin') == 'perempuan' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">
                                    <i class="fas fa-venus text-pink-500 mr-1"></i> Perempuan
                                </span>
                            </label>
                        </div>
                        @error('jenis_kelamin') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Jabatan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jabatan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-briefcase text-gray-400"></i>
                            </div>
                            <select name="jabatanID" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white appearance-none"
                                required>
                                <option value="" disabled {{ old('jabatanID') ? '' : 'selected' }}>Pilih Jabatan</option>
                                @foreach($jabatan as $j)
                                    <option value="{{ $j->jabatanID }}" {{ old('jabatanID') == $j->jabatanID ? 'selected' : '' }}>
                                        {{ $j->nama_jabatan }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div>
                        @error('jabatanID') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div></div>
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('karyawan.index') }}" 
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
</x-app-layout>