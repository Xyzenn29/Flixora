@extends('layouts.dashboard')

@section('title', 'Tambah Film Baru')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-8 neon-blue">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
            ➕ Tambah Film Baru
        </h1>
        <p class="text-gray-400">Lengkapi form berikut untuk menambahkan film</p>
    </div>

    <!-- Form -->
    <div class="glass-dark rounded-2xl p-8">
        <form method="POST" action="{{ route('admin.films.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Judul Film *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="Masukkan judul film">
                </div>

                <!-- Genre -->
                <div>
                    <label for="genre" class="block text-sm font-medium text-gray-300 mb-2">Genre *</label>
                    <input type="text" name="genre" id="genre" value="{{ old('genre') }}" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="Action, Drama, Sci-Fi, dll">
                </div>

                <!-- Duration -->
                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-300 mb-2">Durasi (menit) *</label>
                    <input type="number" name="duration" id="duration" value="{{ old('duration') }}" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="120">
                </div>

                <!-- Year -->
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-300 mb-2">Tahun Rilis *</label>
                    <input type="number" name="year" id="year" value="{{ old('year', date('Y')) }}" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="2025">
                </div>

                <!-- Poster Image -->
                <div class="md:col-span-2">
                    <label for="poster" class="block text-sm font-medium text-gray-300 mb-2">Poster Film *</label>
                    <input type="file" name="poster" id="poster" accept="image/*" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-cyan-500/20 file:text-cyan-400 hover:file:bg-cyan-500/30 file:cursor-pointer"
                           onchange="previewPoster(event)">
                    <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, WEBP (Max: 2MB)</p>
                    
                    <!-- Image Preview -->
                    <div id="posterPreview" class="mt-4 hidden">
                        <p class="text-sm text-gray-400 mb-2">Preview:</p>
                        <img id="posterImage" src="" alt="Preview" class="w-40 h-56 object-cover rounded-lg shadow-lg">
                    </div>
                </div>

                <!-- Trailer URL -->
                <div class="md:col-span-2">
                    <label for="trailer_url" class="block text-sm font-medium text-gray-300 mb-2">URL Trailer</label>
                    <input type="url" name="trailer_url" id="trailer_url" value="{{ old('trailer_url') }}"
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="https://youtube.com/watch?v=...">
                </div>

                <!-- Synopsis -->
                <div class="md:col-span-2">
                    <label for="synopsis" class="block text-sm font-medium text-gray-300 mb-2">Sinopsis *</label>
                    <textarea name="synopsis" id="synopsis" rows="5" required
                              class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                              placeholder="Ceritakan tentang film ini...">{{ old('synopsis') }}</textarea>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-4 mt-8">
                <a href="{{ route('admin.films') }}" class="flex-1 glass text-center py-3 rounded-lg hover:bg-white/20 transition-all duration-300 font-semibold">
                    Batal
                </a>
                <button type="submit" class="flex-1 glass-dark py-3 rounded-lg hover-glow neon-blue transition-all duration-300 font-semibold">
                    💾 Simpan Film
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewPoster(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('posterPreview');
    const image = document.getElementById('posterImage');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            image.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('hidden');
    }
}
</script>
@endpush
