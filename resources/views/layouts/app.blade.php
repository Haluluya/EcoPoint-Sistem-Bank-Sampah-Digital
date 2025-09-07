<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="EcoPoint - Sistem Bank Sampah Digital Modern untuk Lingkungan yang Lebih Bersih">
    <meta name="theme-color" content="#059669">
    <title>@yield('title', 'EcoPoint - Sistem Bank Sampah Digital')</title>
    
    <!-- Modern Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Modern Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    @stack('head')
</head>
<body class="font-sans antialiased bg-slate-50" x-data="{ showMobileMenu: false, showUserDropdown: false }">
    <!-- Modern Background -->
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-green-50/30">
        
        <!-- Modern Navigation -->
        <nav class="bg-white/80 backdrop-blur-xl border-b border-slate-200/60 sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    
                    <!-- Modern Logo -->
                    <div class="flex items-center flex-shrink-0">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                            <div class="relative p-2 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-lg group-hover:shadow-xl transition-all duration-300">
                                <i class="ph ph-recycle text-white text-xl group-hover:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div>
                                <span class="text-xl font-bold text-slate-800 tracking-tight">EcoPoint</span>
                                <div class="text-xs text-slate-500 font-medium">Bank Sampah Digital</div>
                            </div>
                        </a>
                    </div>

                    <!-- Desktop Navigation Links -->
                    <div class="hidden md:flex flex-1 justify-center">
                        <div class="flex items-center space-x-2">
                            @auth
                                @if(auth()->user()->role === 'nasabah')
                                    <a href="{{ route('transactions.index') }}" class="nav-link-primary {{ request()->routeIs('transactions.*') ? 'nav-active' : '' }}">
                                        <i class="ph ph-plus-circle"></i>
                                        <span>Transaksi Baru</span>
                                    </a>
                                    <a href="{{ route('waste-banks.index') }}" class="nav-link {{ request()->routeIs('waste-banks.*') ? 'nav-active' : '' }}">
                                        <i class="ph ph-map-pin"></i>
                                        <span>Bank Sampah</span>
                                    </a>
                                    <a href="{{ route('rewards.index') }}" class="nav-link {{ request()->routeIs('rewards.*') ? 'nav-active' : '' }}">
                                        <i class="ph ph-gift"></i>
                                        <span>Rewards</span>
                                    </a>
                                @else
                                    <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'nav-active' : '' }}">
                                        <i class="ph ph-list-checks"></i>
                                        <span>Transaksi</span>
                                    </a>
                                    <a href="{{ route('waste-banks.index') }}" class="nav-link {{ request()->routeIs('waste-banks.*') ? 'nav-active' : '' }}">
                                        <i class="ph ph-map-pin"></i>
                                        <span>Bank Sampah</span>
                                    </a>
                                    <a href="{{ route('rewards.index') }}" class="nav-link {{ request()->routeIs('rewards.*') ? 'nav-active' : '' }}">
                                        <i class="ph ph-gift"></i>
                                        <span>Rewards</span>
                                    </a>
                                    <a href="{{ route('waste-categories.index') }}" class="nav-link {{ request()->routeIs('waste-categories.*') ? 'nav-active' : '' }}">
                                        <i class="ph ph-tags"></i>
                                        <span>Kategori</span>
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <!-- User Menu -->
                    @auth
                        <div class="hidden md:block">
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" 
                                        class="flex items-center space-x-3 bg-white hover:bg-slate-50 px-4 py-2.5 rounded-xl transition-all duration-200 border border-slate-200 shadow-sm hover:shadow-md">
                                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="hidden sm:block text-left">
                                        <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                                        <div class="text-xs text-slate-500 flex items-center">
                                            <i class="ph ph-coins mr-1 text-yellow-500"></i>
                                            <span>{{ number_format(auth()->user()->points_balance) }}</span>
                                        </div>
                                    </div>
                                    <i class="ph ph-caret-down text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                                </button>
                                    
                                <!-- Modern Dropdown Menu -->
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="open = false"
                                     class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50 backdrop-blur-xl">
                                    
                                    <!-- User Info -->
                                    <div class="px-4 py-3 border-b border-slate-100">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center text-white font-bold shadow-sm">
                                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                                                <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                                                <div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 mt-1">
                                                    {{ ucfirst(auth()->user()->role) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Menu Items -->
                                    <div class="py-1">
                                        <a href="{{ route('dashboard') }}" class="dropdown-item">
                                            <i class="ph ph-house text-slate-400"></i>
                                            <span>Dashboard</span>
                                        </a>
                                        @if(auth()->user()->role === 'nasabah')
                                            <a href="{{ route('rewards.my-redemptions') }}" class="dropdown-item">
                                                <i class="ph ph-clock-countdown text-slate-400"></i>
                                                <span>Riwayat Penukaran</span>
                                            </a>
                                        @endif
                                    </div>
                                    
                                    <!-- Logout -->
                                    <div class="border-t border-slate-100 py-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-red-600 hover:bg-red-50 w-full text-left">
                                                <i class="ph ph-sign-out"></i>
                                                <span>Logout</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="hidden md:flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="btn-secondary">
                                <i class="ph ph-sign-in"></i>
                                <span>Login</span>
                            </a>
                            <a href="{{ route('register') }}" class="btn-primary">
                                <i class="ph ph-user-plus"></i>
                                <span>Register</span>
                            </a>
                        </div>
                    @endauth

                    <!-- Mobile menu button -->
                    <div class="md:hidden">
                        <button @click="showMobileMenu = !showMobileMenu" 
                                class="p-2 rounded-lg text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                            <i class="ph ph-list text-xl" x-show="!showMobileMenu"></i>
                            <i class="ph ph-x text-xl" x-show="showMobileMenu"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="showMobileMenu" 
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="md:hidden border-t border-slate-200 bg-white/95 backdrop-blur-xl">
                <div class="px-4 py-4 space-y-2">
                    @auth
                        <!-- User Info Mobile -->
                        <div class="flex items-center space-x-3 p-3 bg-slate-50 rounded-xl mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-slate-500 flex items-center">
                                    <i class="ph ph-coins mr-1 text-yellow-500"></i>
                                    <span>{{ number_format(auth()->user()->points_balance) }} Poin</span>
                                </div>
                            </div>
                        </div>

                        @if(auth()->user()->role === 'nasabah')
                            <a href="{{ route('transactions.index') }}" class="mobile-nav-item nav-primary">
                                <i class="ph ph-plus-circle"></i>
                                <span>Transaksi Baru</span>
                            </a>
                            <a href="{{ route('waste-banks.index') }}" class="mobile-nav-item">
                                <i class="ph ph-map-pin"></i>
                                <span>Bank Sampah</span>
                            </a>
                            <a href="{{ route('rewards.index') }}" class="mobile-nav-item">
                                <i class="ph ph-gift"></i>
                                <span>Rewards</span>
                            </a>
                        @else
                            <a href="{{ route('transactions.index') }}" class="mobile-nav-item">
                                <i class="ph ph-list-checks"></i>
                                <span>Transaksi</span>
                            </a>
                            <a href="{{ route('waste-banks.index') }}" class="mobile-nav-item">
                                <i class="ph ph-map-pin"></i>
                                <span>Bank Sampah</span>
                            </a>
                            <a href="{{ route('rewards.index') }}" class="mobile-nav-item">
                                <i class="ph ph-gift"></i>
                                <span>Rewards</span>
                            </a>
                            <a href="{{ route('waste-categories.index') }}" class="mobile-nav-item">
                                <i class="ph ph-tags"></i>
                                <span>Kategori Sampah</span>
                            </a>
                        @endif
                        
                        <div class="border-t border-slate-200 pt-4 mt-4">
                            <a href="{{ route('dashboard') }}" class="mobile-nav-item">
                                <i class="ph ph-house"></i>
                                <span>Dashboard</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="mobile-nav-item text-red-600 w-full text-left">
                                    <i class="ph ph-sign-out"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="mobile-nav-item">
                            <i class="ph ph-sign-in"></i>
                            <span>Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="mobile-nav-item nav-primary">
                            <i class="ph ph-user-plus"></i>
                            <span>Register</span>
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="min-h-screen">
            @yield('content')
        </main>
        
        <!-- Modern Footer (for pages that need it) -->
        @stack('footer')
    </div>

    <!-- Global Notification Container -->
    <div id="toast-container" class="fixed top-20 right-4 z-50 space-y-2"></div>
    
    <!-- Global Loading Overlay -->
    <div id="loading-overlay" class="fixed inset-0 bg-black/20 backdrop-blur-sm z-50 hidden items-center justify-center">
        <div class="bg-white rounded-2xl p-8 flex flex-col items-center space-y-4 shadow-2xl">
            <div class="w-12 h-12 border-4 border-green-200 border-t-green-600 rounded-full animate-spin"></div>
            <p class="text-slate-600 font-medium">Loading...</p>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
