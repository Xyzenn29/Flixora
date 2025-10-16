@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-8 neon-blue">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
            ⚙️ Pengaturan Akun
        </h1>
        <p class="text-gray-400">Kelola informasi akun Anda</p>
    </div>

    <!-- Settings Form -->
    <div class="glass-dark rounded-2xl p-8">
        <form method="POST" action="{{ route('user.settings.update') }}" enctype="multipart/form-data">
            @csrf

            <!-- Profile Photo -->
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-300 mb-4">Foto Profil</label>
                <div class="flex items-center space-x-6">
                    <div id="photoPreview" class="w-24 h-24 rounded-full bg-gradient-to-r from-cyan-400 to-pink-500 flex items-center justify-center overflow-hidden ring-4 ring-cyan-400/30">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full object-cover" id="currentPhoto">
                        @else
                            <span class="text-3xl font-bold" id="initialLetter">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div>
                        <input type="file" name="photo" id="photo" accept="image/*" class="hidden" onchange="previewPhoto(this)">
                        <label for="photo" class="glass px-6 py-2 rounded-lg hover-glow transition-all duration-300 cursor-pointer inline-block">
                            Ganti Foto
                        </label>
                        <p class="text-xs text-gray-500 mt-2">JPG, PNG atau GIF (Max. 2MB)</p>
                        <p id="fileName" class="text-xs text-cyan-400 mt-1"></p>
                    </div>
                </div>
            </div>

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500">
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500">
            </div>

            <!-- Password Section -->
            <div class="glass rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-cyan-400 mb-4">Ubah Password</h3>
                <p class="text-sm text-gray-400 mb-4">Kosongkan jika tidak ingin mengubah password</p>

                <div class="space-y-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-300 mb-2">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password"
                               class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                               placeholder="••••••••">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password Baru</label>
                        <input type="password" name="password" id="password"
                               class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                               placeholder="••••••••">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                               placeholder="••••••••">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full glass-dark py-4 rounded-lg hover-glow neon-blue transition-all duration-300 font-semibold transform hover:scale-105">
                💾 Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- Account Info -->
    <div class="glass-dark rounded-2xl p-8">
        <h3 class="text-lg font-bold text-pink-400 mb-4">Informasi Akun</h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between glass rounded-lg p-4">
                <span class="text-gray-400">Member sejak</span>
                <span class="font-semibold">{{ $user->created_at->format('d M Y') }}</span>
            </div>
            <div class="flex items-center justify-between glass rounded-lg p-4">
                <span class="text-gray-400">Role</span>
                <span class="font-semibold capitalize">{{ $user->role }}</span>
            </div>
            <div class="flex items-center justify-between glass rounded-lg p-4">
                <span class="text-gray-400">Terakhir update</span>
                <span class="font-semibold">{{ $user->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        background: '#1a1a2e',
        color: '#fff',
        confirmButtonColor: '#22d3ee',
        customClass: {
            popup: 'glass-dark border border-white/10',
        }
    });
</script>
@endif

@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        html: '@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach',
        background: '#1a1a2e',
        color: '#fff',
        confirmButtonColor: '#ef4444',
        customClass: {
            popup: 'glass-dark border border-white/10',
        }
    });
</script>
@endif
<script>
function previewPhoto(input) {
    const file = input.files[0];
    const fileNameDisplay = document.getElementById('fileName');
    const photoPreview = document.getElementById('photoPreview');
    
    if (file) {
        // Display file name
        fileNameDisplay.textContent = '📷 ' + file.name;
        
        // Check file size (2MB max)
        if (file.size > 2048000) {
            alert('File terlalu besar! Maksimal 2MB.');
            input.value = '';
            fileNameDisplay.textContent = '';
            return;
        }
        
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            photoPreview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover" id="previewImage">`;
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
