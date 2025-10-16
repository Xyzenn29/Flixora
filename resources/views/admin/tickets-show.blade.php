@extends('layouts.dashboard')

@section('title', 'Detail Tiket')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex-1">
                <a href="{{ route('admin.tickets') }}" class="text-gray-400 hover:text-cyan-400 transition-colors mb-3 inline-flex items-center space-x-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <span>Kembali</span>
                </a>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-pink-500 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-white">
                            Tiket #{{ $ticket->id }}
                        </h1>
                        <p class="text-sm text-gray-400">{{ $ticket->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Status Badge -->
            <span class="px-4 py-2 rounded-xl text-sm font-semibold inline-flex items-center gap-2 w-fit
                {{ $ticket->payment_status === 'paid' ? 'bg-green-500/20 text-green-400 border border-green-500/50' : '' }}
                {{ $ticket->payment_status === 'pending' ? 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/50' : '' }}
                {{ $ticket->payment_status === 'cancelled' ? 'bg-red-500/20 text-red-400 border border-red-500/50' : '' }}">
                <span class="w-2 h-2 rounded-full 
                    {{ $ticket->payment_status === 'paid' ? 'bg-green-400' : '' }}
                    {{ $ticket->payment_status === 'pending' ? 'bg-yellow-400' : '' }}
                    {{ $ticket->payment_status === 'cancelled' ? 'bg-red-400' : '' }}"></span>
                {{ ucfirst($ticket->payment_status) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Booking Summary -->
            <div class="glass-dark rounded-2xl p-6">
                <h2 class="text-lg font-bold text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Ringkasan Booking
                </h2>
                
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="text-center p-4 glass rounded-xl">
                        <p class="text-xs text-gray-500 mb-2">Kursi</p>
                        <p class="text-2xl font-bold text-cyan-400">{{ $ticket->seat }}</p>
                    </div>
                    
                    <div class="text-center p-4 glass rounded-xl">
                        <p class="text-xs text-gray-500 mb-2">Harga</p>
                        <p class="text-xl font-bold text-pink-400">{{ number_format($ticket->price / 1000, 0) }}K</p>
                    </div>
                    
                    <div class="text-center p-4 glass rounded-xl">
                        <p class="text-xs text-gray-500 mb-2">User</p>
                        <p class="text-lg font-bold text-white">{{ Str::limit($ticket->user->name, 12) }}</p>
                    </div>
                    
                    <div class="text-center p-4 glass rounded-xl">
                        <p class="text-xs text-gray-500 mb-2">Booking Date</p>
                        <p class="text-sm font-semibold text-gray-300">{{ $ticket->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Film Info -->
            <div class="glass-dark rounded-2xl p-6">
                <h2 class="text-lg font-bold text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                    </svg>
                    Film Details
                </h2>
                
                <div class="flex flex-col sm:flex-row gap-5">
                    <div class="flex-shrink-0">
                        <img src="{{ $ticket->film->poster_url }}" alt="{{ $ticket->film->title }}" class="w-32 sm:w-36 h-48 sm:h-52 object-cover rounded-xl">
                    </div>
                    <div class="flex-1 space-y-4">
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ $ticket->film->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1">ID: #{{ $ticket->film->id }}</p>
                        </div>
                        
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1.5 glass rounded-lg text-xs font-medium text-white">{{ $ticket->film->genre }}</span>
                            <span class="px-3 py-1.5 glass rounded-lg text-xs font-medium text-white">{{ $ticket->film->duration }} min</span>
                            <span class="px-3 py-1.5 glass rounded-lg text-xs font-medium text-white">{{ $ticket->film->year }}</span>
                        </div>
                        
                        <p class="text-sm text-gray-400 leading-relaxed">{{ Str::limit($ticket->film->synopsis, 180) }}</p>
                    </div>
                </div>
            </div>

            <!-- Showtime Info -->
            @if($ticket->showtime)
            <div class="glass-dark rounded-2xl p-6">
                <h2 class="text-lg font-bold text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Showtime Information
                </h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="glass rounded-xl p-4 text-center">
                        <p class="text-xs text-gray-500 mb-2">Tanggal</p>
                        <p class="text-lg font-bold text-white mb-1">{{ \Carbon\Carbon::parse($ticket->showtime->date)->format('d M Y') }}</p>
                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($ticket->showtime->date)->isoFormat('dddd') }}</p>
                    </div>
                    
                    <div class="glass rounded-xl p-4 text-center">
                        <p class="text-xs text-gray-500 mb-2">Waktu</p>
                        <p class="text-2xl font-bold text-pink-400 mb-1">{{ \Carbon\Carbon::parse($ticket->showtime->time)->format('H:i') }}</p>
                        <p class="text-xs text-gray-400">WIB</p>
                    </div>
                    
                    <div class="glass rounded-xl p-4 text-center">
                        <p class="text-xs text-gray-500 mb-2">Studio</p>
                        <p class="text-xl font-bold text-cyan-400 mb-1">{{ $ticket->showtime->studio }}</p>
                        <p class="text-xs text-gray-400">Cinema</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Info -->
            <div class="glass-dark rounded-2xl p-6">
                <div class="flex items-center gap-2 mb-6">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <h2 class="text-lg font-bold text-white">Informasi User</h2>
                </div>
                
                <div class="text-center mb-6">
                    @if($ticket->user->photo)
                        <img src="{{ asset('storage/' . $ticket->user->photo) }}" alt="{{ $ticket->user->name }}" class="w-24 h-24 rounded-2xl mx-auto mb-4 object-cover ring-4 ring-cyan-500/20">
                    @else
                        <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-cyan-500 to-pink-500 flex items-center justify-center mx-auto mb-4 ring-4 ring-cyan-500/20">
                            <span class="text-4xl font-bold text-white">{{ substr($ticket->user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <h3 class="font-bold text-white text-xl mb-1">{{ $ticket->user->name }}</h3>
                    <p class="text-gray-400 text-sm">{{ $ticket->user->email }}</p>
                </div>

                <div class="space-y-3">
                    <div class="glass rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-400">User ID</span>
                        </div>
                        <span class="text-white font-semibold">#{{ $ticket->user->id }}</span>
                    </div>
                    
                    <div class="glass rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-cyan-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-400">Role</span>
                        </div>
                        <span class="text-cyan-400 font-semibold capitalize">{{ $ticket->user->role }}</span>
                    </div>
                    
                    <div class="glass rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-400">Member Since</span>
                        </div>
                        <span class="text-white font-semibold">{{ $ticket->user->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="glass-dark rounded-2xl p-6">
                <div class="flex items-center gap-2 mb-6">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    <h2 class="text-lg font-bold text-white">Kelola Tiket</h2>
                </div>
                
                <div class="space-y-3">
                    @if($ticket->payment_status === 'pending')
                        <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="payment_status" value="paid">
                            <button type="submit" class="w-full glass px-4 py-3.5 rounded-xl hover:bg-green-500/20 transition-all duration-300 font-semibold text-green-400 border border-green-500/30 hover:scale-105 transform flex items-center justify-center gap-2" onclick="return confirm('Approve tiket ini?')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Approve Pembayaran
                            </button>
                        </form>
                    @endif

                    @if($ticket->payment_status === 'paid')
                        <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="payment_status" value="cancelled">
                            <button type="submit" class="w-full glass px-4 py-3.5 rounded-xl hover:bg-yellow-500/20 transition-all duration-300 font-semibold text-yellow-400 border border-yellow-500/30 hover:scale-105 transform flex items-center justify-center gap-2" onclick="return confirm('Cancel tiket ini?')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Cancel Tiket
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full glass px-4 py-3.5 rounded-xl hover:bg-red-500/20 transition-all duration-300 font-semibold text-red-400 border border-red-500/30 hover:scale-105 transform flex items-center justify-center gap-2" onclick="return confirm('Hapus tiket ini secara permanen?')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus Tiket
                        </button>
                    </form>
                </div>
                
                <!-- Additional Info -->
                <div class="mt-6 pt-6 border-t border-white/10">
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Created: {{ $ticket->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Updated: {{ $ticket->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
