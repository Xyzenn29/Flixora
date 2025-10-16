@extends('layouts.dashboard')

@section('title', 'Kelola User')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="space-y-6 fade-in">
    <!-- Header -->
    <div class="glass-dark rounded-2xl p-8 neon-purple">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">
            👥 Kelola User
        </h1>
        <p class="text-gray-400">Monitor dan kelola pengguna aplikasi</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-dark rounded-xl p-6">
            <p class="text-gray-400 text-sm mb-1">Total User</p>
            <h3 class="text-3xl font-bold text-cyan-400">{{ $users->total() }}</h3>
        </div>
        <div class="glass-dark rounded-xl p-6">
            <p class="text-gray-400 text-sm mb-1">Admin</p>
            <h3 class="text-3xl font-bold text-pink-400">{{ $users->where('role', 'admin')->count() }}</h3>
        </div>
        <div class="glass-dark rounded-xl p-6">
            <p class="text-gray-400 text-sm mb-1">Regular User</p>
            <h3 class="text-3xl font-bold text-purple-400">{{ $users->where('role', 'user')->count() }}</h3>
        </div>
    </div>

    <!-- Users Table -->
    @if($users->count() > 0)
        <div class="glass-dark rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="glass border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-purple-400">ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-purple-400">Nama</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-purple-400">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-purple-400">Role</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-purple-400">Tiket</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-purple-400">Ulasan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-purple-400">Bergabung</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-purple-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                                <td class="px-6 py-4 text-gray-300">#{{ $user->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-cyan-400 to-pink-500 flex items-center justify-center">
                                            @if($user->photo)
                                                <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full object-cover rounded-full">
                                            @else
                                                <span class="text-lg font-bold">{{ substr($user->name, 0, 1) }}</span>
                                            @endif
                                        </div>
                                        <span class="font-semibold text-white">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-300">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $user->role === 'admin' ? 'bg-purple-500/20 text-purple-400 border border-purple-500/50' : 'bg-blue-500/20 text-blue-400 border border-blue-500/50' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-300">{{ $user->tickets->count() }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $user->reviews->count() }}</td>
                                <td class="px-6 py-4 text-gray-400 text-sm">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    @if($user->role !== 'admin' && $user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="delete-user-form" data-name="{{ $user->name }}" data-email="{{ $user->email }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDeleteUser(this)" class="glass px-3 py-2 rounded-lg hover:bg-red-500/20 transition-all duration-300">
                                                <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-600 text-sm">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @else
        <div class="glass-dark rounded-2xl p-12 text-center">
            <p class="text-gray-400">Tidak ada user</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function confirmDeleteUser(button) {
    const form = button.closest('.delete-user-form');
    const name = form.dataset.name;
    const email = form.dataset.email;
    
    Swal.fire({
        title: 'Hapus User?',
        html: `Apakah Anda yakin ingin menghapus user<br><strong>${name}</strong><br>${email}?`,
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
