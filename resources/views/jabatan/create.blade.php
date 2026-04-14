<!-- resources/views/jabatan/create.blade.php -->
<x-app-layout>
    <x-slot name="title">Tambah Jabatan Baru</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Tambah Jabatan Baru</h2>
                <p class="text-sm text-gray-600 mt-1"> Data Jabatan</p>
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

            <form action="{{ route('jabatan.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <!-- Nama Jabatan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Jabatan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="nama_jabatan" value="{{ old('nama_jabatan') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                placeholder="Masukkan nama jabatan"
                                required>
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-briefcase text-gray-400"></i>
                            </div>
                        </div>
                        @error('nama_jabatan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <div></div>
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('jabatan.index') }}" 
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
                </div>
            </form>
        </div>
    </div>
</x-app-layout>