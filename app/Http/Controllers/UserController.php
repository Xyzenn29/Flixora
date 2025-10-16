<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Ticket;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $ticketCount = $user->tickets()->count();
        $reviewCount = $user->reviews()->count();
        
        // Get latest films and showtimes for real-time updates
        $latestFilms = Film::with('showtimes')->latest()->take(6)->get();
        $upcomingShowtimes = Ticket::where('user_id', $user->id)
            ->with(['film', 'showtime'])
            ->whereHas('showtime', function($query) {
                $query->whereDate('date', '>=', now());
            })
            ->orderBy('id', 'desc')
            ->take(3)
            ->get();
        
        return view('user.dashboard', compact('user', 'ticketCount', 'reviewCount', 'latestFilms', 'upcomingShowtimes'));
    }

    public function films()
    {
        $films = Film::with('showtimes')->get();
        return view('user.films', compact('films'));
    }

    public function myTickets()
    {
        $tickets = Auth::user()->tickets()
            ->with(['film', 'showtime'])
            ->latest()
            ->get();
        
        return view('user.tickets', compact('tickets'));
    }

    public function myReviews()
    {
        $reviews = Auth::user()->reviews()
            ->with('film')
            ->latest()
            ->get();
        
        return view('user.reviews', compact('reviews'));
    }

    public function settings()
    {
        $user = Auth::user();
        return view('user.settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'photo' => 'nullable|image|max:2048',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            
            // Store new photo
            $path = $request->file('photo')->store('profiles', 'public');
            $user->photo = $path;
            
            // Log for debugging
            \Log::info('Photo uploaded', [
                'user_id' => $user->id,
                'photo_path' => $path,
                'file_exists' => Storage::disk('public')->exists($path)
            ]);
        }

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
            $user->password = Hash::make($validated['password']);
        }

        // Save to database
        $saved = $user->save();
        
        if ($saved) {
            // Update the authenticated user in session
            Auth::guard('web')->setUser($user);
        }

        return redirect()->route('user.settings')->with('success', 'Pengaturan berhasil diperbarui! Foto profil Anda telah disimpan.');
    }
}
