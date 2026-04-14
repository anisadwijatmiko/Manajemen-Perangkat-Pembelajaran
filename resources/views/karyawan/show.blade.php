{{-- resources/views/karyawan/show.blade.php --}}
<x-app-layout>
    <x-slot name="title">Detail Karyawan - {{ $karyawan->nama_karyawan }}</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Detail Karyawan</h2>
                <p class="text-sm text-gray-600 mt-1">
                    @php
                        $userRole = Auth::user()->role;
                    @endphp
                    
                    @if($userRole == 'karyawan')
                        Informasi data karyawan - {{ $karyawan->nama_karyawan }}
                    @else
                        Detail lengkap data karyawan - {{ $karyawan->nama_karyawan }}
                    @endif
                </p>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            
            <!-- Header Card -->
            <div class="px-6 py-3 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 text-sm">Profil Karyawan</h3>
                            <p class="text-xs text-gray-500">Informasi lengkap data karyawan</p>
                        </div>
                    </div>
                    <a href="{{ route('karyawan.index') }}" 
                       class="inline-flex items-center px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left mr-1.5 text-xs"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="p-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    
                    <!-- Sidebar Kiri: Profile -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg border border-blue-100 p-4 text-center">
                        <div class="h-20 w-20 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center mx-auto mb-3 shadow-md">
                            <span class="text-2xl font-bold text-white">{{ strtoupper(substr($karyawan->nama_karyawan, 0, 1)) }}</span>
                        </div>
                        <h2 class="text-base font-bold text-gray-800">{{ $karyawan->nama_karyawan }}</h2>
                        <p class="text-xs text-blue-600 mt-1 font-medium">{{ $karyawan->jabatan->nama_jabatan ?? '-' }}</p>
                        
                        <div class="mt-3 pt-2 border-t border-blue-100">
                            <p class="text-xs text-gray-400">NIP</p>
                            <p class="text-sm font-mono text-gray-700">{{ $karyawan->nip ?? '-' }}</p>
                        </div>
                        <div class="mt-2">
                            <p class="text-xs text-gray-400">Jenis Kelamin</p>
                            <p class="text-sm text-gray-700">{{ $karyawan->jenis_kelamin == 'laki_laki' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                    </div>

                    <!-- Konten Kanan -->
<div class="md:col-span-2 space-y-3">
    
    <!-- ROW 1: Informasi Akun | Informasi Sistem (2 KOLOM) -->
    <div class="grid grid-cols-2 gap-3">
        
        <!-- Informasi Akun -->
        <div class="bg-white rounded-lg border border-gray-200 p-3">
            <div class="flex items-center gap-2 mb-2 pb-2 border-b border-gray-100">
                <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-user-circle text-blue-500 text-xs"></i>
                </div>
                <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Informasi Akun</h3>
            </div>
            <div class="space-y-2">
                <div>
                    <p class="text-xs text-gray-400">Nama Akun</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $karyawan->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Email</p>
                    <p class="text-sm text-gray-800">{{ $karyawan->user->email ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Informasi Sistem -->
        <div class="bg-white rounded-lg border border-gray-200 p-3">
            <div class="flex items-center gap-2 mb-2 pb-2 border-b border-gray-100">
                <div class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                    <i class="fas fa-info-circle text-purple-500 text-xs"></i>
                </div>
                <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Informasi Sistem</h3>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <p class="text-xs text-gray-400">ID Karyawan</p>
                    <p class="text-sm text-gray-800 font-mono">{{ $karyawan->karyawanID }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">User ID</p>
                    <p class="text-sm text-gray-800 font-mono">{{ $karyawan->user_id }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Dibuat</p>
                    <p class="text-sm text-gray-800">{{ $karyawan->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Diupdate</p>
                    <p class="text-sm text-gray-800">{{ $karyawan->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2: Data Kelahiran (FULL WIDTH) -->
    @if($karyawan->tempat_lahir || $karyawan->tanggal_lahir)
    <div class="bg-white rounded-lg border border-gray-200 p-3">
        <div class="flex items-center gap-2 mb-2 pb-2 border-b border-gray-100">
            <div class="w-6 h-6 rounded-full bg-orange-100 flex items-center justify-center">
                <i class="fas fa-cake-candles text-orange-500 text-xs"></i>
            </div>
            <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Data Kelahiran</h3>
        </div>
        <div>
            <p class="text-xs text-gray-400">Tempat, Tanggal Lahir</p>
            <p class="text-sm text-gray-800">
                {{ $karyawan->tempat_lahir ?? '-' }}
                {{ $karyawan->tempat_lahir && $karyawan->tanggal_lahir ? ', ' : '' }}
                {{ $karyawan->tanggal_lahir ? $karyawan->tanggal_lahir->format('d/m/Y') : '' }}
            </p>
        </div>
    </div>
    @endif

    <!-- ROW 3: Alamat (FULL WIDTH) -->
    <div class="bg-white rounded-lg border border-gray-200 p-3">
        <div class="flex items-center gap-2 mb-2 pb-2 border-b border-gray-100">
            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                <i class="fas fa-map-marker-alt text-green-500 text-xs"></i>
            </div>
            <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Alamat</h3>
        </div>
        @php
            $alamatParts = [];
            if ($karyawan->alamat) $alamatParts[] = $karyawan->alamat;
            if ($karyawan->desa) $alamatParts[] = 'Kel. ' . $karyawan->desa->nama_desa;
            if ($karyawan->kecamatan) $alamatParts[] = 'Kec. ' . $karyawan->kecamatan->nama_kecamatan;
            if ($karyawan->kabupaten) $alamatParts[] = $karyawan->kabupaten->nama_kabupaten;
            if ($karyawan->provinsi) $alamatParts[] = $karyawan->provinsi->nama_provinsi;
            if ($karyawan->kode_pos) $alamatParts[] = $karyawan->kode_pos;
            $alamatLengkap = implode(', ', array_filter($alamatParts));
        @endphp
        @if(!empty($alamatLengkap))
            <div class="flex items-start gap-2 text-sm bg-gray-50 p-2 rounded">
                <i class="fas fa-location-dot text-green-500 text-xs mt-0.5"></i>
                <p class="text-gray-700 text-sm">{{ $alamatLengkap }}</p>
            </div>
        @else
            <p class="text-sm text-gray-400">Belum ada data alamat</p>
        @endif
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>