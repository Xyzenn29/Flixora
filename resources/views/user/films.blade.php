@extends('layouts.dashboard')

@section('title', 'Film Sedang Tayang')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-8 neon-blue">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
            🎬 Film Sedang Tayang
        </h1>
        <p class="text-gray-400">Pilih film favorit Anda dan pesan tiket sekarang!</p>
    </div>

    <!-- Films Grid -->
    @if($films->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($films as $film)
                <div class="glass-dark rounded-2xl overflow-hidden hover-glow tilt transition-all duration-400" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <!-- Poster -->
                    <div class="relative group">
                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full h-96 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-100 group-hover:opacity-90 transition-opacity">
                            @if($film->trailer_url)
                                <a href="{{ $film->trailer_url }}" target="_blank" 
                                   class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-16 h-16 rounded-full bg-cyan-400/80 flex items-center justify-center hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                        <div class="absolute top-4 right-4 glass-dark px-3 py-1 rounded-full text-xs font-semibold">
                            {{ $film->year }}
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2 text-cyan-400">{{ $film->title }}</h3>
                        <div class="flex items-center justify-between text-sm text-gray-400 mb-3">
                            <span class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>{{ $film->genre }}</span>
                            </span>
                            <span class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $film->duration }} min</span>
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-400 mb-4 line-clamp-3">{{ $film->synopsis }}</p>
                        
                        @php
                            $avgRating = $film->averageRating();
                        @endphp
                        @if($avgRating)
                            <div class="flex items-center space-x-1 mb-4">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                                <span class="text-sm text-gray-400 ml-2">{{ number_format($avgRating, 1) }}</span>
                            </div>
                        @endif
                        
                        <!-- Showtimes Information -->
                        @if($film->showtimes->count() > 0)
                            <div class="mb-4 border-t border-white/10 pt-3">
                                <h5 class="text-xs font-semibold text-cyan-300 mb-2 uppercase tracking-wider flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Jadwal Tersedia
                                </h5>
                                <div class="space-y-2 max-h-32 overflow-y-auto custom-scrollbar">
                                    @foreach($film->showtimes->sortBy('date')->take(4) as $showtime)
                                        <div class="flex items-center justify-between text-xs glass rounded-lg p-2">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-3 h-3 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                                <span class="text-gray-300 font-medium">{{ $showtime->studio }}</span>
                                            </div>
                                            <div class="text-gray-400 flex items-center gap-1">
                                                <span>{{ \Carbon\Carbon::parse($showtime->date)->format('d M') }}</span>
                                                <span>•</span>
                                                <span class="text-cyan-400 font-semibold">{{ \Carbon\Carbon::parse($showtime->time)->format('H:i') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($film->showtimes->count() > 4)
                                        <p class="text-xs text-gray-500 italic text-center">+{{ $film->showtimes->count() - 4 }} jadwal lainnya</p>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="mb-4 border-t border-white/10 pt-3">
                                <p class="text-xs text-gray-500 italic text-center py-2">Belum ada jadwal tayang</p>
                            </div>
                        @endif

                        <a href="{{ route('user.book', $film) }}" 
                           class="block w-full glass text-center py-3 rounded-lg hover-glow neon-blue transition-all duration-300 font-semibold">
                            Pesan Tiket Sekarang
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="glass-dark rounded-2xl p-12 text-center">
            <svg class="w-24 h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
            </svg>
            <h3 class="text-2xl font-bold text-gray-400 mb-2">Belum Ada Film</h3>
            <p class="text-gray-500">Film akan segera ditambahkan. Silakan cek kembali nanti.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(96, 165, 250, 0.5);
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(96, 165, 250, 0.7);
}
</style>
@endpush
