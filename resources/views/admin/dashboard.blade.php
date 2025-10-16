@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Welcome Header -->
    <div class="glass-dark rounded-2xl p-8 neon-purple">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">
            👑 Admin Dashboard
        </h1>
        <p class="text-gray-400">Kelola Flixora dengan mudah dan efisien</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-dark rounded-xl p-6 hover-glow transition-all duration-300" data-aos="fade-up">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Film</p>
                    <h3 class="text-3xl font-bold text-cyan-400">{{ $totalFilms }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full bg-cyan-400/20 flex items-center justify-center">
                    <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-dark rounded-xl p-6 hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Tiket</p>
                    <h3 class="text-3xl font-bold text-pink-400">{{ $totalTickets }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full bg-pink-400/20 flex items-center justify-center">
                    <svg class="w-8 h-8 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-dark rounded-xl p-6 hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total User</p>
                    <h3 class="text-3xl font-bold text-purple-400">{{ $totalUsers }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full bg-purple-400/20 flex items-center justify-center">
                    <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-dark rounded-xl p-6 hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Ulasan</p>
                    <h3 class="text-3xl font-bold text-yellow-400">{{ $totalReviews }}</h3>
                </div>
                <div class="w-14 h-14 rounded-full bg-yellow-400/20 flex items-center justify-center">
                    <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-dark rounded-2xl p-6" data-aos="fade-up" data-aos-delay="400">
        <h2 class="text-xl font-bold mb-4 text-cyan-400">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.films.create') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-cyan-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <p class="font-semibold">Tambah Film</p>
            </a>
            <a href="{{ route('admin.showtimes') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-pink-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="font-semibold">Atur Jadwal</p>
            </a>
            <a href="{{ route('admin.tickets') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-purple-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                </svg>
                <p class="font-semibold">Kelola Tiket</p>
            </a>
            <a href="{{ route('admin.reviews') }}" class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-center group">
                <svg class="w-10 h-10 mx-auto mb-2 text-yellow-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
                <p class="font-semibold">Moderasi</p>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Latest Tickets -->
        <div class="glass-dark rounded-2xl p-6" data-aos="fade-up" data-aos-delay="500">
            <h2 class="text-xl font-bold mb-4 text-pink-400">Tiket Terbaru</h2>
            <div class="space-y-3">
                @forelse($latestTickets as $ticket)
                    <div class="glass rounded-lg p-4 flex items-center justify-between">
                        <div class="flex-1">
                            <p class="font-semibold">{{ $ticket->user->name }}</p>
                            <p class="text-sm text-gray-400">{{ $ticket->film->title }} - {{ $ticket->seat }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $ticket->payment_status === 'paid' ? 'bg-green-500/20 text-green-400' : '' }}
                            {{ $ticket->payment_status === 'pending' ? 'bg-yellow-500/20 text-yellow-400' : '' }}">
                            {{ ucfirst($ticket->payment_status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-4">Belum ada tiket</p>
                @endforelse
            </div>
        </div>

        <!-- Latest Reviews -->
        <div class="glass-dark rounded-2xl p-6" data-aos="fade-up" data-aos-delay="600">
            <h2 class="text-xl font-bold mb-4 text-yellow-400">Ulasan Terbaru</h2>
            <div class="space-y-3">
                @forelse($latestReviews as $review)
                    <div class="glass rounded-lg p-4">
                        <div class="flex items-start justify-between mb-2">
                            <p class="font-semibold">{{ $review->user->name }}</p>
                            <div class="flex items-center space-x-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-gray-400">{{ $review->film->title }}</p>
                        <p class="text-sm text-gray-300 mt-1">{{ Str::limit($review->comment, 60) }}</p>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-4">Belum ada ulasan</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
