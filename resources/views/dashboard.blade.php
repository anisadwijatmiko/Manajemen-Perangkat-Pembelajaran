<x-app-layout>
    <x-slot name="title">Beranda</x-slot>

    <x-slot name="sidebar">
        @include('layouts.sidebar')
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- GREETING CARD -->
            <div class="mb-6 animate-fade-in-down">
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl p-5 text-white shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-lg sm:text-xl font-bold">
                                @php
                                    $hour = now()->hour;
                                    if ($hour < 12) $greeting = 'Selamat Pagi';
                                    elseif ($hour < 15) $greeting = 'Selamat Siang';
                                    elseif ($hour < 19) $greeting = 'Selamat Sore';
                                    else $greeting = 'Selamat Malam';
                                @endphp
                                {{ $greeting }}, {{ Auth::user()->name }}! 👋
                            </h1>
                            <p class="mt-1 text-blue-100 text-xs sm:text-sm">Sistem Administrasi Pengarsipan Perangkat Pembelajaran</p>
                        </div>
                        <div class="hidden sm:block bg-white/10 rounded-full p-2">
                            <i class="fas fa-school text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTIK CARD (4 CARD) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.1s">
                    <div>
                        <p class="text-xs text-gray-400">TOTAL FILE</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-800">{{ number_format($totalFiles) }}</p>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-blue-50 flex items-center justify-center">
                        <i class="fas fa-file-alt text-blue-500 text-sm"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.2s">
                    <div>
                        <p class="text-xs text-gray-400">TOTAL GURU</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-800">{{ number_format($totalGuru) }}</p>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-green-50 flex items-center justify-center">
                        <i class="fas fa-users text-green-500 text-sm"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.3s">
                    <div>
                        <p class="text-xs text-gray-400">TOTAL MAPEL</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-800">{{ number_format($totalMapel) }}</p>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-purple-50 flex items-center justify-center">
                        <i class="fas fa-book text-purple-500 text-sm"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.4s">
                    <div>
                        <p class="text-xs text-gray-400">JENIS PERANGKAT</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-800">{{ number_format($totalJenis) }}</p>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-yellow-50 flex items-center justify-center">
                        <i class="fas fa-tags text-yellow-500 text-sm"></i>
                    </div>
                </div>
            </div>

            <!-- GRAFIK STATUS FILE & QUICK ACTION -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                
                <!-- GRAFIK STATUS FILE -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.5s">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-chart-pie mr-2 text-purple-500"></i> Status Verifikasi
                    </h3>
                    
                    @php
                        $totalStatus = $pendingReview + $needRevision + $approved;
                        $pendingPercent = $totalStatus > 0 ? round(($pendingReview / $totalStatus) * 100) : 0;
                        $needPercent = $totalStatus > 0 ? round(($needRevision / $totalStatus) * 100) : 0;
                        $approvedPercent = $totalStatus > 0 ? round(($approved / $totalStatus) * 100) : 0;
                    @endphp
                    
                    <div class="space-y-3">
                        <div class="group">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-600 group-hover:text-yellow-600 transition-colors">🟡 Menunggu</span>
                                <span class="font-semibold text-gray-800">{{ number_format($pendingReview) }} <span class="text-gray-400 text-xs">({{ $pendingPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                <div class="bg-yellow-500 h-2 rounded-full transition-all duration-700 ease-out hover:bg-yellow-600" style="width: {{ $pendingPercent }}%"></div>
                            </div>
                        </div>
                        <div class="group">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-600 group-hover:text-orange-600 transition-colors">🟠 Perbaikan</span>
                                <span class="font-semibold text-gray-800">{{ number_format($needRevision) }} <span class="text-gray-400 text-xs">({{ $needPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                <div class="bg-orange-500 h-2 rounded-full transition-all duration-700 ease-out hover:bg-orange-600" style="width: {{ $needPercent }}%"></div>
                            </div>
                        </div>
                        <div class="group">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-600 group-hover:text-green-600 transition-colors">🟢 Disetujui</span>
                                <span class="font-semibold text-gray-800">{{ number_format($approved) }} <span class="text-gray-400 text-xs">({{ $approvedPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                <div class="bg-green-500 h-2 rounded-full transition-all duration-700 ease-out hover:bg-green-600" style="width: {{ $approvedPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3 pt-2 border-t border-gray-100 text-center">
                        <span class="text-xs text-gray-500">Total: <strong class="text-gray-700">{{ number_format($totalStatus) }}</strong> file</span>
                    </div>
                </div>

                <!-- QUICK ACTION -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.6s">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-bolt mr-2 text-yellow-500"></i> Aksi Cepat
                    </h3>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('perangkat.create') }}" class="flex items-center justify-center gap-2 px-2 sm:px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-all duration-200 hover:scale-105">
                            <i class="fas fa-upload text-xs"></i> <span class="hidden sm:inline">Unggah</span><span class="sm:hidden">Upload</span>
                        </a>
                        <a href="{{ route('perangkat.index') }}" class="flex items-center justify-center gap-2 px-2 sm:px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition-all duration-200 hover:scale-105">
                            <i class="fas fa-folder-open text-xs"></i> <span class="hidden sm:inline">Semua File</span><span class="sm:hidden">File</span>
                        </a>
                        <a href="{{ route('perangkat.log.aktivitas') }}" class="flex items-center justify-center gap-2 px-2 sm:px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition-all duration-200 hover:scale-105">
                            <i class="fas fa-history text-xs"></i> <span class="hidden sm:inline">Log Aktivitas</span><span class="sm:hidden">Log</span>
                        </a>
                        <a href="{{ route('gurumapel.index') }}" class="flex items-center justify-center gap-2 px-2 sm:px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition-all duration-200 hover:scale-105">
                            <i class="fas fa-chalkboard-teacher text-xs"></i> <span class="hidden sm:inline">Guru Mapel</span><span class="sm:hidden">Guru</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- DUA KOLOM (FILE TERBARU & AKTIVITAS) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                
                <!-- FILE TERBARU -->
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.7s">
                    <div class="px-4 py-2 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-xs font-semibold text-gray-700">
                            <i class="fas fa-clock mr-1 text-blue-500"></i> File Terbaru
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        @forelse($recentFiles as $file)
                        <div class="px-4 py-2 hover:bg-blue-50 transition-all duration-200 flex items-center justify-between group">
                            <div class="flex items-center gap-2 min-w-0 flex-1">
                                <i class="fas fa-file-pdf text-red-400 text-xs group-hover:text-red-500 transition-colors"></i>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-medium text-gray-800 truncate group-hover:text-blue-600 transition-colors">{{ $file->nama_dokumen }}</p>
                                    <p class="text-xs text-gray-400">{{ $file->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <a href="{{ route('perangkat.download', $file->perangkatID) }}" class="text-gray-400 hover:text-blue-500 px-1 transition-all duration-200 hover:scale-110">
                                <i class="fas fa-download text-xs"></i>
                            </a>
                        </div>
                        @empty
                        <div class="px-4 py-6 text-center text-gray-400 text-xs">Belum ada file</div>
                        @endforelse
                    </div>
                    @if($recentFiles->count() > 0)
                    <div class="px-4 py-1 border-t border-gray-100 bg-gray-50 text-center">
                        <a href="{{ route('perangkat.index') }}" class="text-xs text-blue-500 hover:text-blue-600 hover:underline transition-all">Lihat semua →</a>
                    </div>
                    @endif
                </div>

                <!-- AKTIVITAS TERAKHIR -->
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.8s">
                    <div class="px-4 py-2 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-xs font-semibold text-gray-700">
                            <i class="fas fa-history mr-1 text-green-500"></i> Aktivitas Terakhir
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        @forelse($recentActivities as $log)
                        <div class="px-4 py-2 hover:bg-green-50 transition-all duration-200 group">
                            <div class="flex items-center gap-2">
                                <div class="h-6 w-6 rounded-full bg-gray-100 group-hover:bg-green-100 flex items-center justify-center flex-shrink-0 transition-all duration-200">
                                    <i class="fas {{ $log->aksi == 'UPLOAD' ? 'fa-upload text-green-500' : ($log->aksi == 'DOWNLOAD' ? 'fa-download text-blue-500' : 'fa-edit text-yellow-500') }} text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-gray-700 truncate group-hover:text-gray-900 transition-colors">
                                        <span class="font-medium">{{ $log->user_nama }}</span>
                                        <span class="text-gray-500">{{ $log->aksi == 'UPLOAD' ? 'upload' : ($log->aksi == 'DOWNLOAD' ? 'download' : 'edit') }}</span>
                                        <span class="font-medium">{{ Str::limit($log->target_nama ?? 'file', 20) }}</span>
                                    </p>
                                    <p class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="px-4 py-6 text-center text-gray-400 text-xs">Belum ada aktivitas</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-down {
            animation: fadeInDown 0.5s ease-out forwards;
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }
    </style>
</x-app-layout>