@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="relative min-h-screen h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 overflow-hidden" 
     style="background-image: url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1920&h=1080&fit=crop&blur=3'); background-size: cover; background-position: center; background-attachment: fixed;">
    
    <!-- Transparent Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#0f0f1b]/50 via-[#1a1a2e]/40 to-[#0f0f1b]/60"></div>
    
    <!-- Login Form -->
    <div class="relative z-10 max-w-md w-full fade-in">
        <div class="backdrop-blur-2xl bg-white/5 border border-white/10 rounded-2xl shadow-2xl shadow-cyan-500/20 hover-glow transition-all duration-300 max-h-[90vh] overflow-y-auto scrollbar-hidden">
            <div class="p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <svg class="w-16 h-16 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                    Welcome Back
                </h2>
                <p class="mt-2 text-gray-400">Sign in to your CineVerse account</p>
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

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           value="{{ old('email') }}"
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="your@email.com">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="w-full glass px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300 text-white placeholder-gray-500"
                           placeholder="••••••••">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" 
                               class="w-4 h-4 rounded border-gray-600 bg-gray-700 focus:ring-cyan-400 focus:ring-offset-gray-800">
                        <label for="remember" class="ml-2 text-sm text-gray-400">Remember me</label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full glass-dark py-3 rounded-lg font-semibold hover-glow neon-blue transition-all duration-300 transform hover:scale-105">
                    Sign In
                </button>
            </form>

            <!-- Links -->
            <div class="mt-6 text-center space-y-2">
                <p class="text-sm text-gray-400">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold transition-colors">
                        Register here
                    </a>
                </p>
                <a href="{{ route('home') }}" class="block text-sm text-gray-500 hover:text-gray-400 transition-colors">
                    ← Back to Home
                </a>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-6 glass bg-blue-500/10 border border-blue-500/30 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-2">Demo Credentials:</p>
                <div class="text-xs space-y-1 text-gray-300">
                    <p><strong>Admin:</strong> admin@gmail.com / admin123</p>
                    <p><strong>User:</strong> user@gmail.com / user123</p>
                </div>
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
