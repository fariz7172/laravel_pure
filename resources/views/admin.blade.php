<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Admin Panel</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Konfigurasi Tailwind untuk Aturan Warna 60/30/10 -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FFFFFF',    // 60% - Warna dominan (Background kartu, topbar, teks di atas biru/merah)
                        secondary: '#3852B4',  // 30% - Warna pendukung (Sidebar, tombol utama, ikon aktif)
                        accent: '#CE2626',     // 10% - Warna aksen (Notifikasi, badge penting, aksi bahaya/logout)
                        background: '#F3F4F6'  // Abu-abu terang untuk memisahkan area putih (primary)
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js untuk state management sederhana (misal: menu di mobile) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- FontAwesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-background font-sans antialiased text-gray-900" x-data="{ sidebarOpen: false }">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- ============================================== -->
        <!-- MOBILE SIDEBAR OVERLAY                         -->
        <!-- ============================================== -->
        <div x-show="sidebarOpen" 
             x-transition.opacity 
             class="fixed inset-0 z-20 bg-gray-900 bg-opacity-50 lg:hidden"
             @click="sidebarOpen = false"
             style="display: none;"></div>

        <!-- ============================================== -->
        <!-- SIDEBAR (30% Warna #3852B4)                    -->
        <!-- ============================================== -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed inset-y-0 left-0 z-30 w-64 bg-secondary text-primary transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 lg:inset-0 shadow-2xl flex flex-col">
            
            <!-- Logo area -->
            <div class="flex items-center justify-center h-[72px] border-b border-primary/20 bg-secondary/90 shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fas fa-hotel text-2xl"></i>
                    <span class="text-xl font-bold tracking-wider">Visitor PANEL</span>
                </div>
            </div>
            
            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ url('/admin') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium' }}">
                    <i class="fas fa-chart-pie w-5 text-lg"></i>
                    <span class="mx-3">Dashboard</span>
                </a>
                
                <!-- Master Data Dropdown -->
                <div x-data="{ open: {{ request()->is('admin/companies*') || request()->is('admin/departments*') || request()->is('admin/branches*') || request()->is('admin/user_profiles*') || request()->is('admin/visitor_cards*') || request()->is('admin/purposes*') || request()->routeIs('blacklists.*') ? 'true' : 'false' }} }" class="mt-2">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/companies*') || request()->is('admin/departments*') || request()->is('admin/branches*') || request()->is('admin/user_profiles*') || request()->is('admin/visitor_cards*') || request()->is('admin/purposes*') || request()->routeIs('blacklists.*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium' }}">
                        <div class="flex items-center">
                            <i class="fas fa-database w-5 text-lg"></i>
                            <span class="mx-3">Master Data</span>
                        </div>
                        <i class="fas fa-chevron-down text-sm transition-transform duration-200" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-1 pl-4 pr-2 space-y-1">
                        <a href="{{ route('companies.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->is('admin/companies*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-building w-5 text-sm"></i>
                            <span class="mx-3">Master Perusahaan</span>
                        </a>
                        <a href="{{ route('departments.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->is('admin/departments*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-sitemap w-5 text-sm"></i>
                            <span class="mx-3">Master Departemen</span>
                        </a>
                        <a href="{{ route('branches.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->is('admin/branches*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-code-branch w-5 text-sm"></i>
                            <span class="mx-3">Master Branch</span>
                        </a>
                        <a href="{{ route('user_profiles.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->is('admin/user_profiles*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-users w-5 text-sm"></i>
                            <span class="mx-3">Master User Access</span>
                        </a>
                        <a href="{{ route('visitor_cards.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->is('admin/visitor_cards*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-id-card w-5 text-sm"></i>
                            <span class="mx-3">Master Kartu</span>
                        </a>
                        <a href="{{ route('purposes.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->is('admin/purposes*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-bullseye w-5 text-sm"></i>
                            <span class="mx-3">Master Tujuan</span>
                        </a>
                        <a href="{{ route('blacklists.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('blacklists.*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-user-shield w-5 text-sm"></i>
                            <span class="mx-3">Daftar Blacklist</span>
                        </a>
                    </div>
                </div>

                <!-- Pemisah -->
                <div class="my-4 border-t border-primary/20"></div>
                
                <!-- Tamu Aktif (Check-Out) -->
                <a href="{{ route('visits.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('visits.index') || request()->routeIs('visits.history') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium' }}">
                    <i class="fas fa-clipboard-check w-5 text-lg"></i>
                    <span class="mx-3">Tamu Aktif & Histori</span>
                </a>
                

                
                <!-- Manajemen API -->
                <a href="{{ route('apis.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('apis.*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium' }}">
                    <i class="fas fa-server w-5 text-lg"></i>
                    <span class="mx-3">Manajemen API</span>
                </a>

                <!-- Device System Dropdown -->
                <div x-data="{ open: {{ request()->routeIs('device_gates.*') || request()->routeIs('device_groups.*') ? 'true' : 'false' }} }" class="mt-2">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('device_gates.*') || request()->routeIs('device_groups.*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium' }}">
                        <div class="flex items-center">
                            <i class="fas fa-cogs w-5 text-lg"></i>
                            <span class="mx-3">Device System</span>
                        </div>
                        <i class="fas fa-chevron-down text-sm transition-transform duration-200" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-1 pl-4 pr-2 space-y-1">
                        <a href="{{ route('device_gates.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('device_gates.*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-door-open w-5 text-sm"></i>
                            <span class="mx-3">Device Gate</span>
                        </a>
                        <a href="{{ route('device_groups.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('device_groups.*') ? 'text-secondary bg-primary shadow-sm font-semibold' : 'text-primary/80 hover:text-primary hover:bg-primary/10 font-medium text-sm' }}">
                            <i class="fas fa-layer-group w-5 text-sm"></i>
                            <span class="mx-3">Device Group</span>
                        </a>
                    </div>
                </div>
                
                <!-- Check-In Tamu (Highlight Khusus) -->
                <a href="{{ route('visits.create') }}" class="flex items-center px-4 py-3 mt-2 rounded-xl transition-all duration-200 shadow-md {{ request()->routeIs('visits.create') ? 'bg-accent text-white font-bold border-2 border-primary/50' : 'bg-primary text-secondary hover:bg-blue-50 font-bold' }}">
                    <i class="fas fa-sign-in-alt w-5 text-lg"></i>
                    <span class="mx-3">Check-In Tamu</span>
                </a>
            </nav>

            <!-- 10% Warna Aksen #CE2626 (Logout / Action Penting) -->
            <div class="p-4 border-t border-primary/20">
                <button class="w-full flex items-center justify-center px-4 py-3 bg-accent hover:bg-red-700 text-primary rounded-xl transition-colors shadow-lg font-medium group">
                    <i class="fas fa-sign-out-alt mr-2 group-hover:-translate-x-1 transition-transform"></i>
                    Log Out
                </button>
            </div>
        </aside>

        <!-- ============================================== -->
        <!-- MAIN CONTENT AREA                              -->
        <!-- ============================================== -->
        <div class="flex flex-col flex-1 overflow-hidden">
            
            <!-- Topbar (60% Area dengan Background Putih) -->
            <header class="flex items-center justify-between h-[72px] px-6 bg-primary border-b border-gray-200 shadow-sm z-10">
                
                <div class="flex items-center gap-4">
                    <!-- Tombol Hamburger Mobile (Terlihat di Tablet/HP) -->
                    <button @click="sidebarOpen = true" class="text-secondary focus:outline-none lg:hidden hover:bg-gray-100 p-2 rounded-lg transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Search Bar (Tersembunyi di Mobile kecil) -->
                    <div class="hidden sm:flex items-center bg-gray-100 rounded-full px-4 py-2 w-64 lg:w-96 focus-within:ring-2 focus-within:ring-secondary/50 transition-all">
                        <i class="fas fa-search text-gray-400"></i>
                        <input type="text" placeholder="Search anything..." class="bg-transparent border-none focus:ring-0 ml-3 w-full text-sm outline-none text-gray-700 placeholder-gray-400">
                    </div>
                </div>
                
                <!-- Right Side (Notifications & Profile) -->
                <div class="flex items-center space-x-5">
                    
                    <!-- Ikon Notifikasi dengan Aksen Merah (10%) -->
                    <button class="relative text-gray-400 hover:text-secondary transition-colors p-2 rounded-full hover:bg-gray-50">
                        <i class="fas fa-bell text-xl"></i>
                        <!-- Badge Aksen Merah #CE2626 -->
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-accent rounded-full border-2 border-primary animate-pulse"></span>
                    </button>
                    
                    <!-- Pemisah -->
                    <div class="w-px h-8 bg-gray-200 hidden md:block"></div>
                    
                    <!-- Profil Pengguna -->
                    <button class="flex items-center space-x-3 focus:outline-none rounded-full md:p-1 md:hover:bg-gray-50 transition-colors">
                        <img src="https://ui-avatars.com/api/?name=Admin+User&background=3852B4&color=fff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full border-2 border-primary shadow-sm object-cover">
                        <div class="hidden md:flex flex-col items-start">
                            <span class="text-sm font-semibold text-gray-800 leading-tight">Admin User</span>
                            <span class="text-xs text-gray-500 font-medium">Superadmin</span>
                        </div>
                        <i class="fas fa-chevron-down text-xs text-gray-400 hidden md:block ml-1"></i>
                    </button>
                </div>
            </header>

            <!-- Main Scrollable Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-background p-4 lg:p-8">
                
                @yield('content')
                
                <!-- Footer -->
                <footer class="mt-8 text-center text-sm text-gray-500">
                    &copy; 2026 Visitor Admin Panel. All rights reserved.
                </footer>

            </main>
        </div>
    </div>
    @yield('scripts')
</body>
</html>
