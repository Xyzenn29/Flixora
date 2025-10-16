@extends('layouts.dashboard')

@section('title', 'Kelola Film')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-8 neon-blue flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                🎬 Kelola Film
            </h1>
            <p class="text-gray-400">Tambah, edit, dan hapus film</p>
        </div>
        <a href="{{ route('admin.films.create') }}" class="glass-dark px-6 py-3 rounded-lg hover-glow neon-blue transition-all duration-300 font-semibold">
            + Tambah Film Baru
        </a>
    </div>

    <!-- Films Table -->
    @if($films->count() > 0)
        <div class="glass-dark rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="glass border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-cyan-400">Poster</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-cyan-400">Judul</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-cyan-400">Genre</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-cyan-400">Durasi</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-cyan-400">Tahun</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-cyan-400">Rating</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-cyan-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($films as $film)
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                <td class="px-6 py-4">
                                    <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-16 h-24 object-cover rounded-lg shadow-lg">
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-white">{{ $film->title }}</p>
                                    <p class="text-sm text-gray-400">{{ Str::limit($film->synopsis, 50) }}</p>
                                </td>
                                <td class="px-6 py-4 text-gray-300">{{ $film->genre }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $film->duration }} min</td>
                                <td class="px-6 py-4 text-gray-300">{{ $film->year }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $avgRating = $film->averageRating();
                                    @endphp
                                    @if($avgRating)
                                        <div class="flex items-center space-x-1">
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            <span class="text-sm text-gray-300">{{ number_format($avgRating, 1) }}</span>
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin.films.edit', $film) }}" class="glass px-3 py-2 rounded-lg hover-glow transition-all duration-300">
                                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.films.destroy', $film) }}" class="delete-form" data-title="{{ $film->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete(this)" class="glass px-3 py-2 rounded-lg hover:bg-red-500/20 transition-all duration-300">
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
    @else
        <div class="glass-dark rounded-2xl p-12 text-center">
            <svg class="w-24 h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
            </svg>
            <h3 class="text-2xl font-bold text-gray-400 mb-2">Belum Ada Film</h3>
            <p class="text-gray-500 mb-6">Tambahkan film pertama Anda</p>
            <a href="{{ route('admin.films.create') }}" class="inline-block glass-dark px-8 py-3 rounded-lg hover-glow neon-blue transition-all duration-300 font-semibold">
                + Tambah Film Baru
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(button) {
    const form = button.closest('.delete-form');
    const title = form.dataset.title;
    
    Swal.fire({
        title: 'Hapus Film?',
        text: `Apakah Anda yakin ingin menghapus "${title}"?`,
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
