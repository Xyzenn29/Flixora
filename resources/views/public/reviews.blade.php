@extends('layouts.app')

@section('title', 'Semua Ulasan')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-purple-900 via-gray-900 to-black"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxwYXRoIGQ9Ik0zNiAxOGMzLjMxIDAgNiAyLjY5IDYgNnMtMi42OSA2LTYgNi02LTIuNjktNi02IDIuNjktNiA2LTZ6TTI0IDM2YzMuMzEgMCA2IDIuNjkgNiA2cy0yLjY5IDYtNiA2LTYtMi42OS02LTYgMi42OS02IDYtNnoiIHN0cm9rZT0iIzY2NiIgc3Ryb2tlLXdpZHRoPSIuNSIvPjwvZz48L3N2Zz4=')] animate-pulse"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-6 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-6xl font-bold mb-4 bg-gradient-to-r from-purple-400 via-pink-400 to-cyan-400 bg-clip-text text-transparent">
            ⭐ Semua Ulasan
        </h1>
        <p class="text-xl text-gray-300 max-w-2xl mx-auto">
            Lihat apa yang dikatakan penonton lain tentang film-film kami
        </p>
    </div>
</section>

<!-- Main Content -->
<section class="relative z-10 container mx-auto px-6 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Reviews List -->
        <div class="lg:col-span-2 space-y-6">
            @if($reviews->count() > 0)
                @foreach($reviews as $review)
                    <div class="glass-dark rounded-2xl p-4 sm:p-6 hover-glow transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <!-- Review Header -->
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold overflow-hidden">
                                        @if($review->user->photo)
                                            <img src="{{ asset('storage/' . $review->user->photo) }}" alt="{{ $review->user->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-white">{{ $review->user->name }}</h4>
                                        <p class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Film Info -->
                        <div class="mb-3">
                            <h3 class="text-lg sm:text-xl font-bold text-purple-400">{{ $review->film->title }}</h3>
                            <p class="text-xs sm:text-sm text-gray-400">{{ $review->film->genre }} • {{ $review->film->year }}</p>
                        </div>

                        <!-- Rating -->
                        <div class="flex items-center space-x-1.5 mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="text-sm text-gray-400 ml-2">({{ $review->rating }}/5)</span>
                        </div>

                        <!-- Comment -->
                        @if($review->comment)
                            <p class="text-sm sm:text-base text-gray-300 leading-relaxed">{{ $review->comment }}</p>
                        @else
                            <p class="text-sm text-gray-500 italic">Tidak ada komentar</p>
                        @endif
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $reviews->links() }}
                </div>
            @else
                <div class="glass-dark rounded-2xl p-8 sm:p-12 text-center">
                    <svg class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-400 mb-2">Belum Ada Ulasan</h3>
                    <p class="text-sm sm:text-base text-gray-500">Jadilah yang pertama memberikan ulasan!</p>
                </div>
            @endif
        </div>

        <!-- Sidebar - Top Reviewed Films -->
        <div class="lg:col-span-1">
            <div class="glass-dark rounded-2xl p-6 sticky top-24" data-aos="fade-left">
                <h3 class="text-xl font-bold mb-6 bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent flex items-center gap-2">
                    <svg class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Film Paling Banyak Diulas
                </h3>

                @if($topReviewedFilms->count() > 0)
                    <div class="space-y-4">
                        @foreach($topReviewedFilms as $index => $film)
                            <div class="glass rounded-lg p-4 hover-glow transition-all duration-300">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center font-bold text-white">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-white text-sm truncate">{{ $film->title }}</h4>
                                        <p class="text-xs text-gray-400 mt-1">{{ $film->genre }}</p>
                                        <div class="flex items-center gap-2 mt-2">
                                            <div class="flex items-center">
                                                @php
                                                    $avgRating = $film->averageRating();
                                                @endphp
                                                @if($avgRating)
                                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                    <span class="text-xs text-gray-300 ml-1">{{ number_format($avgRating, 1) }}</span>
                                                @endif
                                            </div>
                                            <span class="text-xs text-purple-400">
                                                {{ $film->reviews_count }} ulasan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500 text-center py-4">Belum ada film yang diulas</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
