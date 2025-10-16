<!-- Navbar with scroll effect -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 backdrop-blur-md bg-[#0f0f1b]/80">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="relative w-12 h-12 rounded-full overflow-hidden ring-2 ring-cyan-400/50 group-hover:ring-cyan-400 group-hover:scale-110 transition-all duration-300 shadow-lg shadow-cyan-400/20">
                    <img src="{{ asset('images/Flixora.jpg') }}" alt="Flixora Logo" class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">Flixora</h1>
                    <p class="text-xs text-gray-500">Flixora Experience</p>
                </div>
            </a>
            
            <!-- Desktop Navigation Menu -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="nav-link group relative text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('home') ? 'text-cyan-400' : '' }}">
                    Beranda
                    <span class="absolute -bottom-1 left-0 h-0.5 bg-gradient-to-r from-cyan-400 to-pink-500 transition-all duration-300 {{ request()->routeIs('home') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                <a href="{{ route('films') }}" class="nav-link group relative text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('films') ? 'text-cyan-400' : '' }}">
                    Film
                    <span class="absolute -bottom-1 left-0 h-0.5 bg-gradient-to-r from-cyan-400 to-pink-500 transition-all duration-300 {{ request()->routeIs('films') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                <a href="{{ route('reviews') }}" class="nav-link group relative text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('reviews') ? 'text-cyan-400' : '' }}">
                    Ulasan
                    <span class="absolute -bottom-1 left-0 h-0.5 bg-gradient-to-r from-cyan-400 to-pink-500 transition-all duration-300 {{ request()->routeIs('reviews') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                @auth
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('user.tickets') }}" class="nav-link group relative text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg">
                            Tiket
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-cyan-400 to-pink-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    @endif
                @endauth
                <a href="{{ route('about') }}" class="nav-link group relative text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('about') ? 'text-cyan-400' : '' }}">
                    Tentang
                    <span class="absolute -bottom-1 left-0 h-0.5 bg-gradient-to-r from-cyan-400 to-pink-500 transition-all duration-300 {{ request()->routeIs('about') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
            </div>

            <!-- Right Side Buttons -->
            <div class="hidden lg:flex items-center space-x-4">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="glass px-6 py-2.5 rounded-lg hover-glow transition-all duration-300 font-medium hover:scale-105 transform">
                            <span class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                <span>Dashboard</span>
                            </span>
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="glass px-6 py-2.5 rounded-lg hover-glow transition-all duration-300 font-medium hover:scale-105 transform">
                            <span class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>Dashboard</span>
                            </span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-300 hover:text-pink-400 transition-colors duration-300 font-medium flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg hover-glow px-4 py-2 rounded-lg">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="glass px-6 py-2.5 rounded-lg hover-glow transition-all duration-300 neon-blue font-medium hover:scale-105 transform">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden text-gray-300 hover:text-cyan-400 transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden glass-dark border-t border-white/10">
        <div class="container mx-auto px-6 py-4 space-y-4">
            <a href="{{ route('home') }}" class="block text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('home') ? 'text-cyan-400' : '' }}">Beranda</a>
            <a href="{{ route('films') }}" class="block text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('films') ? 'text-cyan-400' : '' }}">Film</a>
            <a href="{{ route('reviews') }}" class="block text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('reviews') ? 'text-cyan-400' : '' }}">Ulasan</a>
            @auth
                @if(auth()->user()->role === 'user')
                    <a href="{{ route('user.tickets') }}" class="block text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg">Tiket</a>
                @endif
            @endauth
            <a href="{{ route('about') }}" class="block text-gray-300 hover:text-cyan-400 transition-colors duration-300 font-medium text-lg {{ request()->routeIs('about') ? 'text-cyan-400' : '' }}">Tentang</a>
            
            <div class="pt-4 border-t border-white/10 space-y-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block glass px-4 py-2 rounded-lg text-center">Dashboard Admin</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="block glass px-4 py-2 rounded-lg text-center">My Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left text-pink-400 hover:text-pink-300 font-medium">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block glass px-4 py-2 rounded-lg text-center">Login</a>
                    <a href="{{ route('register') }}" class="block glass px-4 py-2 rounded-lg text-center neon-blue">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@push('scripts')
<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            navbar.classList.add('shadow-lg', 'shadow-cyan-500/10', 'border-b', 'border-white/10');
        } else {
            navbar.classList.remove('shadow-lg', 'shadow-cyan-500/10', 'border-b', 'border-white/10');
        }
    });
    
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            
            const icon = mobileMenuBtn.querySelector('svg');
            if (mobileMenu.classList.contains('hidden')) {
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
            } else {
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
            }
        });
    }
</script>
@endpush
