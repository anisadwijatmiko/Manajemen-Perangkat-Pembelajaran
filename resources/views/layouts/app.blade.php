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
    
    <!-- Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />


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

        /* Select2 Custom Styles */
        .select2-container--default .select2-selection--single {
            height: 48px;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            background-color: #fff;
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px;
            right: 8px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 48px;
            padding-left: 44px;
            color: #6b7280;
        }

        .select2-dropdown {
            border-color: #e5e7eb;
            border-radius: 0.5rem;
        }

        .select2-results__option {
            padding: 8px 12px;
        }

        .select2-results__option--highlighted {
            background-color: #3b82f6;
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
        <!-- SIDEBAR - Include -->
        @include('layouts.sidebar')
        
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
                                        {{ $pageTitle ?? 'Beranda' }}
                                    </h1>
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <i class="far fa-calendar mr-1.5 text-blue-500"></i>
                                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Header Actions -->
                        <div class="flex items-center space-x-2">
                            <!-- Quick Add Dropdown -->
                            <div class="relative">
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
            
            <!-- Main Content Area -->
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

<!-- jQuery & Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<!-- All Scripts -->
<script>
    // Select2 Init
    $(document).ready(function() {
        $('.select2-custom').each(function() {
            var $select = $(this);
            var placeholder = $select.find('option:first').text();
            var searchable = $select.data('searchable') !== false;
            
            $select.select2({
                placeholder: placeholder,
                allowClear: true,
                width: '100%',
                dropdownParent: $select.parent(),
                language: {
                    noResults: function() {
                        return 'Data tidak ditemukan';
                    }
                },
                matcher: function(params, data) {
                    if (!searchable) return data;
                    if (!params.term) return data;
                    
                    var searchTerm = params.term.toLowerCase();
                    var text = data.text.toLowerCase();
                    
                    if (text.indexOf(searchTerm) !== -1) {
                        return data;
                    }
                    return null;
                }
            });
        });
    });

    // DOM Ready Function
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile Sidebar Toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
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
                sidebar.classList.remove('sidebar-collapse');
                sidebar.classList.add('sidebar-expanded');
                mobileOverlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                sidebar.classList.add('sidebar-collapse');
                sidebar.classList.remove('sidebar-expanded');
                mobileOverlay.classList.remove('active');
            }
            
            if (userDropdownMenu) userDropdownMenu.classList.add('hidden');
            if (quickAddDropdown) quickAddDropdown.classList.add('hidden');
        }
        
        window.addEventListener('resize', handleResize);
        handleResize();
        
        // Close sidebar on menu click (mobile)
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    toggleSidebar();
                }
            });
        });
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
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

<!-- Global Splash Screen Overlay -->
@include('components.global-loader')
</body>
</html>