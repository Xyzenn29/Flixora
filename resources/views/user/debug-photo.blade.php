@extends('layouts.dashboard')

@section('title', 'Debug Photo')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <div class="glass-dark rounded-2xl p-8">
        <h1 class="text-2xl font-bold mb-6 text-cyan-400">🔍 Debug Photo Information</h1>
        
        <div class="space-y-4">
            <!-- Auth User Photo -->
            <div class="glass rounded-lg p-4">
                <h3 class="font-bold text-white mb-2">Auth User Photo:</h3>
                <p class="text-gray-300">{{ auth()->user()->photo ?? 'NULL' }}</p>
            </div>
            
            <!-- Fresh User Photo -->
            <div class="glass rounded-lg p-4">
                <h3 class="font-bold text-white mb-2">Fresh DB Query Photo:</h3>
                <p class="text-gray-300">{{ \App\Models\User::find(auth()->id())->photo ?? 'NULL' }}</p>
            </div>
            
            <!-- User ID -->
            <div class="glass rounded-lg p-4">
                <h3 class="font-bold text-white mb-2">User ID:</h3>
                <p class="text-gray-300">{{ auth()->id() }}</p>
            </div>
            
            <!-- File Exists Check -->
            @php
                $photoPath = auth()->user()->photo;
            @endphp
            <div class="glass rounded-lg p-4">
                <h3 class="font-bold text-white mb-2">File Exists in Storage:</h3>
                <p class="text-gray-300">
                    @if($photoPath && \Storage::disk('public')->exists($photoPath))
                        ✅ YES - File exists at: {{ $photoPath }}
                    @else
                        ❌ NO - File does not exist
                    @endif
                </p>
            </div>
            
            <!-- Full Image Path -->
            <div class="glass rounded-lg p-4">
                <h3 class="font-bold text-white mb-2">Full Asset Path:</h3>
                <p class="text-gray-300">{{ $photoPath ? asset('storage/' . $photoPath) : 'NULL' }}</p>
            </div>
            
            <!-- Preview -->
            @if($photoPath)
            <div class="glass rounded-lg p-4">
                <h3 class="font-bold text-white mb-2">Image Preview:</h3>
                <img src="{{ asset('storage/' . $photoPath) }}" alt="Profile" class="w-32 h-32 rounded-full object-cover">
            </div>
            @endif
            
            <!-- All User Data -->
            <div class="glass rounded-lg p-4">
                <h3 class="font-bold text-white mb-2">Full User Object:</h3>
                <pre class="text-xs text-gray-300 overflow-auto">{{ json_encode(auth()->user()->toArray(), JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        
        <div class="mt-6">
            <a href="{{ route('user.settings') }}" class="glass px-6 py-3 rounded-lg hover-glow inline-block">
                ← Back to Settings
            </a>
        </div>
    </div>
</div>
@endsection
