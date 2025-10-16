@extends('layouts.dashboard')

@section('title', 'Pesan Tiket')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in" x-data="bookingApp()">
    <!-- Film Info -->
    <div class="glass-dark rounded-2xl overflow-hidden neon-blue">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-8">
            <div class="md:col-span-1">
                <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full rounded-xl shadow-2xl">
            </div>
            <div class="md:col-span-2 flex flex-col justify-center">
                <h1 class="text-4xl font-bold mb-4 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                    {{ $film->title }}
                </h1>
                <div class="flex flex-wrap gap-4 mb-4 text-sm">
                    <span class="glass px-3 py-1 rounded-full">{{ $film->genre }}</span>
                    <span class="glass px-3 py-1 rounded-full">{{ $film->duration }} min</span>
                    <span class="glass px-3 py-1 rounded-full">{{ $film->year }}</span>
                </div>
                <p class="text-gray-300 mb-4">{{ $film->synopsis }}</p>
            </div>
        </div>
    </div>

    <!-- Booking Form -->
    <div class="glass-dark rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-cyan-400 mb-6">Pilih Jadwal & Kursi</h2>

        <form method="POST" action="{{ route('user.tickets.store') }}" @submit.prevent="submitBooking">
            @csrf
            <input type="hidden" name="film_id" value="{{ $film->id }}">
            <input type="hidden" name="showtime_id" x-model="selectedShowtime">
            <input type="hidden" name="seat" x-model="selectedSeat">

            <!-- Showtime Selection -->
            <div class="mb-8">
                <label class="block text-lg font-semibold text-gray-300 mb-4">1. Pilih Jadwal Tayang</label>
                @if($showtimes->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($showtimes as $showtime)
                            <button type="button" 
                                    @click="selectShowtime({{ $showtime->id }})"
                                    :class="selectedShowtime === {{ $showtime->id }} ? 'neon-blue' : ''"
                                    class="glass p-4 rounded-lg hover-glow transition-all duration-300 text-left">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-cyan-400 font-semibold">{{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }}</span>
                                    <span class="text-sm text-gray-400">{{ $showtime->studio }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-bold">{{ \Carbon\Carbon::parse($showtime->time)->format('H:i') }}</span>
                                    <span class="text-pink-400 font-semibold">Rp {{ number_format($showtime->price, 0, ',', '.') }}</span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400">Belum ada jadwal tersedia untuk film ini.</p>
                @endif
            </div>

            <!-- Seat Selection -->
            <div class="mb-8" x-show="selectedShowtime" x-transition>
                <label class="block text-lg font-semibold text-gray-300 mb-4">2. Pilih Kursi</label>
                
                <!-- Screen -->
                <div class="glass rounded-lg p-4 mb-6 text-center">
                    <div class="w-full h-2 bg-gradient-to-r from-cyan-400 via-blue-500 to-pink-500 rounded-full mb-2"></div>
                    <p class="text-sm text-gray-400">LAYAR</p>
                </div>

                <!-- Seat Map -->
                <div class="glass rounded-lg p-6 mb-4">
                    <div class="max-w-2xl mx-auto">
                        <template x-for="row in seatRows" :key="row">
                            <div class="flex justify-center items-center mb-3">
                                <span class="w-8 text-center text-gray-400 font-semibold" x-text="row"></span>
                                <div class="flex space-x-2 mx-4">
                                    <template x-for="col in seatCols" :key="col">
                                        <button type="button"
                                                @click="selectSeat(row + col)"
                                                :disabled="bookedSeats.includes(row + col)"
                                                :class="{
                                                    'bg-gray-600 cursor-not-allowed': bookedSeats.includes(row + col),
                                                    'neon-blue': selectedSeat === row + col,
                                                    'hover-glow': !bookedSeats.includes(row + col)
                                                }"
                                                class="w-10 h-10 glass rounded-lg transition-all duration-300 text-sm font-semibold"
                                                x-text="col">
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Legend -->
                <div class="flex justify-center space-x-6 text-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 glass rounded"></div>
                        <span class="text-gray-400">Tersedia</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 glass rounded neon-blue"></div>
                        <span class="text-gray-400">Dipilih</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-gray-600 rounded"></div>
                        <span class="text-gray-400">Terisi</span>
                    </div>
                </div>
            </div>

            <!-- Booking Summary -->
            <div class="glass rounded-lg p-6 mb-6" x-show="selectedSeat" x-transition>
                <h3 class="text-xl font-bold text-cyan-400 mb-4">Ringkasan Pemesanan</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Film</span>
                        <span class="font-semibold">{{ $film->title }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Kursi</span>
                        <span class="font-semibold text-cyan-400" x-text="selectedSeat"></span>
                    </div>
                    <div class="flex justify-between border-t border-white/10 pt-3">
                        <span class="text-gray-400">Total Harga</span>
                        <span class="text-2xl font-bold text-pink-400" x-text="'Rp ' + selectedPrice.toLocaleString('id-ID')"></span>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    :disabled="!selectedSeat"
                    :class="selectedSeat ? 'neon-blue hover-glow' : 'opacity-50 cursor-not-allowed'"
                    class="w-full glass-dark py-4 rounded-lg transition-all duration-300 font-semibold transform hover:scale-105">
                🎫 Pesan Tiket Sekarang
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function bookingApp() {
    return {
        selectedShowtime: null,
        selectedSeat: null,
        selectedPrice: 0,
        bookedSeats: [],
        seatRows: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'],
        seatCols: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
        
        async selectShowtime(showtimeId) {
            this.selectedShowtime = showtimeId;
            this.selectedSeat = null;
            this.bookedSeats = [];
            
            // Fetch booked seats
            try {
                const response = await fetch(`/user/showtimes/${showtimeId}/booked-seats`);
                const data = await response.json();
                this.bookedSeats = data;
            } catch (error) {
                console.error('Error fetching booked seats:', error);
            }
            
            // Get price
            const showtimes = @json($showtimes);
            const showtime = showtimes.find(s => s.id === showtimeId);
            if (showtime) {
                this.selectedPrice = showtime.price;
            }
        },
        
        selectSeat(seat) {
            if (!this.bookedSeats.includes(seat)) {
                this.selectedSeat = seat;
            }
        },
        
        async submitBooking(event) {
            if (!this.selectedShowtime || !this.selectedSeat) {
                alert('Pilih jadwal dan kursi terlebih dahulu');
                return;
            }
            
            event.target.submit();
        }
    }
}
</script>
@endpush
