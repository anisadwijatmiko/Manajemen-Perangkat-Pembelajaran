{{-- resources/views/karyawan/edit.blade.php --}}
<x-app-layout>
    <x-slot name="title">Perbarui Karyawan - {{ $karyawan->nama_karyawan }}</x-slot>
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Perbarui Karyawan</h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $karyawan->nama_karyawan }} - Kelola data karyawan
                </p>
            </div>
            <div>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto py-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

            <!-- Notifications -->
            @if(session('success'))
                <div class="mx-6 mt-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mx-6 mt-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span>Ada kesalahan dalam pengisian form. Silakan periksa kembali.</span>
                    </div>
                </div>
            @endif

            <form action="{{ route('karyawan.update', $karyawan->karyawanID) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6">
                    <!-- Tab Navigation -->
                    <div class="flex gap-2 border-b border-gray-200 mb-6">
                        <button type="button" class="tab-btn py-2.5 px-5 text-sm font-medium border-b-2 border-blue-600 text-blue-600 transition" data-tab="tab1">
                            <i class="fas fa-user mr-2"></i> Informasi
                        </button>
                        <button type="button" class="tab-btn py-2.5 px-5 text-sm font-medium text-gray-500 hover:text-gray-700 transition" data-tab="tab2">
                            <i class="fas fa-map-marker-alt mr-2"></i> Alamat & Wilayah
                        </button>
                        <button type="button" class="tab-btn py-2.5 px-5 text-sm font-medium text-gray-500 hover:text-gray-700 transition" data-tab="tab3">
                            <i class="fas fa-info-circle mr-2"></i> Sistem
                        </button>
                    </div>

                    <!-- Tab 1: Informasi -->
                    <div id="tab1" class="tab-content">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Kolom Kiri -->
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nama Akun <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-user-circle text-gray-400"></i>
                                        </div>
                                        <input type="text" name="name" value="{{ old('name', $karyawan->user->name) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                            required>
                                    </div>
                                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        NIP <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-id-card text-gray-400"></i>
                                        </div>
                                        <input type="text" name="nip" value="{{ old('nip', $karyawan->nip) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                            required
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    </div>
                                    @error('nip') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-city text-gray-400"></i>
                                        </div>
                                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $karyawan->tempat_lahir) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                            placeholder="Contoh: Jakarta">
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-envelope text-gray-400"></i>
                                        </div>
                                        <input type="email" name="email" value="{{ old('email', $karyawan->user->email) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                            required>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Digunakan untuk login</p>
                                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                        <input type="text" name="nama_karyawan" value="{{ old('nama_karyawan', $karyawan->nama_karyawan) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                            required>
                                    </div>
                                    @error('nama_karyawan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Jenis Kelamin <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex items-center gap-6 pt-2.5">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="jenis_kelamin" value="laki_laki" 
                                                class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                                                {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'laki_laki' ? 'checked' : '' }}>
                                            <span class="ml-2 text-sm text-gray-700">
                                                <i class="fas fa-mars text-blue-500 mr-1"></i> Laki-laki
                                            </span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="jenis_kelamin" value="perempuan" 
                                                class="w-4 h-4 text-pink-600 focus:ring-pink-500 border-gray-300"
                                                {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'perempuan' ? 'checked' : '' }}>
                                            <span class="ml-2 text-sm text-gray-700">
                                                <i class="fas fa-venus text-pink-500 mr-1"></i> Perempuan
                                            </span>
                                        </label>
                                    </div>
                                    @error('jenis_kelamin') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Tanggal Lahir & Jabatan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar-alt text-gray-400"></i>
                                    </div>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir ? $karyawan->tanggal_lahir->format('Y-m-d') : '') }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jabatan <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-briefcase text-gray-400"></i>
                                    </div>
                                    <select name="jabatanID" 
                                        id="jabatan-select"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-11 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white select2-custom"
                                        style="height: 48px;"
                                        required>
                                        <option value="" disabled {{ old('jabatanID', $karyawan->jabatanID) ? '' : 'selected' }}>Pilih Jabatan</option>
                                        @foreach($jabatan as $j)
                                            <option value="{{ $j->jabatanID }}" {{ old('jabatanID', $karyawan->jabatanID) == $j->jabatanID ? 'selected' : '' }}>
                                                {{ $j->nama_jabatan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('jabatanID') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Alamat & Wilayah -->
                    <div id="tab2" class="tab-content hidden space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition resize-y"
                                placeholder="Nama jalan, gedung, no. rumah, rt/rw">{{ old('alamat', $karyawan->alamat) }}</textarea>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                            <div class="flex items-center gap-1 mb-2">
                                <i class="fas fa-check-circle text-green-500 text-xs"></i>
                                <span class="text-xs font-medium text-gray-600">Lokasi Terpilih</span>
                            </div>
                            <div id="stackedDisplayList" class="space-y-1 text-sm"></div>
                        </div>

                        <div class="space-y-4">
                            <div id="provinsiStep">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Provinsi</label>
                                <select name="provinsiID" id="provinsiID" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none bg-white">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinsi as $prov)
                                        <option value="{{ $prov->provinsiID }}" {{ old('provinsiID', $karyawan->provinsiID) == $prov->provinsiID ? 'selected' : '' }}>
                                            {{ $prov->nama_provinsi }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="kabupatenStep" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kabupaten/Kota</label>
                                <select name="kabupatenID" id="kabupatenID" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none bg-white">
                                    <option value="">Pilih Kabupaten/Kota</option>
                                </select>
                            </div>

                            <div id="kecamatanStep" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kecamatan</label>
                                <select name="kecamatanID" id="kecamatanID" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none bg-white">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>

                            <div id="desaStep" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Desa/Kelurahan</label>
                                <select name="desaID" id="desaID" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none bg-white">
                                    <option value="">Pilih Desa/Kelurahan</option>
                                </select>
                            </div>

                            <div id="kodePosStep" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Pos</label>
                                <input type="text" name="kode_pos" id="kode_pos" value="{{ old('kode_pos', $karyawan->kode_pos) }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                                    placeholder="Kode Pos" maxlength="5" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: Sistem -->
                    <div id="tab3" class="tab-content hidden">
                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                            <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-info-circle text-gray-500"></i>
                                    <h3 class="font-medium text-gray-900">Informasi Sistem</h3>
                                </div>
                            </div>
                            <div class="p-5">
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                    <div><p class="text-gray-500 text-xs">ID Karyawan</p><p class="font-medium">{{ $karyawan->karyawanID }}</p></div>
                                    <div><p class="text-gray-500 text-xs">User ID</p><p class="font-medium">{{ $karyawan->user_id }}</p></div>
                                    <div><p class="text-gray-500 text-xs">Dibuat</p><p class="font-medium">{{ $karyawan->created_at->format('d/m/Y H:i') }}</p></div>
                                    <div><p class="text-gray-500 text-xs">Diupdate</p><p class="font-medium">{{ $karyawan->updated_at->format('d/m/Y H:i') }}</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="px-6 py-5 bg-gray-50 rounded-b-xl border-t border-gray-200">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('karyawan.index') }}" 
                           class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium text-sm flex items-center transition">
                            <i class="fas fa-times mr-2"></i> Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm flex items-center transition shadow-sm">
                            <i class="fas fa-save mr-2"></i> Perbarui
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function() {
    // Set tab pertama sebagai active saat load
    $('.tab-btn:first').addClass('active');
    
    // Tab Navigation dengan highlight biru
    $('.tab-btn').click(function() {
        var tabId = $(this).data('tab');
        
        // Hapus class active dari semua tab
        $('.tab-btn').removeClass('active border-blue-600 text-blue-600');
        $('.tab-btn').addClass('text-gray-500');
        
        // Tambah class active ke tab yang diklik
        $(this).addClass('active border-blue-600 text-blue-600');
        $(this).removeClass('text-gray-500');
        
        // Sembunyikan semua konten
        $('.tab-content').addClass('hidden');
        
        // Tampilkan konten yang dipilih
        $('#' + tabId).removeClass('hidden');
    });
    
    // Init Select2 untuk jabatan
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#jabatan-select').select2({
            placeholder: 'Pilih Jabatan',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#jabatan-select').parent(),
            matcher: function(params, data) {
                if (!params.term) return data;
                if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) !== -1) {
                    return data;
                }
                return null;
            }
        });
    }

    // Initial stacked display
    let initialHtml = '';
    @if($karyawan->provinsiID && $karyawan->provinsi)
        initialHtml += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-flag-checkered text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Provinsi:</span><span class="text-gray-800 text-sm">{{ $karyawan->provinsi->nama_provinsi }}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="provinsi"><i class="fas fa-pen"></i></button></div>`;
    @endif
    @if($karyawan->kabupatenID && $karyawan->kabupaten)
        initialHtml += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-city text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Kab/Kota:</span><span class="text-gray-800 text-sm">{{ $karyawan->kabupaten->nama_kabupaten }}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="kabupaten"><i class="fas fa-pen"></i></button></div>`;
    @endif
    @if($karyawan->kecamatanID && $karyawan->kecamatan)
        initialHtml += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-road text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Kecamatan:</span><span class="text-gray-800 text-sm">{{ $karyawan->kecamatan->nama_kecamatan }}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="kecamatan"><i class="fas fa-pen"></i></button></div>`;
    @endif
    @if($karyawan->desaID && $karyawan->desa)
        initialHtml += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-home text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Desa/Kel:</span><span class="text-gray-800 text-sm">{{ $karyawan->desa->nama_desa }}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="desa"><i class="fas fa-pen"></i></button></div>`;
    @endif
    @if($karyawan->kode_pos)
        initialHtml += `<div class="flex items-center gap-2 py-1"><i class="fas fa-mail-bulk text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Kode Pos:</span><span class="text-gray-800 text-sm">{{ $karyawan->kode_pos }}</span></div>`;
    @endif
    if (initialHtml === '') initialHtml = '<div class="text-xs text-gray-400 py-1">Belum ada pilihan wilayah</div>';
    $('#stackedDisplayList').html(initialHtml);

    function updateStackedDisplay() {
        let html = '', hasData = false;
        let prov = $('#provinsiID').val(), provText = $('#provinsiID option:selected').text();
        let kab = $('#kabupatenID').val(), kabText = $('#kabupatenID option:selected').text();
        let kec = $('#kecamatanID').val(), kecText = $('#kecamatanID option:selected').text();
        let desa = $('#desaID').val(), desaText = $('#desaID option:selected').text();
        let kode = $('#kode_pos').val();

        if (prov && prov !== '') { html += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-flag-checkered text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Provinsi:</span><span class="text-gray-800 text-sm">${provText}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="provinsi"><i class="fas fa-pen"></i></button></div>`; hasData = true; }
        if (kab && kab !== '') { html += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-city text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Kab/Kota:</span><span class="text-gray-800 text-sm">${kabText}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="kabupaten"><i class="fas fa-pen"></i></button></div>`; hasData = true; }
        if (kec && kec !== '') { html += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-road text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Kecamatan:</span><span class="text-gray-800 text-sm">${kecText}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="kecamatan"><i class="fas fa-pen"></i></button></div>`; hasData = true; }
        if (desa && desa !== '') { html += `<div class="flex items-center justify-between group hover:bg-gray-100 p-1 rounded"><div class="flex items-center gap-2"><i class="fas fa-home text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Desa/Kel:</span><span class="text-gray-800 text-sm">${desaText}</span></div><button type="button" class="edit-wilayah text-gray-400 hover:text-blue-500 text-xs opacity-0 group-hover:opacity-100 transition" data-type="desa"><i class="fas fa-pen"></i></button></div>`; hasData = true; }
        if (kode && kode !== '') { html += `<div class="flex items-center gap-2 py-1"><i class="fas fa-mail-bulk text-gray-400 text-xs w-4"></i><span class="text-gray-600 w-16 text-xs">Kode Pos:</span><span class="text-gray-800 text-sm">${kode}</span></div>`; hasData = true; }
        if (!hasData) html = '<div class="text-xs text-gray-400 py-1">Belum ada pilihan wilayah</div>';
        $('#stackedDisplayList').html(html);
    }

    $(document).on('click', '.edit-wilayah', function() {
        const type = $(this).data('type');
        $('#' + type + 'Step').removeClass('hidden');
        $('html, body').animate({ scrollTop: $('#' + type + 'Step').offset().top - 150 }, 300);
    });

    // Wilayah functions
    function loadKabupaten(provinsiId, selectedId = null) {
        if (!provinsiId) return;
        $.get('/indoregion/kabupaten/' + provinsiId, function(res) {
            let html = '<option value="">Pilih Kabupaten/Kota</option>';
            $.each(res, function(i, d) {
                let selected = (selectedId && selectedId == d.id) ? 'selected' : '';
                html += `<option value="${d.id}" ${selected}>${d.name}</option>`;
            });
            $('#kabupatenID').html(html);
            if (selectedId) loadKecamatan(selectedId, '{{ old('kecamatanID', $karyawan->kecamatanID) }}');
        });
    }

    function loadKecamatan(kabupatenId, selectedId = null) {
        if (!kabupatenId) return;
        $.get('/indoregion/kecamatan/' + kabupatenId, function(res) {
            let html = '<option value="">Pilih Kecamatan</option>';
            $.each(res, function(i, d) {
                let selected = (selectedId && selectedId == d.id) ? 'selected' : '';
                html += `<option value="${d.id}" ${selected}>${d.name}</option>`;
            });
            $('#kecamatanID').html(html);
            if (selectedId) loadDesa(selectedId, '{{ old('desaID', $karyawan->desaID) }}');
        });
    }

    function loadDesa(kecamatanId, selectedId = null) {
        if (!kecamatanId) return;
        $.get('/indoregion/desa/' + kecamatanId, function(res) {
            let html = '<option value="">Pilih Desa/Kelurahan</option>';
            $.each(res, function(i, d) {
                let selected = (selectedId && selectedId == d.id) ? 'selected' : '';
                html += `<option value="${d.id}" ${selected} data-kode="${d.kode_pos || ''}">${d.name}</option>`;
            });
            $('#desaID').html(html);
            if (selectedId) {
                let kodePos = $('#desaID option:selected').data('kode');
                if (kodePos) $('#kode_pos').val(kodePos);
            }
        });
    }

    $('#provinsiID').change(function() {
        let id = $(this).val(); if (!id) { updateStackedDisplay(); return; }
        $('#provinsiStep').addClass('hidden'); $('#kabupatenStep').removeClass('hidden');
        $('#kabupatenID').html('<option value="">⏳ Memuat...</option>');
        $('#kecamatanID, #desaID').html('<option value="">Pilih</option>'); $('#kode_pos').val('');
        $('#kecamatanStep, #desaStep, #kodePosStep').addClass('hidden');
        $.get('/indoregion/kabupaten/' + id, function(res) {
            let html = '<option value="">Pilih Kabupaten/Kota</option>';
            $.each(res, function(i, d) { html += `<option value="${d.id}">${d.name}</option>`; });
            $('#kabupatenID').html(html); updateStackedDisplay();
        });
    });

    $('#kabupatenID').change(function() {
        let id = $(this).val(); if (!id) { updateStackedDisplay(); return; }
        $('#kabupatenStep').addClass('hidden'); $('#kecamatanStep').removeClass('hidden');
        $('#kecamatanID').html('<option value="">⏳ Memuat...</option>');
        $('#desaID').html('<option value="">Pilih Desa</option>'); $('#kode_pos').val('');
        $('#desaStep, #kodePosStep').addClass('hidden');
        $.get('/indoregion/kecamatan/' + id, function(res) {
            let html = '<option value="">Pilih Kecamatan</option>';
            $.each(res, function(i, d) { html += `<option value="${d.id}">${d.name}</option>`; });
            $('#kecamatanID').html(html); updateStackedDisplay();
        });
    });

    $('#kecamatanID').change(function() {
        let id = $(this).val(); if (!id) { updateStackedDisplay(); return; }
        $('#kecamatanStep').addClass('hidden'); $('#desaStep').removeClass('hidden');
        $('#desaID').html('<option value="">⏳ Memuat...</option>'); $('#kode_pos').val('');
        $('#kodePosStep').addClass('hidden');
        $.get('/indoregion/desa/' + id, function(res) {
            let html = '<option value="">Pilih Desa/Kelurahan</option>';
            $.each(res, function(i, d) { html += `<option value="${d.id}" data-kode="${d.kode_pos || ''}">${d.name}</option>`; });
            $('#desaID').html(html); updateStackedDisplay();
        });
    });

    $('#desaID').change(function() {
        if ($(this).val()) {
            let kode = $(this).find('option:selected').data('kode');
            if (kode) $('#kode_pos').val(kode);
            $('#desaStep').addClass('hidden'); $('#kodePosStep').removeClass('hidden');
        }
        updateStackedDisplay();
    });

    $('#kode_pos').on('input', function() { updateStackedDisplay(); });

    // Load initial
    @if(old('provinsiID', $karyawan->provinsiID))
        let provId = '{{ old('provinsiID', $karyawan->provinsiID) }}';
        let kabId = '{{ old('kabupatenID', $karyawan->kabupatenID) }}';
        let kecId = '{{ old('kecamatanID', $karyawan->kecamatanID) }}';
        let desaId = '{{ old('desaID', $karyawan->desaID) }}';
        let kodePos = '{{ old('kode_pos', $karyawan->kode_pos) }}';
        $('#provinsiStep').addClass('hidden'); $('#provinsiID').val(provId);
        $.get('/indoregion/kabupaten/' + provId, function(resKab) {
            let htmlKab = '<option value="">Pilih Kabupaten/Kota</option>';
            $.each(resKab, function(i, d) { htmlKab += `<option value="${d.id}">${d.name}</option>`; });
            $('#kabupatenID').html(htmlKab); $('#kabupatenID').val(kabId); $('#kabupatenStep').addClass('hidden');
            if (kabId) {
                $.get('/indoregion/kecamatan/' + kabId, function(resKec) {
                    let htmlKec = '<option value="">Pilih Kecamatan</option>';
                    $.each(resKec, function(i, d) { htmlKec += `<option value="${d.id}">${d.name}</option>`; });
                    $('#kecamatanID').html(htmlKec); $('#kecamatanID').val(kecId); $('#kecamatanStep').addClass('hidden');
                    if (kecId) {
                        $.get('/indoregion/desa/' + kecId, function(resDesa) {
                            let htmlDesa = '<option value="">Pilih Desa/Kelurahan</option>';
                            $.each(resDesa, function(i, d) { htmlDesa += `<option value="${d.id}" data-kode="${d.kode_pos || ''}">${d.name}</option>`; });
                            $('#desaID').html(htmlDesa); $('#desaID').val(desaId);
                            if (desaId) { $('#desaStep').addClass('hidden'); $('#kode_pos').val(kodePos); $('#kodePosStep').removeClass('hidden'); }
                            else { $('#desaStep').removeClass('hidden'); }
                            updateStackedDisplay();
                        });
                    } else { $('#kecamatanStep').removeClass('hidden'); updateStackedDisplay(); }
                });
            } else { $('#kabupatenStep').removeClass('hidden'); updateStackedDisplay(); }
        });
    @endif
});
</script>

    <style>
    select:disabled { background-color: #f9fafb; cursor: not-allowed; }
    .transition { transition: all 0.2s ease; }
    .edit-wilayah { cursor: pointer; }

    /* Animasi transisi konten tab */
    .tab-content {
        animation: tabFade 0.25s ease-out;
    }

    @keyframes tabFade {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Highlight tab aktif */
    .tab-btn.active {
        border-bottom: 2px solid #3b82f6 !important;
        color: #3b82f6 !important;
        font-weight: 500;
    }

    .tab-btn:not(.active) {
        border-bottom: 2px solid transparent;
        color: #6b7280;
    }

    .tab-btn:not(.active):hover {
        color: #3b82f6;
        border-bottom-color: #93c5fd;
    }
</style>
</x-app-layout>