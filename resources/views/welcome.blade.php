@extends('layouts.app')

@section('title', 'Welcome to CineVerse')

@section('content')
<div class="relative min-h-screen" style="background-image: url('https://picsum.photos/1920/1080?blur=4'); background-size: cover; background-position: center; background-attachment: fixed;">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#0f0f1b]/90 via-[#0f0f1b]/80 to-[#0f0f1b]/90"></div>
    
    @include('partials.navbar')

    <!-- Hero Section - Full Screen -->
    <section class="relative z-10 min-h-screen flex items-center justify-center pt-20">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-[#0f0f1b]/50 to-[#0f0f1b]"></div>
            <!-- Animated particles -->
            <div class="absolute top-20 left-1/4 w-2 h-2 bg-cyan-400 rounded-full animate-ping"></div>
            <div class="absolute top-40 right-1/3 w-3 h-3 bg-pink-400 rounded-full animate-pulse"></div>
            <div class="absolute bottom-1/3 left-1/2 w-2 h-2 bg-blue-400 rounded-full animate-ping" style="animation-delay: 1s;"></div>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <!-- Main heading with animation -->
            <div data-aos="fade-down" data-aos-duration="1000">
                <h1 class="text-7xl md:text-8xl lg:text-9xl font-extrabold mb-6 leading-tight">
                    <span class="block bg-gradient-to-r from-cyan-400 via-blue-500 to-pink-500 bg-clip-text text-transparent animate-pulse">
                        Flixora
                    </span>
                </h1>
            </div>
            
            <div data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 text-white">
                    Nikmati Pengalaman Nonton
                    <span class="bg-gradient-to-r from-pink-400 to-purple-500 bg-clip-text text-transparent">
                        Tak Terlupakan
                    </span>
                </h2>
            </div>
            
            <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
                <p class="text-xl md:text-2xl text-gray-300 mb-12 max-w-3xl mx-auto leading-relaxed">
                    Pesan tiket favoritmu dengan mudah. Pilih kursi terbaik. Rasakan pengalaman sinema yang imersif dan nyaman.
                </p>
            </div>
            
            <!-- CTA Buttons with pulse animation -->
            <div class="flex flex-col sm:flex-row justify-center gap-6 mb-16" data-aos="fade-up" data-aos-delay="600">
                @guest
                    <a href="{{ route('register') }}" class="group relative glass-dark px-10 py-5 rounded-2xl text-lg font-bold hover-glow neon-blue transition-all duration-300 transform hover:scale-110 hover:-translate-y-2 overflow-hidden">
                        <span class="relative z-10 flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                            </svg>
                            <span>Mulai Sekarang</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-500 to-blue-500 opacity-0 group-hover:opacity-20 transition-opacity"></div>
                    </a>
                @else
                    <a href="{{ route('films') }}" class="group relative glass-dark px-10 py-5 rounded-2xl text-lg font-bold hover-glow neon-blue transition-all duration-300 transform hover:scale-110 hover:-translate-y-2 overflow-hidden">
                        <span class="relative z-10 flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                            </svg>
                            <span>Lihat Film</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-500 to-blue-500 opacity-0 group-hover:opacity-20 transition-opacity"></div>
                    </a>
                @endguest
                
                <a href="{{ route('films') }}" class="group glass px-10 py-5 rounded-2xl text-lg font-bold hover:bg-white/30 transition-all duration-300 transform hover:scale-105 flex items-center justify-center space-x-2">
                    <span>Jelajahi Film</span>
                    <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
            
            <!-- Scroll indicator -->
            <div class="animate-bounce" data-aos="fade-up" data-aos-delay="800">
                <a href="{{ route('about') }}" class="inline-block">
                    <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Info Section -->
    <section class="relative z-10 container mx-auto px-6 py-20" data-aos="fade-up">
        <div class="max-w-4xl mx-auto text-center mb-12">
            <h3 class="text-4xl font-bold mb-4">
                <span class="bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">Why Choose Flixora?</span>
            </h3>
            <p class="text-gray-400 text-lg">Flixora the best cinema booking platform with premium features</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="glass-dark rounded-2xl p-8 text-center hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-r from-cyan-500 to-blue-500 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-white mb-4">Instant Booking</h4>
                <p class="text-gray-400 leading-relaxed">Book your tickets in seconds with our lightning-fast booking system. No queues, no hassle.</p>
            </div>

            <div class="glass-dark rounded-2xl p-8 text-center hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-r from-pink-500 to-purple-500 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-white mb-4">Choose Your Seat</h4>
                <p class="text-gray-400 leading-relaxed">Select your preferred seats from our interactive seating layout. Find the perfect spot every time.</p>
            </div>

            <div class="glass-dark rounded-2xl p-8 text-center hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-r from-green-500 to-cyan-500 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-white mb-4">Real-time Updates</h4>
                <p class="text-gray-400 leading-relaxed">Get instant updates on seat availability and new showtimes. Always stay informed.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="relative z-10 container mx-auto px-6 py-20" data-aos="fade-up">
        <div class="glass-dark rounded-3xl p-12 text-center">
            <h2 class="text-4xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                Siap Menikmati Film Favorit?
            </h2>
            <p class="text-gray-300 text-lg mb-8 max-w-2xl mx-auto">
                Jelajahi koleksi film terbaru kami dan pesan tiket Anda sekarang!
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('films') }}" class="glass px-8 py-4 rounded-2xl text-lg font-bold hover-glow transition-all duration-300 neon-blue hover:scale-105 transform">
                    Lihat Semua Film
                </a>
                <a href="{{ route('about') }}" class="glass px-8 py-4 rounded-2xl text-lg font-bold hover:bg-white/20 transition-all duration-300 hover:scale-105 transform">
                    Tentang Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="relative z-10 container mx-auto px-6 py-20" data-aos="fade-up">
        <div class="text-center mb-16">
            <h3 class="text-4xl md:text-5xl font-bold mb-4">
                <span class="bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">💬 Apa Kata Mereka?</span>
            </h3>
            <p class="text-gray-400 text-lg">Testimoni dari para penikmat film setia Flixora</p>
        </div>

        @php
            $reviews = \App\Models\Review::with(['user', 'film'])
                ->where('rating', '>=', 4)
                ->latest()
                ->take(6)
                ->get();
        @endphp

        @if($reviews->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($reviews as $review)
                    <div class="glass-dark rounded-2xl p-6 hover-glow transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <!-- Rating Stars -->
                        <div class="flex items-center space-x-1 mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>

                        <!-- Review Comment -->
                        <p class="text-gray-300 mb-4 italic leading-relaxed">
                            "{{ Str::limit($review->comment, 120) }}"
                        </p>

                        <!-- User Info -->
                        <div class="flex items-center space-x-3 pt-4 border-t border-white/10">
                            @if($review->user->photo)
                                <img src="{{ asset('storage/' . $review->user->photo) }}" alt="{{ $review->user->name }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-cyan-400 to-pink-500 flex items-center justify-center">
                                    <span class="text-white font-bold">{{ substr($review->user->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-white">{{ $review->user->name }}</p>
                                <p class="text-sm text-gray-400">{{ $review->film->title }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="glass-dark rounded-2xl p-12 text-center">
                <svg class="w-24 h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-400 mb-2">Belum Ada Ulasan</h3>
                <p class="text-gray-500">Jadilah yang pertama memberikan ulasan!</p>
            </div>
        @endif
    </section>

    @include('partials.footer')
</div>
@endsection
