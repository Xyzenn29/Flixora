@extends('layouts.dashboard')

@section('title', 'Kelola Jadwal Tayang')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in" id="showtimesContainer">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-8 neon-purple flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">
                🕐 Kelola Jadwal Tayang
            </h1>
            <p class="text-gray-400">Atur jadwal penayangan film</p>
        </div>
        <button onclick="openAddModal()" 
                class="glass-dark px-6 py-3 rounded-lg hover-glow neon-purple transition-all duration-300 font-semibold">
            + Tambah Jadwal
        </button>
    </div>

    <!-- Showtimes by Film -->
    @if($films->count() > 0)
        @foreach($films as $film)
            <div class="glass-dark rounded-2xl p-6" data-aos="fade-up">
                <div class="flex items-center space-x-4 mb-4 pb-4 border-b border-white/10">
                    <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-16 h-20 object-cover rounded-lg">
                    <div>
                        <h3 class="text-xl font-bold text-purple-400">{{ $film->title }}</h3>
                        <p class="text-sm text-gray-400">{{ $film->genre }} • {{ $film->duration }} min</p>
                    </div>
                </div>

                @if($film->showtimes->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($film->showtimes as $showtime)
                            <div class="glass rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-cyan-400 font-semibold">{{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }}</span>
                                    <span class="text-sm text-gray-400">{{ $showtime->studio }}</span>
                                </div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-2xl font-bold">{{ \Carbon\Carbon::parse($showtime->time)->format('H:i') }}</span>
                                    <span class="text-pink-400 font-semibold">Rp {{ number_format($showtime->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="openEditModal({{ $showtime->id }}, '{{ $showtime->date }}', '{{ $showtime->time }}', '{{ $showtime->studio }}', {{ $showtime->price }})" 
                                            class="flex-1 glass px-3 py-2 rounded-lg hover-glow transition-all duration-300 text-sm">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.showtimes.destroy', $showtime) }}" class="delete-showtime-form" data-date="{{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }}" data-time="{{ \Carbon\Carbon::parse($showtime->time)->format('H:i') }}" data-studio="{{ $showtime->studio }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteShowtime(this)" class="glass px-3 py-2 rounded-lg hover:bg-red-500/20 transition-all duration-300 text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-center py-4">Belum ada jadwal untuk film ini</p>
                @endif
            </div>
        @endforeach
    @else
        <div class="glass-dark rounded-2xl p-12 text-center">
            <p class="text-gray-400">Tambahkan film terlebih dahulu sebelum menambah jadwal</p>
        </div>
    @endif
</div>

<!-- Add Showtime Modal -->
<div id="addModal" class="fixed inset-0 bg-black/70 z-[9999] flex items-center justify-center hidden" onclick="closeAddModal()">
    <div class="glass-dark rounded-2xl p-8 max-w-md w-full mx-4 neon-purple relative z-[10000]" onclick="event.stopPropagation()" style="background: rgba(26, 26, 46, 0.95); backdrop-filter: blur(20px);">
        <h3 class="text-2xl font-bold mb-6 text-purple-400">Tambah Jadwal Tayang</h3>
        <form method="POST" action="{{ route('admin.showtimes.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Film</label>
                    <select name="film_id" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white">
                        @foreach($films as $film)
                            <option value="{{ $film->id }}">{{ $film->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal</label>
                    <input type="date" name="date" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Waktu</label>
                    <input type="time" name="time" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Studio</label>
                    <input type="text" name="studio" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white" placeholder="Studio 1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Harga (Rp)</label>
                    <input type="number" name="price" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white" placeholder="50000">
                </div>
            </div>
            <div class="flex space-x-3 mt-6">
                <button type="button" onclick="closeAddModal()" class="flex-1 glass px-6 py-3 rounded-lg hover:bg-white/20 transition-all duration-300 font-semibold">
                    Batal
                </button>
                <button type="submit" class="flex-1 glass-dark px-6 py-3 rounded-lg hover-glow neon-purple transition-all duration-300 font-semibold">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Showtime Modal -->
<div id="editModal" class="fixed inset-0 bg-black/70 z-[9999] flex items-center justify-center hidden" onclick="closeEditModal()">
    <div class="glass-dark rounded-2xl p-8 max-w-md w-full mx-4 neon-purple relative z-[10000]" onclick="event.stopPropagation()" style="background: rgba(26, 26, 46, 0.95); backdrop-filter: blur(20px);">
        <h3 class="text-2xl font-bold mb-6 text-purple-400">Edit Jadwal Tayang</h3>
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal</label>
                    <input type="date" name="date" id="editDate" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Waktu</label>
                    <input type="time" name="time" id="editTime" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Studio</label>
                    <input type="text" name="studio" id="editStudio" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Harga (Rp)</label>
                    <input type="number" name="price" id="editPrice" required class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white">
                </div>
            </div>
            <div class="flex space-x-3 mt-6">
                <button type="button" onclick="closeEditModal()" class="flex-1 glass px-6 py-3 rounded-lg hover:bg-white/20 transition-all duration-300 font-semibold">
                    Batal
                </button>
                <button type="submit" class="flex-1 glass-dark px-6 py-3 rounded-lg hover-glow neon-purple transition-all duration-300 font-semibold">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Debug: Check if Alpine is loaded
        console.log('Alpine.js loaded:', typeof Alpine !== 'undefined');
    });
</script>

<script>
// Modal Functions
function openAddModal() {
    console.log('Opening Add Modal');
    document.getElementById('addModal').classList.remove('hidden');
}

function closeAddModal() {
    console.log('Closing Add Modal');
    document.getElementById('addModal').classList.add('hidden');
}

function openEditModal(id, date, time, studio, price) {
    console.log('Opening Edit Modal for ID:', id);
    
    // Set form action
    document.getElementById('editForm').action = `/admin/showtimes/${id}`;
    
    // Set field values
    document.getElementById('editDate').value = date;
    document.getElementById('editTime').value = time;
    document.getElementById('editStudio').value = studio;
    document.getElementById('editPrice').value = price;
    
    // Show modal
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    console.log('Closing Edit Modal');
    document.getElementById('editModal').classList.add('hidden');
}

// Close modals with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddModal();
        closeEditModal();
    }
});

function confirmDeleteShowtime(button) {
    const form = button.closest('.delete-showtime-form');
    const date = form.dataset.date;
    const time = form.dataset.time;
    const studio = form.dataset.studio;
    
    Swal.fire({
        title: 'Hapus Jadwal?',
        html: `Apakah Anda yakin ingin menghapus jadwal<br><strong>${date} - ${time}</strong><br>Studio: ${studio}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: '#1a1a2e',
        color: '#fff',
        customClass: {
            popup: 'glass-dark border border-white/10',
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
</script>
@endpush
