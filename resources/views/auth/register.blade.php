@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="relative min-h-screen h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 overflow-hidden" 
     style="background-image: url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?w=1920&h=1080&fit=crop&blur=3'); background-size: cover; background-position: center; background-attachment: fixed;">
    
    <!-- Transparent Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#0f0f1b]/50 via-[#1a1a2e]/40 to-[#0f0f1b]/60"></div>
    
    <!-- Register Form -->
    <div class="relative z-10 max-w-md w-full fade-in">
        <div class="backdrop-blur-2xl bg-white/5 border border-white/10 rounded-2xl shadow-2xl shadow-pink-500/20 hover-glow transition-all duration-300 max-h-[90vh] overflow-y-auto scrollbar-hidden">
            <div class="p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <svg class="w-16 h-16 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold bg-gradient-to-r from-pink-500 to-cyan-400 bg-clip-text text-transparent">
                    Create Account
                </h2>
                <p class="mt-2 text-gray-400">Join CineVerse today</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="glass bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6">
                    <ul class="text-sm text-red-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Full Name</label>
                    <input id="name" name="name" type="text" autocomplete="name" required 
                           value="{{ old('name') }}"
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="John Doe">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           value="{{ old('email') }}"
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="your@email.com">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="••••••••">
                    <p class="mt-1 text-xs text-gray-500">Minimum 8 characters</p>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="••••••••">
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full glass-dark py-3 rounded-lg font-semibold hover-glow neon-pink transition-all duration-300 transform hover:scale-105">
                    Create Account
                </button>
            </form>

            <!-- Links -->
            <div class="mt-6 text-center space-y-2">
                <p class="text-sm text-gray-400">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-pink-400 hover:text-pink-300 font-semibold transition-colors">
                        Sign in here
                    </a>
                </p>
                <a href="{{ route('home') }}" class="block text-sm text-gray-500 hover:text-gray-400 transition-colors">
                    ← Back to Home
                </a>
            </div>
            </div>
        </div>
    </div>
</div>

<style>
    .scrollbar-hidden::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hidden {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endsection
