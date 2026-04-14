<aside id="sidebar" class="sidebar-fixed sidebar-collapse lg:sidebar-expanded w-64 bg-white border-r border-gray-200 flex flex-col">
    <!-- Logo & School Info -->
    <div class="p-5 border-b bg-gradient-to-r from-blue-800 to-blue-900">
        <div class="flex items-center justify-between mb-5">
    <div class="flex items-center gap-2.5 group">
        <!-- Simplified Icon -->
        <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-white/15 to-white/5 backdrop-blur-sm flex items-center justify-center shadow-md group-hover:shadow-lg transition-all duration-300 group-hover:scale-105 border border-white/20">
            <i class="fas fa-chalkboard-user text-blue-200 text-base group-hover:text-white transition-colors"></i>
        </div>
        
        <div class="leading-tight">
            <div class="flex items-baseline gap-1.5">
                <span class="text-white font-bold text-lg tracking-tight">Manajemen</span>
            </div>
            <p class="text-[9px] text-blue-300/80 tracking-wider mt-0.5 flex items-center gap-1">
                <i class="fas fa-graduation-cap text-[8px]"></i>
                Perangkat Pembelajaran
            </p>
        </div>
    </div>
    
    <button id="closeSidebar" class="lg:hidden text-white/60 hover:text-white bg-white/5 hover:bg-white/10 rounded-lg p-1.5 transition-all duration-200">
        <i class="fas fa-times text-xs"></i>
    </button>
</div>

        <!-- Admin Info & Dropdown -->
        <div class="user-dropdown relative mt-3">
            <div class="flex items-center justify-between pt-3 border-t border-blue-700 cursor-pointer" id="user-dropdown-trigger">
                <div class="flex items-center space-x-2">
                    <div class="relative">
                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center">
                            @auth
                                @if(Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}" class="h-full w-full rounded-full object-cover">
                                @else
                                    <span class="text-white font-bold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                @endif
                            @endauth
                        </div>
                        <span class="absolute -bottom-1 -right-1 h-2 w-2 rounded-full bg-green-500 border border-blue-800"></span>
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-semibold text-white truncate max-w-[100px]">{{ Auth::user()->name ?? 'Administrator' }}</p>
                        <p class="text-xs text-blue-200 truncate max-w-[100px]">{{ Auth::user()->email ?? 'admin@smk.sch.id' }}</p>
                    </div>
                </div>
                <i class="fas fa-chevron-down text-blue-300 text-xs"></i>
            </div>

            <div class="absolute left-0 right-0 mt-2 bg-white rounded-lg shadow-lg border border-gray-200 z-50 hidden" id="user-dropdown-menu">
                <div class="px-4 py-3 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-600">{{ Auth::user()->email }}</p>
                </div>
                <div class="py-1">
                    <button type="button" onclick="openProfilModal()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors text-left">
                        <i class="fas fa-user-circle mr-3 w-4 text-center text-gray-400"></i> Profil Saya
                    </button>
                    <button type="button" onclick="openPasswordModal()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors text-left">
                        <i class="fas fa-key mr-3 w-4 text-center text-gray-400"></i> Perbarui Kata Sandi
                    </button>
                    <hr class="my-1 border-gray-100">
                    <button type="button" onclick="openLogoutModal()" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                        <i class="fas fa-sign-out-alt mr-3 w-4 text-center"></i> Keluar dari Sistem
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Container -->
    <div class="flex-1 overflow-y-auto custom-scrollbar py-4">
        @php $userRole = Auth::user()->role; @endphp

        @if(in_array($userRole, ['super_admin', 'admin']))
            <div class="mb-6">
                <div class="px-5 mb-2"><h2 class="text-xs uppercase tracking-wide text-gray-500 font-semibold">MENU UTAMA</h2></div>
                <nav class="space-y-1 px-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-home mr-3 w-4 text-center {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400' }}"></i> Beranda
                    </a>
                </nav>
                <div class="px-5 mt-4 mb-2"><h3 class="text-xs font-medium text-gray-400 uppercase tracking-wider">MASTER DATA</h3></div>
                <nav class="space-y-1 px-3">
                    <a href="{{ route('jabatan.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('jabatan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-briefcase mr-3 w-4 text-center {{ request()->routeIs('jabatan.*') ? 'text-blue-500' : 'text-gray-400' }}"></i> Jabatan
                    </a>
                    <a href="{{ route('karyawan.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('karyawan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-users mr-3 w-4 text-center {{ request()->routeIs('karyawan.*') ? 'text-blue-500' : 'text-gray-400' }}"></i> Karyawan
                    </a>
                    <a href="{{ route('mapel.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('mapel.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-book mr-3 w-4 text-center {{ request()->routeIs('mapel.*') ? 'text-blue-500' : 'text-gray-400' }}"></i> Mata Pelajaran
                    </a>
                </nav>
                <div class="px-5 mt-4 mb-2"><h3 class="text-xs font-medium text-gray-400 uppercase tracking-wider">AKADEMIK</h3></div>
                <nav class="space-y-1 px-3">
                    <a href="{{ route('gurumapel.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('gurumapel.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-chalkboard-teacher mr-3 w-4 text-center {{ request()->routeIs('gurumapel.*') ? 'text-blue-500' : 'text-gray-400' }}"></i> Guru Mapel
                    </a>
                    <a href="{{ route('jenisperangkat.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('jenisperangkat.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-tags mr-3 w-4 text-center {{ request()->routeIs('jenisperangkat.*') ? 'text-blue-500' : 'text-gray-400' }}"></i> Jenis Perangkat
                    </a>
                    <a href="{{ route('perangkat.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('perangkat.*') && !request()->routeIs('perangkat.log.aktivitas') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-folder-open mr-3 w-4 text-center {{ request()->routeIs('perangkat.*') && !request()->routeIs('perangkat.log.aktivitas') ? 'text-blue-500' : 'text-gray-400' }}"></i> Perangkat Pembelajaran
                    </a>
                    <a href="{{ route('perangkat.log.aktivitas') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('perangkat.log.aktivitas') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-history mr-3 w-4 text-center {{ request()->routeIs('perangkat.log.aktivitas') ? 'text-blue-500' : 'text-gray-400' }}"></i> Log Aktivitas
                    </a>

                   <a href="{{ url('/favorit-saya') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('favorit-saya') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
    <i class="fas fa-star mr-3 w-4 text-center {{ request()->is('favorit-saya') ? 'text-yellow-500' : 'text-gray-400' }}"></i> 
    Favorit Saya
</a>
                </nav>
            </div>
        @elseif($userRole == 'karyawan')
    <div class="mb-6">
        <div class="px-5 mb-2"><h2 class="text-xs uppercase tracking-wide text-gray-500 font-semibold">MENU UTAMA</h2></div>
        <nav class="space-y-1 px-3">
            <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-home mr-3 w-4 text-center {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400' }}"></i> Beranda
            </a>
        </nav>
        <div class="px-5 mt-4 mb-2"><h3 class="text-xs font-medium text-gray-400 uppercase tracking-wider">PEMBELAJARAN</h3></div>
        <nav class="space-y-1 px-3">
            <a href="{{ route('gurumapel.mapel-saya') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('gurumapel.mapel-saya') || request()->routeIs('gurumapel.*') && request()->route()->getName() != 'gurumapel.mapel-saya' ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-book-open mr-3 w-4 text-center {{ request()->routeIs('gurumapel.mapel-saya') ? 'text-blue-500' : 'text-gray-400' }}"></i> Mapel Yang Saya Ajar
            </a>
            <a href="{{ route('perangkat.index') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('perangkat.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-folder-open mr-3 w-4 text-center {{ request()->routeIs('perangkat.*') ? 'text-blue-500' : 'text-gray-400' }}"></i> Perangkat Pembelajaran
            </a>
            <a href="{{ url('/favorit-saya') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('favorit-saya') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-star mr-3 w-4 text-center {{ request()->is('favorit-saya') ? 'text-yellow-500' : 'text-gray-400' }}"></i> 
                Favorit Saya
            </a>
        </nav>
    </div>
@endif
    </div>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-200 mt-auto">
        <div class="text-center"><p class="text-xs text-gray-500">© {{ date('Y') }} Manajemen Perangkat Pembelajaran</p></div>
    </div>

    <!-- MODAL EDIT PROFIL -->
    <div id="profilModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Perbarui Profil</h3>
                <button onclick="closeProfilModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeProfilModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition"><i class="fas fa-save mr-2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL UBAH PASSWORD (DENGAN TOGGLE PASSWORD) -->
    <div id="passwordModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Perbarui Kata Sandi</h3>
                <button onclick="closePasswordModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" action="{{ route('profile.update.password') }}">
                @csrf @method('PATCH')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi Lama</label>
                    <div class="relative">
                        <input type="password" name="current_password" id="current_password"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               placeholder="Masukkan password saat ini">
                        <button type="button" onclick="togglePassword('current_password')" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye-slash" id="eye_current_password"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi Baru</label>
                    <div class="relative">
                        <input type="password" name="password" id="new_password"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               placeholder="Minimal 8 karakter">
                        <button type="button" onclick="togglePassword('new_password')" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye-slash" id="eye_new_password"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirm_password"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               placeholder="Ulangi password baru">
                        <button type="button" onclick="togglePassword('confirm_password')" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye-slash" id="eye_confirm_password"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closePasswordModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition"><i class="fas fa-save mr-2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT -->
    <div id="logoutModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-sm w-full p-6">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4"><i class="fas fa-sign-out-alt text-red-600 text-xl"></i></div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Konfirmasi Keluar</h3>
                <p class="text-sm text-gray-500 mb-6">Apakah Anda yakin ingin keluar dari sistem?</p>
                <div class="flex justify-center gap-3">
                    <button onclick="closeLogoutModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Batal</button>
                    <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">Ya, Keluar</button></form>
                </div>
            </div>
        </div>
    </div>
</aside>

<script>
    // ========== FUNGSI MODAL ==========
    function openProfilModal() { 
        document.getElementById('profilModal').classList.remove('hidden'); 
        document.getElementById('user-dropdown-menu').classList.add('hidden'); 
    }
    function closeProfilModal() { 
        document.getElementById('profilModal').classList.add('hidden'); 
    }
    
    function openPasswordModal() { 
        document.getElementById('passwordModal').classList.remove('hidden'); 
        document.getElementById('user-dropdown-menu').classList.add('hidden'); 
    }
    function closePasswordModal() { 
        document.getElementById('passwordModal').classList.add('hidden'); 
    }
    
    function openLogoutModal() { 
        document.getElementById('logoutModal').classList.remove('hidden'); 
        document.getElementById('user-dropdown-menu').classList.add('hidden'); 
    }
    function closeLogoutModal() { 
        document.getElementById('logoutModal').classList.add('hidden'); 
    }
    
    // ========== TOGGLE PASSWORD ==========
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(`eye_${inputId}`);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }
    
    // ========== TUTUP MODAL Klik ESC & Background ==========
    document.addEventListener('keydown', function(e) { 
        if (e.key === 'Escape') { 
            closeProfilModal(); 
            closePasswordModal(); 
            closeLogoutModal(); 
        } 
    });
    
    document.getElementById('profilModal')?.addEventListener('click', function(e) { 
        if (e.target === this) closeProfilModal(); 
    });
    document.getElementById('passwordModal')?.addEventListener('click', function(e) { 
        if (e.target === this) closePasswordModal(); 
    });
    document.getElementById('logoutModal')?.addEventListener('click', function(e) { 
        if (e.target === this) closeLogoutModal(); 
    });
</script>