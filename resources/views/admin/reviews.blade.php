@extends('layouts.dashboard')

@section('title', 'Moderasi Ulasan')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header with Stats -->
    <div class="glass-dark rounded-2xl p-4 sm:p-6 md:p-8 neon-purple">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold mb-2 bg-gradient-to-r from-yellow-400 to-pink-500 bg-clip-text text-transparent">
                    ⭐ Moderasi Ulasan
                </h1>
                <p class="text-sm sm:text-base text-gray-400">Monitor dan kelola ulasan pengguna</p>
            </div>
            <div class="glass rounded-lg px-4 sm:px-6 py-3 text-center">
                <p class="text-xs sm:text-sm text-gray-400">Total Ulasan</p>
                <p class="text-2xl sm:text-3xl font-bold text-yellow-400">{{ $totalReviews }}</p>
            </div>
        </div>
    </div>

    <!-- Top Reviewed Films -->
    @if($topReviewedFilms->count() > 0)
    <div class="glass-dark rounded-2xl p-4 sm:p-6 md:p-8">
        <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 text-purple-400 flex items-center gap-2">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
            </svg>
            Film Paling Banyak Diulas
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($topReviewedFilms as $film)
                <div class="glass rounded-lg p-4 hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-white truncate">{{ $film->title }}</h3>
                            <p class="text-xs sm:text-sm text-gray-400 mt-1">{{ $film->genre }} • {{ $film->year }}</p>
                            <div class="flex items-center gap-4 mt-3">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span class="text-sm text-gray-300">{{ number_format($film->averageRating(), 1) }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                    </svg>
                                    <span class="text-sm font-semibold text-purple-400">{{ $film->reviews_count }} ulasan</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center font-bold text-white text-sm">
                            {{ $loop->iteration }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- All Reviews List -->
    <div class="glass-dark rounded-2xl p-4 sm:p-6 md:p-8">
        <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 text-yellow-400">Semua Ulasan</h2>

        @if($reviews->count() > 0)
            <div class="space-y-4">
                @foreach($reviews as $review)
                    <div class="glass rounded-xl p-4 sm:p-6 hover-glow transition-all duration-300" data-aos="fade-up">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 sm:space-x-4 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-cyan-400 to-pink-500 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                        @if($review->user->photo)
                                            <img src="{{ asset('storage/' . $review->user->photo) }}" alt="{{ $review->user->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-lg font-bold">{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-white truncate">{{ $review->user->name }}</p>
                                        <p class="text-xs sm:text-sm text-gray-400">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <h3 class="text-lg sm:text-xl font-bold text-yellow-400 mb-2">{{ $review->film->title }}</h3>
                                <div class="flex items-center space-x-1.5 mb-3">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                    <span class="text-xs sm:text-sm text-gray-400 ml-2">({{ $review->rating }}/5)</span>
                                </div>
                                @if($review->comment)
                                    <p class="text-sm sm:text-base text-gray-300 leading-relaxed">{{ $review->comment }}</p>
                                @else
                                    <p class="text-sm text-gray-500 italic">Tidak ada komentar</p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="delete-review-form flex-shrink-0" data-user="{{ $review->user->name }}" data-film="{{ $review->film->title }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteReview(this)" class="glass px-3 py-2 rounded-lg hover:bg-red-500/20 transition-all duration-300">
                                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $reviews->links() }}
            </div>
        @else
            <div class="glass rounded-xl p-8 sm:p-12 text-center">
                <svg class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
                <p class="text-gray-400 text-sm sm:text-base">Belum ada ulasan untuk dimoderasi</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDeleteReview(button) {
    const form = button.closest('.delete-review-form');
    const user = form.dataset.user;
    const film = form.dataset.film;
    
    Swal.fire({
        title: 'Hapus Ulasan?',
        html: `Apakah Anda yakin ingin menghapus ulasan dari <strong>${user}</strong> untuk film "${film}"?`,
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
