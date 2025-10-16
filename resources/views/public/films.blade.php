@extends('layouts.app')

@section('title', 'Film Sedang Tayang')

@section('content')
<div class="relative min-h-screen" style="background-image: url('https://picsum.photos/1920/1080?blur=4'); background-size: cover; background-position: center; background-attachment: fixed;">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#0f0f1b]/90 via-[#0f0f1b]/80 to-[#0f0f1b]/90"></div>
    
    @include('partials.navbar')

    <!-- Page Header -->
    <section class="relative z-10 pt-32 pb-16">
        <div class="container mx-auto px-6 text-center" data-aos="fade-down">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-cyan-400 via-blue-500 to-pink-500 bg-clip-text text-transparent">
                🎬 Film Sedang Tayang
            </h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                Jelajahi koleksi film terbaru dan pesan tiket favoritmu sekarang!
            </p>
        </div>
    </section>

    <!-- Films Grid -->
    <section class="relative z-10 container mx-auto px-6 pb-20">
        @if($films->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($films as $film)
                    <div class="glass-dark rounded-2xl overflow-hidden tilt hover-glow transition-all duration-400" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <div class="relative group">
                            <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full h-96 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400 flex items-end p-6">
                                <p class="text-sm text-gray-200 leading-relaxed">{{ Str::limit($film->synopsis, 150) }}</p>
                            </div>
                            <div class="absolute top-4 right-4 glass-dark px-3 py-1 rounded-full text-xs font-semibold text-cyan-400">
                                {{ $film->year }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h4 class="text-2xl font-bold mb-3 text-white group-hover:text-cyan-400 transition-colors">{{ $film->title }}</h4>
                            <div class="flex items-center justify-between text-sm text-gray-400 mb-4">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-pink-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path>
                                    </svg>
                                    <span>{{ $film->genre }}</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>{{ $film->duration }} min</span>
                                </div>
                            </div>
                            
                            <!-- Showtimes Information -->
                            @if($film->showtimes->count() > 0)
                                <div class="mb-4 border-t border-white/10 pt-3">
                                    <h5 class="text-xs font-semibold text-cyan-300 mb-2 uppercase tracking-wider">Jadwal Tayang</h5>
                                    <div class="space-y-2">
                                        @foreach($film->showtimes->take(3) as $showtime)
                                            <div class="flex items-center justify-between text-xs">
                                                <div class="flex items-center space-x-2">
                                                    <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                    </svg>
                                                    <span class="text-gray-300 font-medium">{{ $showtime->studio }}</span>
                                                </div>
                                                <div class="text-gray-400">
                                                    <span>{{ \Carbon\Carbon::parse($showtime->date)->format('d M') }}</span>
                                                    <span class="mx-1">•</span>
                                                    <span class="text-cyan-400 font-semibold">{{ \Carbon\Carbon::parse($showtime->time)->format('H:i') }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($film->showtimes->count() > 3)
                                            <p class="text-xs text-gray-500 italic">+{{ $film->showtimes->count() - 3 }} jadwal lainnya</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            @auth
                                @if(auth()->user()->role === 'user')
                                    <a href="{{ route('user.book', $film) }}" class="block w-full glass text-center py-3 rounded-lg hover-glow transition-all duration-300 font-semibold neon-blue">
                                        Pesan Tiket
                                    </a>
                                @else
                                    <a href="{{ route('admin.dashboard') }}" class="block w-full glass text-center py-3 rounded-lg hover-glow transition-all duration-300 font-semibold">
                                        Kelola Film
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full glass text-center py-3 rounded-lg hover-glow transition-all duration-300 font-semibold">
                                    Login untuk Pesan
                                </a>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="glass-dark rounded-2xl p-12 text-center" data-aos="fade-up">
                <svg class="w-24 h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-400 mb-2">Belum Ada Film</h3>
                <p class="text-gray-500">Film akan segera ditambahkan. Silakan cek kembali nanti.</p>
            </div>
        @endif
    </section>

    @include('partials.footer')
</div>
@endsection
