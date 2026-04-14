<x-app-layout>
    <x-slot name="title">Data Guru Mapel</x-slot>
    
    @push('styles')
    <style>
        .mapel-row { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .mapel-row:not(.hidden) { animation: slideDown 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-15px); max-height: 0; }
            to { opacity: 1; transform: translateY(0); max-height: 1000px; }
        }
        .mapel-card { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; }
        .mapel-card:hover { transform: translateX(5px); border-color: #f59e0b; }
        .jenis-container { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .jenis-container:not(.hidden) { animation: expandNested 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes expandNested {
            from { opacity: 0; transform: translateX(-10px); max-height: 0; }
            to { opacity: 1; transform: translateX(0); max-height: 500px; }
        }
        .file-container { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .file-container:not(.hidden) { animation: expandFile 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes expandFile {
            from { opacity: 0; transform: translateX(10px); max-height: 0; }
            to { opacity: 1; transform: translateX(0); max-height: 800px; }
        }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .loading-spinner { animation: pulse 1.2s ease-in-out infinite; }
        .jenis-card { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .jenis-card:hover { transform: translateX(5px); border-color: #f59e0b; }
        .file-row { transition: all 0.2s ease; }
        .file-row:hover { background: #f8fafc; transform: translateX(5px); }
        .download-btn { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .download-btn:hover { transform: scale(1.1); color: #3b82f6; }
        [data-tooltip] { position: relative; cursor: pointer; }
        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 4px 8px;
            background: #1f2937;
            color: white;
            font-size: 11px;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s;
            pointer-events: none;
            margin-bottom: 8px;
            z-index: 50;
        }
        [data-tooltip]:hover:before { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(-3px); }
        @media (max-width: 768px) {
            .mapel-card:hover { transform: translateX(3px); }
            .jenis-card:hover { transform: translateX(3px); }
        }
    </style>
    @endpush
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Data Guru Mata Pelajaran</h2>
                <p class="text-sm text-gray-600 mt-1">
                    @php $userRole = Auth::user()->role; @endphp
                    @if($userRole == 'karyawan')
                         Data mapel yang saya ajar
                    @else
                         Kelola semua data guru mapel
                    @endif
                </p>            
            </div>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        
        @if(in_array($userRole, ['super_admin', 'admin']))
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- PERUBAHAN 1: Tombol tambah px-3 py-2 -->
                <a href="{{ route('gurumapel.create') }}" 
                   class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-plus mr-2"></i> 
                    <span>Tambah Guru Mapel</span>
                </a>
                
                <!-- PERUBAHAN 2: Search box border border-gray-300 -->
                <div class="relative w-full sm:w-72">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" 
                           name="search"
                           id="searchInput"
                           value="{{ request('search') }}"
                           placeholder="Cari guru / mapel..." 
                           class="w-full pl-9 pr-8 py-2 text-sm border border-gray-300 rounded-lg focus:border-blue-400 focus:outline-none"
                           autocomplete="off">
                    @if(request('search'))
                        <button type="button" 
                                onclick="window.location.href='{{ route('gurumapel.index') }}'"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times-circle text-sm"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <div class="overflow-x-auto table-container">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">No</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Nama Guru</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-700 uppercase">Mapel Diampu</th>
                    </tr>
                </thead>
                    <tbody class="divide-y divide-gray-100" id="guruMapelTableBody">
    @if($guruMapel->isEmpty() && !request('search'))
        <x-loading-spinner type="table" colspan="3" text="Memuat data guru mapel..." />
    @else
        @if(isset($isKaryawanMode) && $isKaryawanMode)
            {{-- Mode karyawan: tampilkan langsung (ga pake grouping) --}}
            @include('guru-mapel.partials.table-body-karyawan', ['guruMapel' => $guruMapel])
        @else
            {{-- Mode admin: pake grouping --}}
            @include('guru-mapel.partials.table-body', ['guruMapel' => $guruMapel])
        @endif
    @endif
</tbody>
            </table>
        </div>

        <!-- PERUBAHAN 4: Pake x-table.pagination -->
        <x-table.pagination 
            :paginator="$guruMapel" 
            :searchQuery="request('search')"
            :showInfo="true"
            :compact="true"
        />
    </div>

    <script>
    let activeGuru = null;
    let activeJenisRow = null;
    
    // ========== FUNGSI UNTUK ADMIN (GROUPING) ==========
    
    function toggleMapelList(element, karyawanID) {
        const mapelRow = document.getElementById(`mapel-list-${karyawanID}`);
        if (!mapelRow) return;
        if (activeGuru === karyawanID) {
            mapelRow.classList.add('hidden');
            activeGuru = null;
            return;
        }
        if (activeGuru) {
            const prevRow = document.getElementById(`mapel-list-${activeGuru}`);
            if (prevRow) prevRow.classList.add('hidden');
        }
        mapelRow.classList.remove('hidden');
        activeGuru = karyawanID;
        loadMapelList(karyawanID);
    }
    
    function loadMapelList(karyawanID) {
        const loading = document.getElementById(`loading-mapel-${karyawanID}`);
        const container = document.getElementById(`mapel-container-${karyawanID}`);
        
        loading.innerHTML = `
            <div class="flex justify-center py-4">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <span class="ml-2 text-sm text-gray-500">Memuat daftar mapel...</span>
            </div>
        `;
        loading.classList.remove('hidden');
        container.innerHTML = '';
        
        fetch(`/gurumapel/guru/${karyawanID}/mapel`)
            .then(res => res.json())
            .then(data => {
                loading.classList.add('hidden');
                renderMapelList(karyawanID, data.mapelList);
            })
            .catch(err => {
                loading.classList.add('hidden');
                container.innerHTML = '<div class="text-red-500 text-sm">Gagal memuat data mapel</div>';
            });
    }
    
    function renderMapelList(karyawanID, mapelList) {
        const container = document.getElementById(`mapel-container-${karyawanID}`);
        if (!mapelList || mapelList.length === 0) {
            container.innerHTML = `<div class="text-center py-6 text-gray-500"><i class="fas fa-folder-open text-3xl mb-2 opacity-50"></i><p class="text-sm">Guru ini belum memiliki mata pelajaran</p></div>`;
            return;
        }
        let html = '<div class="space-y-2">';
        mapelList.forEach(mapel => {
            html += `
                <div class="mapel-card bg-white rounded-lg border border-gray-200 p-3 hover:shadow-md hover:border-amber-200 transition-all duration-200 cursor-pointer" 
                     data-guru-mapel-id="${mapel.guru_mapelID}"
                     onclick="toggleJenisPerangkat('${karyawanID}', ${mapel.guru_mapelID}, '${escapeHtml(mapel.nama_mapel)}')">
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-50 p-2 rounded-lg">
                            <i class="fas fa-book-open text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-medium text-gray-800 text-sm">${escapeHtml(mapel.nama_mapel)}</h4>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="text-xs text-gray-500"><i class="fas fa-users mr-1"></i>Kelas: ${escapeHtml(mapel.kelas)}</span>
                                        <span class="text-xs text-gray-500"><i class="fas fa-calendar mr-1"></i>${escapeHtml(mapel.tahun_ajaran)}</span>
                                        <span class="text-xs px-2 py-0.5 rounded-full ${mapel.status == 'aktif' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500'}">
                                            ${mapel.status == 'aktif' ? '✅ Aktif' : '❌ Tidak Aktif'}
                                        </span>
                                    </div>
                                </div>
                                <div class="relative" onclick="event.stopPropagation()">
                                    <button onclick="toggleDropdownMapel(${mapel.guru_mapelID})" class="p-1.5 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition">
                                        <i class="fas fa-ellipsis-v text-sm"></i>
                                    </button>
                                    <div id="dropdown-mapel-${mapel.guru_mapelID}" class="hidden absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-20">
                                        <a href="/gurumapel/${mapel.guru_mapelID}/edit" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-edit mr-2 text-yellow-500"></i> Perbarui
                                        </a>
                                        <hr class="my-1 border-gray-200">
                                        <button type="button" onclick="deleteMapel(${mapel.guru_mapelID}, '${escapeHtml(mapel.nama_mapel)}')" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-trash mr-2"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="jenis-container-${karyawanID}-${mapel.guru_mapelID}" class="jenis-container hidden ml-8 mt-1"></div>
                <div id="file-container-${karyawanID}-${mapel.guru_mapelID}" class="file-container hidden ml-8 mt-1"></div>
            `;
        });
        html += '</div>';
        container.innerHTML = html;
    }
    
    function toggleDropdownMapel(guruMapelID) {
        event.stopPropagation();
        const dropdown = document.getElementById('dropdown-mapel-' + guruMapelID);
        document.querySelectorAll('[id^="dropdown-mapel-"]').forEach(item => {
            if (item.id !== 'dropdown-mapel-' + guruMapelID) item.classList.add('hidden');
        });
        dropdown.classList.toggle('hidden');
    }
    
    function deleteMapel(guruMapelID, mapelNama) {
        if (!confirm(`Hapus mapel "${mapelNama}"?`)) return;
        fetch(`/gurumapel/${guruMapelID}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        }).then(() => window.location.reload()).catch(() => window.location.reload());
    }
    
    function toggleJenisPerangkat(karyawanID, guruMapelID, mapelNama) {
        const jenisContainer = document.getElementById(`jenis-container-${karyawanID}-${guruMapelID}`);
        if (!jenisContainer) return;
        if (!jenisContainer.classList.contains('hidden')) {
            jenisContainer.classList.add('hidden');
            document.getElementById(`file-container-${karyawanID}-${guruMapelID}`)?.classList.add('hidden');
            return;
        }
        document.querySelectorAll('.jenis-container').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.file-container').forEach(el => el.classList.add('hidden'));
        jenisContainer.classList.remove('hidden');
        
        jenisContainer.innerHTML = `<div class="flex justify-center py-6"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div><span class="ml-2 text-sm text-gray-500">Memuat perangkat...</span></div>`;
        
        fetch(`/gurumapel/mapel/${guruMapelID}/jenis`)
            .then(res => res.json())
            .then(data => renderJenisList(karyawanID, guruMapelID, data.jenisList))
            .catch(() => jenisContainer.innerHTML = '<div class="text-red-500 text-center py-4">Gagal memuat data</div>');
    }
    
    function renderJenisList(karyawanID, guruMapelID, jenisList) {
        const container = document.getElementById(`jenis-container-${karyawanID}-${guruMapelID}`);
        if (!jenisList || jenisList.length === 0) {
            container.innerHTML = `<div class="text-center py-6 text-gray-500"><i class="fas fa-file-alt text-3xl mb-2 opacity-50"></i><p class="text-sm">Belum ada perangkat</p></div>`;
            return;
        }
        const icons = { 'RPP': 'fa-file-alt', 'Modul Ajar': 'fa-book-open', 'Prota': 'fa-calendar-alt', 'Promes': 'fa-calendar-week', 'Silabus': 'fa-list', 'ATP': 'fa-road', 'CP': 'fa-bullseye' };
        let html = '<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 mt-2">';
        jenisList.forEach(jenis => {
            const icon = icons[jenis.nama_jenis] || 'fa-folder';
            html += `<div class="jenis-card bg-white rounded-lg border border-gray-200 p-3 hover:shadow-md cursor-pointer" onclick="loadFileList('${karyawanID}', ${guruMapelID}, ${jenis.jenisID}, '${escapeHtml(jenis.nama_jenis)}')">
                <div class="flex items-center gap-2">
                    <div class="bg-amber-50 p-2 rounded-lg"><i class="fas ${icon} text-amber-600"></i></div>
                    <div class="flex-1"><h4 class="text-sm font-medium text-gray-800">${escapeHtml(jenis.nama_jenis)}</h4><p class="text-xs text-gray-500">${jenis.total_file} file</p></div>
                    <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                </div>
            </div>`;
        });
        html += '</div>';
        container.innerHTML = html;
    }
    
    function loadFileList(karyawanID, guruMapelID, jenisID, jenisNama) {
        const fileContainer = document.getElementById(`file-container-${karyawanID}-${guruMapelID}`);
        const jenisContainer = document.getElementById(`jenis-container-${karyawanID}-${guruMapelID}`);
        if (!fileContainer) return;
        jenisContainer.classList.add('hidden');
        fileContainer.classList.remove('hidden');
        
        fileContainer.innerHTML = `<div class="bg-white rounded-lg border"><div class="px-4 py-3 bg-gray-50 border-b flex justify-between items-center"><button onclick="kembaliKeJenis('${karyawanID}', ${guruMapelID})" class="text-sm text-blue-600"><i class="fas fa-arrow-left text-xs"></i> Kembali</button><span class="text-sm font-medium">${escapeHtml(jenisNama)}</span><div class="w-16"></div></div><div id="file-list-${karyawanID}-${guruMapelID}-${jenisID}" class="p-3"><div class="flex justify-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div><span class="ml-2 text-sm text-gray-500">Memuat file...</span></div></div></div>`;
        
        fetch(`/gurumapel/mapel/${guruMapelID}/jenis/${jenisID}/files`)
            .then(res => res.json())
            .then(data => renderFileList(karyawanID, guruMapelID, jenisID, data.files));
    }
    
    function renderFileList(karyawanID, guruMapelID, jenisID, files) {
        const fileListDiv = document.getElementById(`file-list-${karyawanID}-${guruMapelID}-${jenisID}`);
        if (!files || files.length === 0) {
            fileListDiv.innerHTML = `<div class="text-center py-8 text-gray-500"><i class="fas fa-file text-4xl mb-3 opacity-50"></i><p class="text-sm">Tidak ada file</p></div>`;
            return;
        }
        let html = `<div class="grid grid-cols-12 gap-3 px-3 py-2 bg-gray-50 text-xs font-medium text-gray-500 uppercase rounded"><div class="col-span-6">Nama File</div><div class="col-span-2">Tahun</div><div class="col-span-2">Semester</div><div class="col-span-2 text-center">Aksi</div></div>`;
        files.forEach(file => {
            const ext = file.file_path.split('.').pop().toLowerCase();
            const icon = { 'pdf': 'fa-file-pdf text-red-500', 'doc': 'fa-file-word text-blue-500', 'docx': 'fa-file-word text-blue-500' }[ext] || 'fa-file-alt text-gray-500';
            html += `<div class="file-row grid grid-cols-12 gap-3 px-3 py-3 hover:bg-gray-50 rounded-lg"><div class="col-span-6 flex items-center gap-2"><i class="fas ${icon}"></i><span class="text-sm text-gray-700 truncate">${escapeHtml(file.nama_dokumen)}</span></div><div class="col-span-2 text-sm text-gray-600">${escapeHtml(file.tahun_ajaran)}</div><div class="col-span-2"><span class="inline-flex px-2 py-0.5 text-xs rounded-full ${file.semester == 'Ganjil' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700'}">${escapeHtml(file.semester)}</span></div><div class="col-span-2 text-center"><a href="/perangkat/download/${file.perangkatID}" class="download-btn inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-blue-500"><i class="fas fa-download text-sm"></i></a></div></div>`;
        });
        fileListDiv.innerHTML = html;
    }
    
    function kembaliKeJenis(karyawanID, guruMapelID) {
        document.getElementById(`jenis-container-${karyawanID}-${guruMapelID}`).classList.remove('hidden');
        document.getElementById(`file-container-${karyawanID}-${guruMapelID}`).classList.add('hidden');
    }
    
    // ========== FUNGSI UNTUK KARYAWAN (TANPA GROUPING) ==========
    
    function toggleJenisPerangkatKaryawan(element, guruMapelID, mapelNama) {
        const jenisRow = document.getElementById(`jenis-list-${guruMapelID}`);
        if (!jenisRow) return;
        if (activeJenisRow === guruMapelID) {
            jenisRow.classList.add('hidden');
            activeJenisRow = null;
            return;
        }
        if (activeJenisRow) {
            const prevRow = document.getElementById(`jenis-list-${activeJenisRow}`);
            if (prevRow) prevRow.classList.add('hidden');
        }
        jenisRow.classList.remove('hidden');
        activeJenisRow = guruMapelID;
        
        const loading = document.getElementById(`loading-jenis-${guruMapelID}`);
        const container = document.getElementById(`jenis-container-${guruMapelID}`);
        if (loading && container && container.innerHTML === '') {
            loading.classList.remove('hidden');
            fetch(`/gurumapel/mapel/${guruMapelID}/jenis`)
                .then(res => res.json())
                .then(data => {
                    loading.classList.add('hidden');
                    renderJenisListKaryawan(guruMapelID, data.jenisList);
                })
                .catch(() => {
                    loading.classList.add('hidden');
                    container.innerHTML = '<div class="text-red-500 text-sm">Gagal memuat data</div>';
                });
        }
    }
    
    function renderJenisListKaryawan(guruMapelID, jenisList) {
        const container = document.getElementById(`jenis-container-${guruMapelID}`);
        if (!jenisList || jenisList.length === 0) {
            container.innerHTML = `<div class="text-center py-6 text-gray-500"><i class="fas fa-file-alt text-3xl mb-2 opacity-50"></i><p class="text-sm">Belum ada perangkat</p></div>`;
            return;
        }
        const icons = { 'RPP': 'fa-file-alt', 'Modul Ajar': 'fa-book-open', 'Prota': 'fa-calendar-alt', 'Promes': 'fa-calendar-week', 'Silabus': 'fa-list', 'ATP': 'fa-road', 'CP': 'fa-bullseye' };
        let html = '<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">';
        jenisList.forEach(jenis => {
            const icon = icons[jenis.nama_jenis] || 'fa-folder';
            html += `<div class="jenis-card bg-white rounded-lg border border-gray-200 p-3 hover:shadow-md cursor-pointer" onclick="loadFileListKaryawan('${guruMapelID}', ${jenis.jenisID}, '${escapeHtml(jenis.nama_jenis)}')">
                <div class="flex items-center gap-2">
                    <div class="bg-amber-50 p-2 rounded-lg"><i class="fas ${icon} text-amber-600"></i></div>
                    <div class="flex-1"><h4 class="text-sm font-medium text-gray-800">${escapeHtml(jenis.nama_jenis)}</h4><p class="text-xs text-gray-500">${jenis.total_file} file</p></div>
                    <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                </div>
            </div>`;
        });
        html += '</div>';
        container.innerHTML = html;
    }
    
    function loadFileListKaryawan(guruMapelID, jenisID, jenisNama) {
        const fileRow = document.getElementById(`file-list-${guruMapelID}`);
        const fileContainer = document.getElementById(`file-container-${guruMapelID}`);
        fileRow.classList.remove('hidden');
        fileContainer.innerHTML = `<div class="bg-white rounded-lg border"><div class="px-4 py-3 bg-gray-50 border-b flex justify-between items-center"><button onclick="kembaliKeJenisKaryawan('${guruMapelID}')" class="text-sm text-blue-600"><i class="fas fa-arrow-left text-xs"></i> Kembali</button><span class="text-sm font-medium">${escapeHtml(jenisNama)}</span><div class="w-16"></div></div><div id="file-list-content-${guruMapelID}-${jenisID}" class="p-3"><div class="flex justify-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div><span class="ml-2 text-sm text-gray-500">Memuat file...</span></div></div></div>`;
        
        fetch(`/gurumapel/mapel/${guruMapelID}/jenis/${jenisID}/files`)
            .then(res => res.json())
            .then(data => renderFileListKaryawan(guruMapelID, jenisID, data.files));
    }
    
    function renderFileListKaryawan(guruMapelID, jenisID, files) {
        const fileListDiv = document.getElementById(`file-list-content-${guruMapelID}-${jenisID}`);
        if (!files || files.length === 0) {
            fileListDiv.innerHTML = `<div class="text-center py-8 text-gray-500"><i class="fas fa-file text-4xl mb-3 opacity-50"></i><p class="text-sm">Tidak ada file</p></div>`;
            return;
        }
        let html = `<div class="grid grid-cols-12 gap-3 px-3 py-2 bg-gray-50 text-xs font-medium text-gray-500 uppercase rounded"><div class="col-span-6">Nama File</div><div class="col-span-2">Tahun</div><div class="col-span-2">Semester</div><div class="col-span-2 text-center">Aksi</div></div>`;
        files.forEach(file => {
            const ext = file.file_path.split('.').pop().toLowerCase();
            const icon = { 'pdf': 'fa-file-pdf text-red-500', 'doc': 'fa-file-word text-blue-500', 'docx': 'fa-file-word text-blue-500' }[ext] || 'fa-file-alt text-gray-500';
            html += `<div class="file-row grid grid-cols-12 gap-3 px-3 py-3 hover:bg-gray-50 rounded-lg"><div class="col-span-6 flex items-center gap-2"><i class="fas ${icon}"></i><span class="text-sm text-gray-700 truncate">${escapeHtml(file.nama_dokumen)}</span></div><div class="col-span-2 text-sm text-gray-600">${escapeHtml(file.tahun_ajaran)}</div><div class="col-span-2"><span class="inline-flex px-2 py-0.5 text-xs rounded-full ${file.semester == 'Ganjil' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700'}">${escapeHtml(file.semester)}</span></div><div class="col-span-2 text-center"><a href="/perangkat/download/${file.perangkatID}" class="download-btn inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-blue-500"><i class="fas fa-download text-sm"></i></a></div></div>`;
        });
        fileListDiv.innerHTML = html;
    }
    
    function kembaliKeJenisKaryawan(guruMapelID) {
        document.getElementById(`file-list-${guruMapelID}`).classList.add('hidden');
    }
    
    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, m => m === '&' ? '&amp;' : m === '<' ? '&lt;' : '&gt;');
    }
    
   // ========== SEARCH FUNCTION WITH REUSABLE SPINNER ==========
const searchInput = document.getElementById('searchInput');
const tableBody = document.getElementById('guruMapelTableBody');
let debounceTimer;

if (searchInput) {
    function loadData() {
        clearTimeout(debounceTimer);
        
        // 🔥 PAKE REUSABLE LOADING SPINNER LANGSUNG
        if (typeof LoadingSpinner !== 'undefined') {
            LoadingSpinner.showInContainer('guruMapelTableBody', {
                colspan: 3,
                text: 'Mencari data guru mapel...',
                size: 'md'
            });
        } else {
            tableBody.innerHTML = `
                <tr><td colspan="3" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mb-3"></div>
                        <p class="text-sm text-gray-500">Mencari data...</p>
                    </div>
                </td></tr>
            `;
        }
        
        debounceTimer = setTimeout(() => {
            const searchValue = searchInput.value.trim();
            
            fetch(`{{ route('gurumapel.index') }}?search=${encodeURIComponent(searchValue)}`, {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
})
.then(response => response.text())
.then(html => {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    const newContent = doc.getElementById('guruMapelTableBody');
    const newPagination = doc.querySelector('.pagination-container');
    
    if (newContent) {
        tableBody.innerHTML = newContent.innerHTML;
    }
    if (newPagination) {
        const paginationContainer = document.querySelector('.pagination-container');
        if (paginationContainer) paginationContainer.innerHTML = newPagination.innerHTML;
    }
    
    // 🔥 INI YANG DITAMBAH: Re-attach event listeners ke guru-row
    document.querySelectorAll('.guru-row').forEach(row => {
        const karyawanId = row.getAttribute('data-karyawan-id');
        if (karyawanId) {
            row.onclick = () => toggleMapelList(row, karyawanId);
        }
    });
    
    // Re-attach event untuk mapel-card
    document.querySelectorAll('.mapel-card').forEach(card => {
        const guruMapelId = card.getAttribute('data-guru-mapel-id');
        if (guruMapelId) {
            card.onclick = () => toggleJenisPerangkat(
                card.closest('tr').getAttribute('data-karyawan-id'),
                guruMapelId,
                card.querySelector('h4')?.innerText || ''
            );
        }
    });
    
    const newUrl = searchValue ? `{{ route('gurumapel.index') }}?search=${encodeURIComponent(searchValue)}` : '{{ route('gurumapel.index') }}';
    window.history.pushState({}, '', newUrl);
})
            .catch(error => {
                console.error('Error:', error);
                tableBody.innerHTML = `
                    <tr><td colspan="3" class="px-6 py-12 text-center text-red-500">
                        Gagal memuat data
                    </td></tr>
                `;
            });
        }, 1000); // debounce 300ms
    }
    
    searchInput.addEventListener('input', loadData);
}
    
    // ========== GLOBAL CLICK ==========
    document.addEventListener('click', function(event) {
        if (!event.target.closest('[onclick^="toggleDropdownMapel"]') && !event.target.closest('[id^="dropdown-mapel-"]')) {
            document.querySelectorAll('[id^="dropdown-mapel-"]').forEach(item => item.classList.add('hidden'));
        }
    });
</script>
</x-app-layout>