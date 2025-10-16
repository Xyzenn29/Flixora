@extends('layouts.dashboard')

@section('title', 'Ulasan Saya')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="glass-dark rounded-xl p-4 border border-green-500/50 bg-green-500/10">
            <p class="text-green-400 text-sm sm:text-base">✓ {{ session('success') }}</p>
        </div>
    @endif
    
    @if($errors->any())
        <div class="glass-dark rounded-xl p-4 border border-red-500/50 bg-red-500/10">
            <p class="text-red-400 text-sm sm:text-base">✗ {{ $errors->first() }}</p>
        </div>
    @endif

    <!-- Header -->
    <div class="glass-dark rounded-2xl p-4 sm:p-6 md:p-8 neon-purple">
        <h1 class="text-2xl sm:text-3xl font-bold mb-2 bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">
            ⭐ Ulasan Saya
        </h1>
        <p class="text-sm sm:text-base text-gray-400">Bagikan pengalaman menonton Anda</p>
    </div>

    <!-- Reviews List -->
    @if($reviews->count() > 0)
        <div class="space-y-4">
            @foreach($reviews as $review)
                <div class="glass-dark rounded-2xl p-4 sm:p-5 md:p-6 hover-glow transition-all duration-300" data-aos="fade-up">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-4">
                        <div class="flex-1">
                            <h3 class="text-lg sm:text-xl font-bold text-purple-400 mb-2">{{ $review->film->title }}</h3>
                            <div class="flex items-center space-x-1.5 sm:space-x-2 mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                                <span class="text-xs sm:text-sm text-gray-400 ml-2">({{ $review->rating }}/5)</span>
                            </div>
                            <p class="text-sm sm:text-base text-gray-300 leading-relaxed">{{ $review->comment }}</p>
                            <p class="text-xs text-gray-500 mt-2">{{ $review->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick="editReview({{ $review->id }}, {{ $review->rating }}, '{{ addslashes($review->comment) }}')"
                                    class="glass px-3 py-2 rounded-lg hover-glow transition-all duration-300 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <form method="POST" action="{{ route('user.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="glass px-3 py-2 rounded-lg hover:bg-red-500/20 transition-all duration-300 text-sm">
                                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="glass-dark rounded-2xl p-6 sm:p-8 md:p-12 text-center">
            <svg class="w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
            </svg>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-400 mb-2">Belum Ada Ulasan</h3>
            <p class="text-sm sm:text-base text-gray-500 mb-6">Berikan ulasan untuk film yang telah Anda tonton</p>
            <a href="{{ route('user.tickets') }}" class="inline-block glass-dark px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg hover-glow neon-purple transition-all duration-300 font-semibold text-sm sm:text-base">
                Lihat Tiket Saya
            </a>
        </div>
    @endif
</div>

<!-- Edit Review Modal -->
<div id="editReviewModal" class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center hidden" onclick="closeEditModal(event)">
    <div class="glass-dark rounded-2xl p-6 sm:p-8 max-w-md w-full mx-4 neon-purple" onclick="event.stopPropagation()">
        <h3 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 text-purple-400">Edit Ulasan</h3>
        <form id="editReviewForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">Rating</label>
                <div class="flex items-center space-x-2" id="editStarRating">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" onclick="setEditRating({{ $i }})" class="star-btn focus:outline-none">
                            <svg class="w-8 sm:w-10 h-8 sm:h-10 text-gray-600 hover:text-yellow-400 transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="editRatingInput" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Komentar</label>
                <textarea name="comment" id="editCommentInput" rows="4" 
                          class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-300 text-white placeholder-gray-500 text-sm"
                          placeholder="Bagikan pengalaman Anda..."></textarea>
            </div>

            <div class="flex space-x-3">
                <button type="button" onclick="closeEditModal()" 
                        class="flex-1 glass px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg hover:bg-white/20 transition-all duration-300 font-semibold text-sm sm:text-base">
                    Batal
                </button>
                <button type="submit" 
                        class="flex-1 glass-dark px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg hover-glow neon-purple transition-all duration-300 font-semibold text-sm sm:text-base">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentEditRating = 0;

function editReview(id, rating, comment) {
    document.getElementById('editReviewModal').classList.remove('hidden');
    document.getElementById('editReviewForm').action = `/user/reviews/${id}`;
    document.getElementById('editCommentInput').value = comment;
    setEditRating(rating);
}

function setEditRating(rating) {
    currentEditRating = rating;
    document.getElementById('editRatingInput').value = rating;
    
    const stars = document.querySelectorAll('#editStarRating svg');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-600');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-600');
        }
    });
}

function closeEditModal(event) {
    if (!event || event.target === event.currentTarget) {
        document.getElementById('editReviewModal').classList.add('hidden');
    }
}
</script>
@endpush
