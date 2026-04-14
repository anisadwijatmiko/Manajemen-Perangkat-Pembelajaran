{{-- resources/views/mapel/create.blade.php --}}
<x-app-layout>
    <x-slot name="title">Tambah Mata Pelajaran Baru</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Tambah Mata Pelajaran</h2>
                <p class="text-sm text-gray-600 mt-1">
                    @php
                        $userRole = Auth::user()->role;
                    @endphp
                    
                    @if($userRole == 'karyawan')
                        Data mata pelajaran
                    @else
                        Isi form berikut untuk menambahkan data mata pelajaran baru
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

                <form action="{{ route('mapel.store') }}" method="POST">
                    @csrf

                    <div class="space-y-5">
                        <!-- Nama Mata Pelajaran -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Mata Pelajaran <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-book text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition @error('nama_mapel') border-red-500 bg-red-50 @enderror"
                                    placeholder="Masukkan nama mata pelajaran"
                                    autofocus
                                    required>
                            </div>
                            @error('nama_mapel')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('mapel.index') }}" 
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
    <script>
        // Loading state saat submit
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