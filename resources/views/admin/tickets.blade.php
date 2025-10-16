@extends('layouts.dashboard')

@section('title', 'Kelola Tiket')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-8 neon-blue">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
            🎟️ Kelola Tiket
        </h1>
        <p class="text-gray-400">Monitor dan kelola pemesanan tiket</p>
    </div>

    <!-- Filter -->
    <div class="glass-dark rounded-xl p-4">
        <form method="GET" class="flex flex-wrap gap-4">
            <select name="status" class="glass px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 text-white">
                <option value="">Semua Status</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="glass px-6 py-2 rounded-lg hover-glow transition-all duration-300">
                Filter
            </button>
        </form>
    </div>

    <!-- Tickets Cards/Table -->
    @if($tickets->count() > 0)
        <!-- Desktop Table View -->
        <div class="hidden lg:block glass-dark rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="glass border-b border-white/10">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-cyan-400">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-cyan-400">User & Film</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-cyan-400">Jadwal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-cyan-400">Kursi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-cyan-400">Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-cyan-400">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-cyan-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                                <td class="px-4 py-3 text-sm text-gray-400">#{{ $ticket->id }}</td>
                                <td class="px-4 py-3">
                                    <p class="text-sm font-semibold text-white">{{ Str::limit($ticket->user->name, 20) }}</p>
                                    <p class="text-xs text-cyan-400 mb-1">{{ $ticket->film->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $ticket->user->email }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @if($ticket->showtime)
                                        <p class="text-xs text-gray-300">{{ \Carbon\Carbon::parse($ticket->showtime->date)->format('d M Y') }}</p>
                                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($ticket->showtime->time)->format('H:i') }}</p>
                                        <p class="text-xs text-gray-500">{{ $ticket->showtime->studio }}</p>
                                    @else
                                        <p class="text-xs text-gray-500">-</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold text-cyan-400">{{ $ticket->seat }}</td>
                                <td class="px-4 py-3 text-sm text-pink-400 font-semibold">Rp {{ number_format($ticket->price / 1000, 0) }}K</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold
                                        {{ $ticket->payment_status === 'paid' ? 'bg-green-500/20 text-green-400' : '' }}
                                        {{ $ticket->payment_status === 'pending' ? 'bg-yellow-500/20 text-yellow-400' : '' }}
                                        {{ $ticket->payment_status === 'cancelled' ? 'bg-red-500/20 text-red-400' : '' }}">
                                        {{ ucfirst($ticket->payment_status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- View Detail -->
                                        <a href="{{ route('admin.tickets.show', $ticket) }}" class="glass px-2 py-1.5 rounded-lg hover:bg-cyan-500/20 transition-all duration-300 text-xs" title="View Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>

                                        @if($ticket->payment_status === 'pending')
                                            <!-- Approve -->
                                            <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="payment_status" value="paid">
                                                <button type="submit" class="glass px-2 py-1.5 rounded-lg hover:bg-green-500/20 transition-all duration-300 text-xs" title="Approve" onclick="return confirm('Approve tiket ini?')">
                                                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif

                                        @if($ticket->payment_status === 'paid')
                                            <!-- Cancel -->
                                            <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="payment_status" value="cancelled">
                                                <button type="submit" class="glass px-2 py-1.5 rounded-lg hover:bg-yellow-500/20 transition-all duration-300 text-xs" title="Cancel" onclick="return confirm('Cancel tiket ini?')">
                                                    <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Delete -->
                                        <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="glass px-2 py-1.5 rounded-lg hover:bg-red-500/20 transition-all duration-300 text-xs" title="Delete" onclick="return confirm('Hapus tiket ini?')">
                                                <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden space-y-4">
            @foreach($tickets as $ticket)
                <div class="glass-dark rounded-xl p-4 space-y-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                    <!-- Header -->
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Ticket #{{ $ticket->id }}</p>
                            <h3 class="font-semibold text-white text-sm">{{ $ticket->user->name }}</h3>
                            <p class="text-xs text-gray-400">{{ $ticket->user->email }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $ticket->payment_status === 'paid' ? 'bg-green-500/20 text-green-400' : '' }}
                            {{ $ticket->payment_status === 'pending' ? 'bg-yellow-500/20 text-yellow-400' : '' }}
                            {{ $ticket->payment_status === 'cancelled' ? 'bg-red-500/20 text-red-400' : '' }}">
                            {{ ucfirst($ticket->payment_status) }}
                        </span>
                    </div>

                    <!-- Film Info -->
                    <div class="border-t border-white/10 pt-3">
                        <p class="text-sm font-semibold text-cyan-400 mb-2">{{ $ticket->film->title }}</p>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <p class="text-gray-500">Jadwal</p>
                                @if($ticket->showtime)
                                    <p class="text-gray-300">{{ \Carbon\Carbon::parse($ticket->showtime->date)->format('d M Y') }}</p>
                                    <p class="text-gray-400">{{ \Carbon\Carbon::parse($ticket->showtime->time)->format('H:i') }}</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-gray-500">Studio & Kursi</p>
                                <p class="text-gray-300">{{ $ticket->showtime->studio ?? '-' }}</p>
                                <p class="text-cyan-400 font-semibold">{{ $ticket->seat }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="border-t border-white/10 pt-3 space-y-2">
                        <p class="text-sm font-semibold text-pink-400">Rp {{ number_format($ticket->price, 0, ',', '.') }}</p>
                        
                        <div class="flex items-center gap-2">
                            <!-- View Detail -->
                            <a href="{{ route('admin.tickets.show', $ticket) }}" class="flex-1 glass px-3 py-2 rounded-lg hover:bg-cyan-500/20 transition-all duration-300 text-xs text-center">
                                👁️ Detail
                            </a>

                            @if($ticket->payment_status === 'pending')
                                <!-- Approve -->
                                <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="payment_status" value="paid">
                                    <button type="submit" class="w-full glass px-3 py-2 rounded-lg hover:bg-green-500/20 transition-all duration-300 text-xs" onclick="return confirm('Approve tiket ini?')">
                                        ✓ Approve
                                    </button>
                                </form>
                            @endif

                            @if($ticket->payment_status === 'paid')
                                <!-- Cancel -->
                                <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="payment_status" value="cancelled">
                                    <button type="submit" class="w-full glass px-3 py-2 rounded-lg hover:bg-yellow-500/20 transition-all duration-300 text-xs" onclick="return confirm('Cancel tiket ini?')">
                                        ✕ Cancel
                                    </button>
                                </form>
                            @endif

                            <!-- Delete -->
                            <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="glass px-3 py-2 rounded-lg hover:bg-red-500/20 transition-all duration-300 text-xs" onclick="return confirm('Hapus tiket ini?')">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $tickets->links() }}
        </div>
    @else
        <div class="glass-dark rounded-2xl p-12 text-center">
            <svg class="w-24 h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
            </svg>
            <h3 class="text-2xl font-bold text-gray-400 mb-2">Belum Ada Tiket</h3>
            <p class="text-gray-500">Tiket akan muncul setelah user melakukan pemesanan</p>
        </div>
    @endif
</div>
@endsection
