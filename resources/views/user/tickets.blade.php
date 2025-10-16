@extends('layouts.dashboard')

@section('title', 'Tiket Saya')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-4 sm:p-6 md:p-8 neon-blue">
        <h1 class="text-2xl sm:text-3xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
            🎟️ Tiket Saya
        </h1>
        <p class="text-sm sm:text-base text-gray-400">Lihat dan kelola semua tiket Anda</p>
    </div>

    <!-- Tickets List -->
    @if($tickets->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($tickets as $ticket)
                <div class="glass-dark rounded-2xl overflow-hidden hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="p-4 sm:p-5 md:p-6">
                        <!-- Ticket Header -->
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-4">
                            <div class="flex-1">
                                <h3 class="text-lg sm:text-xl font-bold text-cyan-400 mb-1">{{ $ticket->film->title }}</h3>
                                <p class="text-xs sm:text-sm text-gray-400">{{ $ticket->film->genre }}</p>
                            </div>
                            <div class="px-3 py-1 rounded-full text-xs font-semibold w-fit whitespace-nowrap
                                {{ $ticket->payment_status === 'paid' ? 'bg-green-500/20 text-green-400 border border-green-500/50' : '' }}
                                {{ $ticket->payment_status === 'pending' ? 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/50' : '' }}
                                {{ $ticket->payment_status === 'cancelled' ? 'bg-red-500/20 text-red-400 border border-red-500/50' : '' }}">
                                {{ ucfirst($ticket->payment_status) }}
                            </div>
                        </div>

                        <!-- Ticket Details -->
                        <div class="glass rounded-lg p-3 sm:p-4 space-y-2.5 sm:space-y-3 mb-4">
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-gray-400 text-xs sm:text-sm">Tanggal & Waktu</span>
                                <span class="font-semibold text-xs sm:text-sm text-right">
                                    @if($ticket->showtime)
                                        <span class="block sm:inline">{{ \Carbon\Carbon::parse($ticket->showtime->date)->format('d M Y') }}</span>
                                        <span class="hidden sm:inline"> - </span>
                                        <span class="block sm:inline">{{ \Carbon\Carbon::parse($ticket->showtime->time)->format('H:i') }}</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-xs sm:text-sm">Studio</span>
                                <span class="font-semibold text-xs sm:text-sm">{{ $ticket->showtime->studio ?? '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-xs sm:text-sm">Kursi</span>
                                <span class="font-semibold text-sm sm:text-base text-cyan-400">{{ $ticket->seat }}</span>
                            </div>
                            <div class="flex items-center justify-between border-t border-white/10 pt-2.5 sm:pt-3">
                                <span class="text-gray-400 text-xs sm:text-sm">Harga</span>
                                <span class="font-bold text-base sm:text-lg text-pink-400">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- QR Code -->
                        @if($ticket->qr_code && $ticket->payment_status === 'paid')
                            <div class="glass rounded-lg p-3 sm:p-4 text-center mb-4">
                                <div class="bg-white inline-block p-2 sm:p-3 rounded-lg">
                                    {!! QrCode::size(100)->generate($ticket->qr_code) !!}
                                </div>
                                <p class="text-xs text-gray-400 mt-2">Tunjukkan QR code ini saat masuk bioskop</p>
                            </div>
                        @endif

                        <!-- Actions -->
                        @if($ticket->payment_status === 'paid')
                            <a href="{{ route('user.tickets.download', $ticket) }}" 
                               class="block w-full glass text-center py-2.5 sm:py-3 rounded-lg hover-glow transition-all duration-300 font-semibold text-sm sm:text-base">
                                📥 Download E-Ticket
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="glass-dark rounded-2xl p-6 sm:p-8 md:p-12 text-center">
            <svg class="w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
            </svg>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-400 mb-2">Belum Ada Tiket</h3>
            <p class="text-sm sm:text-base text-gray-500 mb-6">Anda belum memiliki tiket. Pesan sekarang!</p>
            <a href="{{ route('user.films') }}" class="inline-block glass-dark px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg hover-glow neon-blue transition-all duration-300 font-semibold text-sm sm:text-base">
                Lihat Film
            </a>
        </div>
    @endif
</div>
@endsection
