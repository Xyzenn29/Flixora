@extends('layouts.app')

@section('title', 'Tentang Flixora')

@section('content')
<div class="relative min-h-screen" style="background-image: url('https://picsum.photos/1920/1080?blur=4'); background-size: cover; background-position: center; background-attachment: fixed;">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#0f0f1b]/90 via-[#0f0f1b]/80 to-[#0f0f1b]/90"></div>
    
    @include('partials.navbar')

    <!-- Page Header -->
    <section class="relative z-10 pt-32 pb-16">
        <div class="container mx-auto px-6 text-center" data-aos="fade-down">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-cyan-400 via-blue-500 to-pink-500 bg-clip-text text-transparent">
                Tentang Flixora
            </h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Pengalaman menonton film yang imersif, nyaman, dan tak terlupakan
            </p>
        </div>
    </section>

    <!-- About Content -->
    <section class="relative z-10 container mx-auto px-6 pb-20">
        <!-- Mission Section -->
        <div class="glass-dark rounded-3xl p-12 mb-12" data-aos="fade-up">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                        Misi Kami
                    </h2>
                    <p class="text-gray-300 text-lg leading-relaxed mb-6">
                        Flixora hadir untuk memberikan pengalaman menonton film terbaik dengan teknologi pemesanan tiket online yang mudah, cepat, dan aman. Kami berkomitmen untuk menghadirkan kenyamanan maksimal bagi para penikmat film.
                    </p>
                    <p class="text-gray-300 text-lg leading-relaxed">
                        Dengan sistem booking modern dan antarmuka yang intuitif, kami memudahkan Anda untuk memilih film favorit, memilih kursi terbaik, dan menikmati pengalaman sinema yang luar biasa.
                    </p>
                </div>
                <div class="relative">
                    <img src="https://picsum.photos/600/400?random=1" alt="Cinema Experience" class="rounded-2xl shadow-2xl shadow-cyan-500/20">
                    <div class="absolute -bottom-6 -right-6 glass-dark rounded-2xl p-6 backdrop-blur-xl">
                        <div class="text-center">
                            <p class="text-4xl font-bold text-cyan-400">10K+</p>
                            <p class="text-gray-400 text-sm">Happy Customers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="glass-dark rounded-2xl p-6 text-center hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-r from-cyan-500 to-blue-500 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Booking Cepat</h3>
                <p class="text-gray-400 text-sm">Pesan tiket dalam hitungan detik tanpa antri</p>
            </div>

            <div class="glass-dark rounded-2xl p-6 text-center hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-r from-pink-500 to-purple-500 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Pilih Kursi</h3>
                <p class="text-gray-400 text-sm">Pilih kursi favorit dengan layout interaktif</p>
            </div>

            <div class="glass-dark rounded-2xl p-6 text-center hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-r from-green-500 to-cyan-500 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Pembayaran Aman</h3>
                <p class="text-gray-400 text-sm">Transaksi dijamin aman dan terpercaya</p>
            </div>

            <div class="glass-dark rounded-2xl p-6 text-center hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="400">
                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-r from-yellow-500 to-orange-500 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">24/7 Support</h3>
                <p class="text-gray-400 text-sm">Layanan pelanggan siap membantu kapan saja</p>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="glass-dark rounded-3xl p-12 mb-12" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-center mb-12 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                Mengapa Memilih Flixora?
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-5xl mb-4">🎬</div>
                    <h3 class="text-xl font-bold text-white mb-3">Film Terbaru</h3>
                    <p class="text-gray-400">Nikmati film-film terbaru dan terpopuler dari berbagai genre</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-5xl mb-4">🎭</div>
                    <h3 class="text-xl font-bold text-white mb-3">Pengalaman Premium</h3>
                    <p class="text-gray-400">Ruang teater dengan teknologi audio visual terkini</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-5xl mb-4">💎</div>
                    <h3 class="text-xl font-bold text-white mb-3">Harga Terjangkau</h3>
                    <p class="text-gray-400">Harga tiket yang kompetitif dengan berbagai promo menarik</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="glass-dark rounded-3xl p-12 text-center" data-aos="fade-up">
            <h2 class="text-4xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                Siap Menonton?
            </h2>
            <p class="text-gray-300 text-lg mb-8 max-w-2xl mx-auto">
                Bergabunglah dengan ribuan pengguna lainnya dan nikmati pengalaman menonton film yang tak terlupakan bersama CineVerse!
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('films') }}" class="glass px-8 py-4 rounded-2xl text-lg font-bold hover-glow transition-all duration-300 neon-blue hover:scale-105 transform">
                    Lihat Film Sekarang
                </a>
                @guest
                    <a href="{{ route('register') }}" class="glass px-8 py-4 rounded-2xl text-lg font-bold hover:bg-white/20 transition-all duration-300 hover:scale-105 transform">
                        Daftar Sekarang
                    </a>
                @endguest
            </div>
        </div>
    </section>

    @include('partials.footer')
</div>
@endsection
