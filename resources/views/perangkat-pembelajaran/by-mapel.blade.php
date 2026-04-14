<x-app-layout>
    <x-slot name="title">{{ $guruMapel->mataPelajaran->nama_mapel }} - {{ $jenis->nama_jenis }}</x-slot>
    
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/components/table-actions.css') }}">
    @endpush

    <x-slot name="header">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center text-sm text-gray-500 mb-1">
                <a href="{{ route('perangkat.index') }}" class="hover:text-blue-600">Perangkat</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-2"></i>
                <a href="{{ route('perangkat.by.jenis', $jenis->jenisID) }}" class="hover:text-blue-600">{{ $jenis->nama_jenis }}</a>
                <i class="fas fa-chevron-right text-xs text-gray-400 mx-2"></i>
                <span class="text-gray-700 font-medium">{{ $guruMapel->mataPelajaran->nama_mapel }}</span>
            </div>
            <h2 class="text-xl font-bold text-gray-800">{{ $guruMapel->mataPelajaran->nama_mapel }}</h2>
            <p class="text-sm text-gray-600 mt-1">
                <i class="fas fa-folder-open mr-1"></i>
                {{ $jenis->nama_jenis }} • {{ $guruMapel->karyawan->nama_karyawan ?? '-' }}
            </p>
        </div>
        
        @php
            $isAdmin = in_array(Auth::user()->role, ['super_admin', 'admin']);
            $isOwner = Auth::user()->role == 'karyawan' && Auth::user()->karyawan && Auth::user()->karyawan->karyawanID == $guruMapel->karyawanID;
            $canEdit = $isAdmin || $isOwner;
        @endphp
        @if($canEdit)
        <a href="{{ route('perangkat.create', ['jenis' => $jenis->jenisID, 'guru_mapelID' => $guruMapel->guru_mapelID]) }}" 
           class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
            <i class="fas fa-upload mr-2"></i> Unggah File
        </a>
        @endif
    </div>
</x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(!$canEdit && Auth::user()->role == 'karyawan')
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center text-sm text-yellow-700">
                    <i class="fas fa-eye mr-2"></i> Anda melihat file milik {{ $guruMapel->karyawan->nama_karyawan }}
                </div>
            </div>
            @endif

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                
                <!-- FILTER BAR -->
                <div class="px-6 py-3 border-b border-gray-200 bg-gray-50">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative flex-1 min-w-[200px]">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" id="searchInput" placeholder="Cari file..." 
                                   class="w-full pl-9 pr-4 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <select id="semesterSelect" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white">
                            <option value="">Semester</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                            <option value="Tahunan">Tahunan</option>
                        </select>

                        <select id="statusSelect" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white">
                            <option value="">Status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="perbaikan">Perbaikan</option>
                            <option value="disetujui">Disetujui</option>
                        </select>

                        <button id="resetBtn" class="px-3 py-1.5 text-sm text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-undo-alt mr-1"></i> Reset
                        </button>

                        <a href="#" id="exportExcelBtn" class="inline-flex items-center justify-center w-8 h-8 text-green-600 bg-green-50 rounded-lg hover:bg-green-100 transition" title="Export Excel">
                            <i class="fas fa-file-excel"></i>
                        </a>
                        <a href="#" id="exportPdfBtn" class="inline-flex items-center justify-center w-8 h-8 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition" title="Export PDF">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                </div>

                <!-- TABEL FILE -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama File</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tahun Ajaran</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Semester</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100" id="filesContainer">
                            @if($perangkat->isEmpty() && !request('search') && !request('semester') && !request('status'))
                                <x-loading-spinner type="table" colspan="6" text="Memuat data file..." />
                            @else
                                @include('perangkat-pembelajaran.partials.file-list', ['perangkat' => $perangkat])
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $perangkat->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ULASAN (ADMIN ONLY) -->
    @if($isAdmin)
    <div id="reviewModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Ulas File</h3>
                <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="reviewForm" method="POST">
                @csrf
                <input type="hidden" name="perangkat_id" id="reviewPerangkatId">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="reviewStatus" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="menunggu">🟡 Menunggu</option>
                        <option value="perbaikan">🟠 Perbaikan</option>
                        <option value="disetujui">🟢 Disetujui</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Revisi</label>
                    <textarea name="catatan_revisi" id="reviewCatatan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeReviewModal()" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
    function bukaDropdown(id) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
            if (el.id !== 'dropdown-' + id) el.classList.add('hidden');
        });
        const dropdown = document.getElementById('dropdown-' + id);
        if (dropdown) dropdown.classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('[onclick^="bukaDropdown"]') && !e.target.closest('[id^="dropdown-"]')) {
            document.querySelectorAll('[id^="dropdown-"]').forEach(el => el.classList.add('hidden'));
        }
    });
    
    @if($isAdmin)
    function openReviewModal(id, status, catatan) {
        document.getElementById('reviewPerangkatId').value = id;
        document.getElementById('reviewStatus').value = status;
        document.getElementById('reviewCatatan').value = catatan;
        document.getElementById('reviewForm').action = '/perangkat/' + id + '/update-status';
        document.getElementById('reviewModal').classList.remove('hidden');
    }
    
    function closeReviewModal() {
        document.getElementById('reviewModal').classList.add('hidden');
    }
    @endif

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const semesterSelect = document.getElementById('semesterSelect');
        const statusSelect = document.getElementById('statusSelect');
        const resetBtn = document.getElementById('resetBtn');
        const exportExcelBtn = document.getElementById('exportExcelBtn');
        const exportPdfBtn = document.getElementById('exportPdfBtn');
        const filesContainer = document.getElementById('filesContainer');
        
        let debounceTimer;
        
        function loadFiles() {
            clearTimeout(debounceTimer);
            
            const params = new URLSearchParams({
                search: searchInput.value,
                semester: semesterSelect.value,
                status: statusSelect.value
            });
            
            // 🔥 PAKE REUSABLE LOADING SPINNER
            if (typeof LoadingSpinner !== 'undefined') {
                LoadingSpinner.showInContainer('filesContainer', {
                    colspan: 6,
                    text: 'Memuat data file...',
                    size: 'md'
                });
            } else {
                filesContainer.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mb-3"></div>
                                <p class="text-sm text-gray-500">Memuat data...</p>
                            </div>
                        </td>
                    </tr>
                `;
            }
            
            debounceTimer = setTimeout(() => {
                fetch(window.location.pathname + '?' + params.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.getElementById('filesContainer');
                    
                    if (newContent && newContent.innerHTML.trim() !== '') {
                        filesContainer.innerHTML = newContent.innerHTML;
                    } else {
                        filesContainer.innerHTML = `
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                        <p class="text-sm text-gray-500">Tidak ada file dengan filter ini</p>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }
                    
                    window.history.pushState({}, '', window.location.pathname + '?' + params.toString());
                    
                    exportExcelBtn.href = '{{ route("perangkat.export.excel", [$jenis->jenisID, $guruMapel->guru_mapelID]) }}?' + params.toString();
                    exportPdfBtn.href = '{{ route("perangkat.export.pdf", [$jenis->jenisID, $guruMapel->guru_mapelID]) }}?' + params.toString();
                })
                .catch(error => {
                    console.error('Error:', error);
                    filesContainer.innerHTML = `
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-exclamation-triangle text-4xl text-red-400 mb-3"></i>
                                    <p class="text-sm text-red-500">Gagal memuat data. Silakan coba lagi.</p>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }, 300);
        }
        
        searchInput.addEventListener('input', loadFiles);
        semesterSelect.addEventListener('change', loadFiles);
        statusSelect.addEventListener('change', loadFiles);
        
        resetBtn.addEventListener('click', () => {
            searchInput.value = '';
            semesterSelect.value = '';
            statusSelect.value = '';
            loadFiles();
        });
        
        const initialParams = new URLSearchParams({
            search: searchInput.value,
            semester: semesterSelect.value,
            status: statusSelect.value
        });
        exportExcelBtn.href = '{{ route("perangkat.export.excel", [$jenis->jenisID, $guruMapel->guru_mapelID]) }}?' + initialParams.toString();
        exportPdfBtn.href = '{{ route("perangkat.export.pdf", [$jenis->jenisID, $guruMapel->guru_mapelID]) }}?' + initialParams.toString();
    });
</script>

    <style>
        [id^="dropdown-"]:not(.hidden) {
            animation: fadeIn 0.2s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .overflow-x-auto {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }
        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        @media (max-width: 768px) {
            table {
                min-width: 768px;
            }
        }
    </style>
</x-app-layout>