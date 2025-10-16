<a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'glass neon-blue' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
    </svg>
    <span>Dashboard</span>
</a>
<a href="{{ route('admin.films') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300 {{ request()->routeIs('admin.films*') ? 'glass neon-blue' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
    </svg>
    <span>Kelola Film</span>
</a>
<a href="{{ route('admin.showtimes') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300 {{ request()->routeIs('admin.showtimes*') ? 'glass neon-blue' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    <span>Jadwal Tayang</span>
</a>
<a href="{{ route('admin.tickets') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300 {{ request()->routeIs('admin.tickets*') ? 'glass neon-blue' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
    </svg>
    <span>Kelola Tiket</span>
</a>
<a href="{{ route('admin.users') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300 {{ request()->routeIs('admin.users*') ? 'glass neon-blue' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
    </svg>
    <span>Kelola User</span>
</a>
<a href="{{ route('admin.reviews') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300 {{ request()->routeIs('admin.reviews*') ? 'glass neon-blue' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
    </svg>
    <span>Moderasi Ulasan</span>
</a>
<a href="{{ route('home') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
    </svg>
    <span>Kembali ke Home</span>
</a>
