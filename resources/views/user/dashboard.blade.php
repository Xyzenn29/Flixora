@extends('layouts.dashboard')

@section('title', 'User Dashboard')

@section('sidebar')
    <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg glass neon-blue">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
        </svg>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('user.films') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
        </svg>
        <span>Film Sedang Tayang</span>
    </a>
    <a href="{{ route('user.tickets') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
        </svg>
        <span>Tiket Saya</span>
    </a>
    <a href="{{ route('user.reviews') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
        </svg>
        <span>Ulasan Saya</span>
    </a>
    <a href="{{ route('user.settings') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <span>Pengaturan Akun</span>
    </a>
    <a href="{{ route('home') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover-glow transition-all duration-300">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
        </svg>
        <span>Kembali ke Home</span>
    </a>
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Welcome Header -->
    <div class="glass-dark rounded-2xl p-8 neon-blue">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
            Welcome back, {{ auth()->user()->name }}! 🎬
        </h1>
        <p class="text-gray-400">Explore films, book tickets, and enjoy your cinematic journey.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="glass-dark rounded-xl p-6 hover-glow transition-all duration-300" data-aos="fade-up">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Tiket</p>
                    <h3 class="text-3xl font-bold text-cyan-400">{{ $ticketCount }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full bg-cyan-400/20 flex items-center justify-center">
                    <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-dark rounded-xl p-6 hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Ulasan</p>
                    <h3 class="text-3xl font-bold text-pink-400">{{ $reviewCount }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full bg-pink-400/20 flex items-center justify-center">
                    <svg class="w-8 h-8 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-dark rounded-xl p-6 hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Member Since</p>
                    <h3 class="text-xl font-bold text-purple-400">{{ auth()->user()->created_at->format('M Y') }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full bg-purple-400/20 flex items-center justify-center">
                    <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-dark rounded-2xl p-6" data-aos="fade-up" data-aos-delay="300">
        <h2 class="text-xl font-bold mb-4 text-cyan-400">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('user.films') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-cyan-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                </svg>
                <p class="font-semibold">Browse Films</p>
            </a>
            <a href="{{ route('user.tickets') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-pink-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                </svg>
                <p class="font-semibold">My Tickets</p>
            </a>
            <a href="{{ route('user.reviews') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-purple-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
                <p class="font-semibold">Write Review</p>
            </a>
            <a href="{{ route('user.settings') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-yellow-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <p class="font-semibold">Settings</p>
            </a>
        </div>
    </div>

    <!-- Latest Films from Admin -->
    @if(isset($latestFilms) && $latestFilms->count() > 0)
    <div class="glass-dark rounded-2xl p-6" data-aos="fade-up" data-aos-delay="400">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-cyan-400">🎬 Latest Films & Showtimes</h2>
            <a href="{{ route('user.films') }}" class="text-sm text-pink-400 hover:text-pink-300 transition-colors">View All →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestFilms as $film)
                <div class="glass rounded-xl overflow-hidden hover-glow transition-all duration-300 group">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-2 right-2 glass-dark px-2 py-1 rounded-full text-xs">
                            {{ $film->year }}
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="font-bold text-lg mb-2 text-white truncate">{{ $film->title }}</h4>
                        <p class="text-xs text-gray-400 mb-3">{{ $film->genre }} • {{ $film->duration }} min</p>
                        
                        @if($film->showtimes->count() > 0)
                            <div class="mb-3">
                                <p class="text-xs text-cyan-300 font-semibold mb-2">Available Showtimes:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($film->showtimes->take(2) as $showtime)
                                        <span class="text-xs glass px-2 py-1 rounded">
                                            {{ \Carbon\Carbon::parse($showtime->date)->format('d/m') }} - {{ \Carbon\Carbon::parse($showtime->time)->format('H:i') }}
                                        </span>
                                    @endforeach
                                    @if($film->showtimes->count() > 2)
                                        <span class="text-xs text-gray-500">+{{ $film->showtimes->count() - 2 }} more</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        <a href="{{ route('user.book', $film) }}" class="block w-full text-center glass py-2 rounded-lg hover-glow transition-all duration-300 text-sm font-semibold">
                            Book Now
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Upcoming Tickets -->
    @if(isset($upcomingShowtimes) && $upcomingShowtimes->count() > 0)
    <div class="glass-dark rounded-2xl p-6" data-aos="fade-up" data-aos-delay="500">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-pink-400">🎟️ Your Upcoming Movies</h2>
            <a href="{{ route('user.tickets') }}" class="text-sm text-cyan-400 hover:text-cyan-300 transition-colors">View All →</a>
        </div>
        <div class="space-y-4">
            @foreach($upcomingShowtimes as $ticket)
                <div class="glass rounded-xl p-4 hover-glow transition-all duration-300">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $ticket->film->poster_url }}" alt="{{ $ticket->film->title }}" class="w-20 h-28 object-cover rounded-lg">
                        <div class="flex-1">
                            <h4 class="font-bold text-white mb-1">{{ $ticket->film->title }}</h4>
                            <p class="text-sm text-gray-400 mb-2">{{ $ticket->showtime->studio }}</p>
                            <div class="flex items-center space-x-4 text-sm">
                                <span class="text-cyan-400 flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($ticket->showtime->date)->format('d M Y') }}</span>
                                </span>
                                <span class="text-pink-400 flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($ticket->showtime->time)->format('H:i') }}</span>
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $ticket->payment_status === 'paid' ? 'bg-green-500/20 text-green-400' : ($ticket->payment_status === 'pending' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-red-500/20 text-red-400') }}">
                                {{ ucfirst($ticket->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
