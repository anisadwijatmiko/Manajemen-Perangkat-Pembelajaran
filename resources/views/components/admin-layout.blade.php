<!-- resources/views/components/admin-layout.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Administrasi">
    <title>{{ $title ?? ' Administrasi Sekolah' }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{ $styles ?? '' }}
    
    <style>
        :root {
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
            --accent-blue: #60a5fa;
        }
        
        * {
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }
        
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Active Menu Indicator */
        .menu-item-active {
            position: relative;
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0.1) 100%);
        }
        
        .menu-item-active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: #3b82f6;
            border-radius: 0 2px 2px 0;
        }
        
        /* Fix sidebar position and height */
        .sidebar-fixed {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 40;
            height: 100vh;
            overflow-y: auto;
        }
        
        .main-content {
            margin-left: 0;
            width: 100%;
        }
        
        @media (min-width: 1024px) {
            .main-content {
                margin-left: 16rem; /* 64 * 0.25 = 16rem */
            }
        }
        
        /* Mobile Responsive */
        @media (max-width: 1023px) {
            .sidebar-collapse {
                transform: translateX(-100%);
            }
            
            .sidebar-expanded {
                transform: translateX(0);
            }
            
            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 30;
            }
            
            .mobile-overlay.active {
                display: block;
            }
            
            .sidebar-fixed {
                width: 16rem;
            }
        }
        
        /* Tablet Responsive */
        @media (min-width: 768px) and (max-width: 1023px) {
            .sidebar-fixed {
                width: 18rem;
            }
        }
        
        /* Ensure content doesn't overflow on mobile */
        @media (max-width: 767px) {
            .main-content {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            
            header, footer {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
        
        /* Print Optimization */
        @media print {
            .no-print {
                display: none !important;
            }
        }
        
        /* Smooth transitions */
        .transition-all-200 {
            transition: all 0.2s ease;
        }
        
        /* Ensure content area takes full height */
        .min-h-screen {
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Mobile Menu Toggle -->
    <button id="mobileMenuToggle" class="lg:hidden fixed top-4 left-4 z-50 p-2.5 bg-blue-600 text-white rounded-lg shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
        <i class="fas fa-bars text-sm"></i>
    </button>
    
    <!-- Mobile Overlay -->
    <div id="mobileOverlay" class="mobile-overlay"></div>
    
    <div class="flex">
        <!-- SIDEBAR - Fixed Position -->
        <aside id="sidebar" class="sidebar-fixed sidebar-collapse lg:sidebar-expanded w-64 bg-white border-r border-gray-200 shadow-xl flex flex-col">
            <!-- Logo & School Info -->
            <div class="p-5 border-b bg-gradient-to-r from-blue-800 to-blue-900">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3 flex-1">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-white p-1">
                                <!-- <img src="{{ asset('image/logo.png') }}" 
                                     alt="Logo SMK Informatika Utama"
                                     class="h-full w-full object-contain rounded-full"
                                     onerror="this.src='https://ui-avatars.com/api/?name=SMK&background=3b82f6&color=fff&bold=true'"> -->
                            </div>
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <h1 class="text-sm font-bold text-white truncate">Sistem Administrasi</h1>
                            <p class="text-xs text-blue-200 truncate"></p>
                        </div>
                    </div>
                    
                    <!-- Close Button for Mobile -->
                    <button id="closeSidebar" class="lg:hidden text-white hover:text-blue-200 focus:outline-none">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>

                <!-- Admin Info - SIMPLIFIED VERSION -->
                <div class="user-dropdown relative mt-3">
                    <div class="flex items-center justify-between pt-3 border-t border-blue-700 cursor-pointer" 
                         id="user-dropdown-trigger">
                        <div class="flex items-center space-x-2">
                            <div class="relative">
                                <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center">
                                    @auth
                                        @if(Auth::user()->avatar)
                                            <img src="{{ Auth::user()->avatar }}" 
                                                 alt="{{ Auth::user()->name }}" 
                                                 class="h-full w-full rounded-full object-cover">
                                        @else
                                            <span class="text-white font-bold text-xs">
                                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                            </span>
                                        @endif
                                    @else
                                        <i class="fas fa-user text-white text-xs"></i>
                                    @endauth
                                </div>
                                <span class="absolute -bottom-1 -right-1 h-2 w-2 rounded-full bg-green-500 border border-blue-800"></span>
                            </div>
                            <div class="text-left">
                                <p class="text-xs font-semibold text-white truncate max-w-[100px]">
                                    {{ Auth::user()->name ?? 'Administrator' }}
                                </p>
                                <p class="text-xs text-blue-200 truncate max-w-[100px]">
                                    {{ Auth::user()->email ?? 'admin@smk.sch.id' }}
                                </p>
                            </div>
                        </div>
                        <i class="fas fa-chevron-down text-blue-300 text-xs"></i>
                    </div>

                    <!-- Dropdown Menu - ONLY LOGOUT (Profile settings moved to sidebar menu) -->
                    <div class="absolute left-0 right-0 mt-2 bg-white rounded-lg shadow-lg border border-gray-200 z-50 hidden" 
                         id="user-dropdown-menu">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-600">{{ Auth::user()->email }}</p>
                        </div>
                        
                        <div class="py-1">
                            <!-- ONLY LOGOUT in dropdown -->
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                    <i class="fas fa-sign-out-alt mr-3 w-4 text-center"></i>
                                    Keluar dari Sistem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Container - Scrollable -->
            <div class="flex-1 overflow-y-auto custom-scrollbar py-4">
                <!-- Main Menu Section -->
                <div class="mb-6">
                    <div class="px-5 mb-2">
                        <h2 class="text-xs uppercase tracking-wide text-gray-500 font-semibold">
                            MENU UTAMA
                        </h2>
                    </div>
                    
                    <nav class="space-y-1 px-3">
                        <!-- Dashboard (SEMUA ROLE) -->
                        <a href="{{ route('dashboard') }}" 
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                                {{ request()->routeIs('dashboard') ? 'menu-item-active text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                            <i class="fas fa-home mr-3 {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                            Dashboard
                        </a>

                        @php
                            $userRole = Auth::user()->role;
                        @endphp

                        {{-- MENU UNTUK SUPER ADMIN & ADMIN --}}
                        @if(in_array($userRole, ['super_admin', 'admin']))
                            <!-- Data Jabatan -->
                            <a href="{{ route('jabatan.index') }}" 
                            class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                                    {{ request()->routeIs('jabatan.*') ? 'menu-item-active text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                                <i class="fas fa-briefcase mr-3 {{ request()->routeIs('jabatan.*') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                Jabatan
                            </a>

                            <!-- Data Karyawan -->
                            <a href="{{ route('karyawan.index') }}" 
                            class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                                    {{ request()->routeIs('karyawan.*') ? 'menu-item-active text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                                <i class="fas fa-users mr-3 {{ request()->routeIs('karyawan.*') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                Karyawan
                            </a>

                            <!-- Data Mapel -->
                            <a href="{{ route('mapel.index') }}" 
                            class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                                    {{ request()->routeIs('mapel.*') ? 'menu-item-active text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                                <i class="fas fa-book mr-3 {{ request()->routeIs('mapel.*') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                Mapel
                            </a>

                            <!-- Data Guru Mapel -->
                            <a href="{{ route('gurumapel.index') }}" 
                            class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                                    {{ request()->routeIs('gurumapel.*') ? 'menu-item-active text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                                <i class="fas fa-chalkboard-teacher mr-3 {{ request()->routeIs('gurumapel.*') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                Guru Mapel
                            </a>

                            <!-- Data Jenis Perangkat -->
                            <a href="{{ route('jenisperangkat.index') }}" 
                            class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                                    {{ request()->routeIs('jenisperangkat.*') ? 'menu-item-active text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                                <i class="fas fa-folder mr-3 {{ request()->routeIs('jenisperangkat.*') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                Jenis Perangkat
                            </a>
                        @endif

{{-- PERANGKAT PEMBELAJARAN - UPLOAD LANGSUNG --}}
<div x-data="{ openPerangkat: {{ request()->routeIs('perangkat.*') ? 'true' : 'false' }} }" class="mb-2">
    <button @click="openPerangkat = !openPerangkat" 
            class="w-full flex items-center justify-between px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                   {{ request()->routeIs('perangkat.*') ? 'menu-item-active text-blue-700 bg-blue-50' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
        <div class="flex items-center">
            <i class="fas fa-file-alt mr-3 {{ request()->routeIs('perangkat.*') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
            <span>Perangkat Pembelajaran</span>
        </div>
        <i class="fas fa-chevron-right text-xs transition-transform duration-200" 
           :class="openPerangkat ? 'rotate-90' : ''"></i>
    </button>
    
    {{-- SUB MENU SEDERHANA --}}
    <div x-show="openPerangkat" x-collapse class="ml-4 mt-1 space-y-1">
        {{-- SEMUA PERANGKAT (tabel) --}}
        <a href="{{ route('perangkat.index') }}" 
           class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors
                  {{ request()->routeIs('perangkat.index') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
            <i class="fas fa-list mr-3 w-4 text-center text-xs"></i>
            Daftar Perangkat
        </a>
        
        <div class="border-t border-gray-200 my-2"></div>
        <p class="text-xs text-gray-500 px-3 mb-1">TAMBAH PERANGKAT:</p>
        
        {{-- UPLOAD BARU (SATU MENU AJA) --}}
        <a href="{{ route('perangkat.create') }}" 
           class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors
                  {{ request()->routeIs('perangkat.create') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
            <i class="fas fa-plus-circle mr-3 w-4 text-center text-xs text-green-500"></i>
            Upload Perangkat Baru
        </a>
    </div>

                        {{-- MENU KHUSUS SUPER ADMIN --}}
                        @if($userRole == 'super_admin')
                    
                        
                        <a href="#" 
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                            <i class="fas fa-chart-bar mr-3 text-gray-400 w-4 text-center"></i>
                            Laporan
                        </a>
                        @endif
                    </nav>
                </div>

                <!-- Di bagian Settings Menu Section -->
                <div class="mb-6">
                    <div class="px-5 mb-2">
                        <h2 class="text-xs uppercase tracking-wide text-gray-500 font-semibold">
                            PENGATURAN
                        </h2>
                    </div>
                    
                    <nav class="space-y-1 px-3">
                        <!-- Combined Profile Settings dengan indikator aktif -->
                        @php
                            $isProfileActive = request()->routeIs('profile.*') || 
                                            request()->is('profile*') || 
                                            request()->is('password*');
                        @endphp
                        
                        <div x-data="{ open: {{ $isProfileActive ? 'true' : 'false' }} }" class="relative">
                            <button @click="open = !open" 
                                    class="w-full flex items-center justify-between px-3 py-2.5 text-sm font-medium rounded-lg transition-colors
                                        {{ $isProfileActive ? 'menu-item-active text-blue-700 bg-blue-50' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                                <div class="flex items-center">
                                    <i class="fas fa-user-cog mr-3 {{ $isProfileActive ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                    <span>Pengaturan Akun</span>
                                </div>
                                <i class="fas fa-chevron-right text-xs {{ $isProfileActive ? 'text-blue-500' : 'text-gray-400' }} transition-transform duration-200" 
                                :class="open ? 'rotate-90' : ''"></i>
                            </button>
                            
                            <!-- Submenu -->
                            <div x-show="open" x-collapse class="ml-4 mt-1 space-y-1">
                                <a href="{{ route('profile.edit') }}" 
                                class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors
                                        {{ request()->routeIs('profile.edit') || request()->is('profile') ? 
                                            'bg-blue-50 text-blue-700' : 
                                            'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                                    <i class="fas fa-user-circle mr-3 {{ request()->routeIs('profile.edit') || request()->is('profile') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                    Profil Saya
                                </a>
                                
                                <a href="{{ route('profile.password') }}" 
                                class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors
                                        {{ request()->routeIs('profile.password') || request()->is('profile/password*') || request()->is('password*') ? 
                                            'bg-blue-50 text-blue-700' : 
                                            'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                                    <i class="fas fa-key mr-3 {{ request()->routeIs('profile.password') || request()->is('profile/password*') || request()->is('password*') ? 'text-blue-500' : 'text-gray-400' }} w-4 text-center"></i>
                                    Ubah Password
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>

            <!-- Footer - REMOVED LOGOUT BUTTON (now only in dropdown) -->
            <div class="p-4 border-t border-gray-200 mt-auto">
                <!-- Version Info Only -->
                <div class="text-center">
                    <p class="text-xs text-gray-500">
                        © {{ date('Y') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        v1.0.0
                    </p>
                </div>
            </div>
        </aside>
        
        <!-- MAIN CONTENT - Scrollable -->
        <div class="main-content flex-1 min-h-screen flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow border-b border-gray-200 sticky top-0 z-30">
                <div class="py-3 px-4 md:px-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            @if(isset($header))
                                {{ $header }}
                            @else
                                <!-- Default Header -->
                                <div class="space-y-1">
                                    <h1 class="text-lg md:text-xl font-bold text-gray-900 truncate">
                                        {{ $pageTitle ?? 'Dashboard' }}
                                    </h1>
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <i class="far fa-calendar mr-1.5 text-blue-500"></i>
                                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Header Actions - RESTORED QUICK ADD -->
                        <div class="flex items-center space-x-2">
                            <!-- Quick Add -->
                            <div class="relative">

                                <!-- Quick Add Dropdown -->
                                <div id="quickAddDropdown" 
                                     class="absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50 hidden">
                                    <div class="py-1">
                                        <a href="{{ route('karyawan.create') }}" 
                                           class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 transition-colors">
                                            <i class="fas fa-user-plus mr-2 text-blue-500 w-4 text-center"></i>
                                            Tambah Karyawan
                                        </a>
                                        <a href="{{ route('jabatan.create') }}" 
                                           class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 transition-colors">
                                            <i class="fas fa-briefcase mr-2 text-blue-500 w-4 text-center"></i>
                                            Tambah Jabatan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Area - Scrollable -->
            <main class="flex-1 p-4 md:p-6 overflow-auto bg-gray-50">
                <!-- Alerts Container -->
                <div class="max-w-7xl mx-auto space-y-4">
                    @if(session('success'))
                    <div class="p-3 bg-green-50 border border-green-200 rounded-lg animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2.5"></i>
                            <p class="text-sm text-green-800 flex-1">{{ session('success') }}</p>
                            <button onclick="this.parentElement.parentElement.remove()" class="text-green-600 hover:text-green-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @endif
                    
                    @if(session('error'))
                    <div class="p-3 bg-red-50 border border-red-200 rounded-lg animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2.5"></i>
                            <p class="text-sm text-red-800 flex-1">{{ session('error') }}</p>
                            <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
                
                <!-- Page Content -->
                <div class="max-w-7xl mx-auto mt-4">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
    
    <!-- AlpineJS for submenu -->
    <script src="//unpkg.com/alpinejs" defer></script>
    
    {{ $scripts ?? '' }}
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Sidebar Toggle
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const closeSidebar = document.getElementById('closeSidebar');
            const sidebar = document.getElementById('sidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');
            
            function toggleSidebar() {
                const isExpanded = sidebar.classList.contains('sidebar-expanded');
                sidebar.classList.toggle('sidebar-collapse');
                sidebar.classList.toggle('sidebar-expanded');
                mobileOverlay.classList.toggle('active');
                document.body.style.overflow = isExpanded ? '' : 'hidden';
            }
            
            if (mobileMenuToggle) mobileMenuToggle.addEventListener('click', toggleSidebar);
            if (closeSidebar) closeSidebar.addEventListener('click', toggleSidebar);
            if (mobileOverlay) mobileOverlay.addEventListener('click', toggleSidebar);
            
            // Close sidebar on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && window.innerWidth < 1024) {
                    if (sidebar.classList.contains('sidebar-expanded')) {
                        toggleSidebar();
                    }
                }
            });
            
            // User Dropdown
            const userDropdownTrigger = document.getElementById('user-dropdown-trigger');
            const userDropdownMenu = document.getElementById('user-dropdown-menu');
            
            if (userDropdownTrigger && userDropdownMenu) {
                userDropdownTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdownMenu.classList.toggle('hidden');
                });
                
                document.addEventListener('click', function(e) {
                    if (!userDropdownTrigger.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                        userDropdownMenu.classList.add('hidden');
                    }
                });
            }
            
            // Quick Add Dropdown
            const quickAddToggle = document.getElementById('quickAddToggle');
            const quickAddDropdown = document.getElementById('quickAddDropdown');
            
            if (quickAddToggle && quickAddDropdown) {
                quickAddToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    quickAddDropdown.classList.toggle('hidden');
                });
                
                document.addEventListener('click', function(e) {
                    if (!quickAddToggle.contains(e.target) && !quickAddDropdown.contains(e.target)) {
                        quickAddDropdown.classList.add('hidden');
                    }
                });
            }
            
            // Responsive adjustments
            function handleResize() {
                if (window.innerWidth >= 1024) {
                    // Desktop: ensure sidebar is visible and overlay hidden
                    sidebar.classList.remove('sidebar-collapse');
                    sidebar.classList.add('sidebar-expanded');
                    mobileOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                } else {
                    // Mobile: ensure sidebar is collapsed by default
                    sidebar.classList.add('sidebar-collapse');
                    sidebar.classList.remove('sidebar-expanded');
                    mobileOverlay.classList.remove('active');
                }
                
                // Close dropdowns on resize
                if (userDropdownMenu) userDropdownMenu.classList.add('hidden');
                if (quickAddDropdown) quickAddDropdown.classList.add('hidden');
            }
            
            window.addEventListener('resize', handleResize);
            handleResize(); // Initial call
            
            // Close sidebar on menu click (mobile)
            document.querySelectorAll('nav a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        toggleSidebar();
                    }
                });
            });
            
            // Smooth scroll to top for new pages
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Global utility functions
        window.showAlert = function(message, type = 'success') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `fixed top-4 right-4 z-50 p-3 rounded-lg shadow max-w-md animate-fade-in ${
                type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' :
                type === 'error' ? 'bg-red-50 border border-red-200 text-red-800' :
                'bg-blue-50 border border-blue-200 text-blue-800'
            }`;
            
            alertDiv.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${
                        type === 'success' ? 'fa-check-circle' :
                        type === 'error' ? 'fa-exclamation-circle' :
                        'fa-info-circle'
                    } mr-2 flex-shrink-0"></i>
                    <p class="text-sm flex-1">${message}</p>
                    <button onclick="this.parentElement.parentElement.remove()" 
                            class="ml-3 text-gray-400 hover:text-gray-600 flex-shrink-0">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.style.opacity = '0';
                alertDiv.style.transform = 'translateX(100%)';
                setTimeout(() => alertDiv.remove(), 300);
            }, 3000);
        };
        
        // Add fade-in animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fade-in {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in {
                animation: fade-in 0.3s ease-out;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>