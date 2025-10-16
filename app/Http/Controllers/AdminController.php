<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalFilms = Film::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalTickets = Ticket::count();
        $totalReviews = Review::count();
        $latestTickets = Ticket::with(['user', 'film', 'showtime'])->latest()->take(5)->get();
        $latestReviews = Review::with(['user', 'film'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalFilms', 'totalUsers', 'totalTickets', 'totalReviews', 'latestTickets', 'latestReviews'));
    }

    // Films Management
    public function films()
    {
        $films = Film::latest()->get();
        return view('admin.films.index', compact('films'));
    }

    public function createFilm()
    {
        return view('admin.films.create');
    }

    public function storeFilm(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'duration' => 'required|integer',
            'poster' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
            'trailer_url' => 'nullable|url',
            'synopsis' => 'required|string',
            'year' => 'required|integer',
        ]);

        // Handle poster upload
        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $path;
        }

        Film::create($validated);

        return redirect()->route('admin.films')->with('success', 'Film created successfully!');
    }

    public function editFilm(Film $film)
    {
        return view('admin.films.edit', compact('film'));
    }

    public function updateFilm(Request $request, Film $film)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'duration' => 'required|integer',
            'poster' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'trailer_url' => 'nullable|url',
            'synopsis' => 'required|string',
            'year' => 'required|integer',
        ]);

        // Handle poster upload
        if ($request->hasFile('poster')) {
            // Delete old poster if exists and is a local file
            if ($film->poster && !filter_var($film->poster, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($film->poster);
            }
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $path;
        }

        $film->update($validated);

        return redirect()->route('admin.films')->with('success', 'Film updated successfully!');
    }

    public function destroyFilm(Film $film)
    {
        // Delete poster if it's a local file
        if ($film->poster && !filter_var($film->poster, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($film->poster);
        }
        
        $film->delete();
        return redirect()->route('admin.films')->with('success', 'Film deleted successfully!');
    }

    // Showtimes Management
    public function showtimes()
    {
        $films = Film::with('showtimes')->get();
        return view('admin.showtimes', compact('films'));
    }

    public function storeShowtime(Request $request)
    {
        $validated = $request->validate([
            'film_id' => 'required|exists:films,id',
            'date' => 'required|date',
            'time' => 'required',
            'studio' => 'required|string',
            'price' => 'required|numeric',
        ]);

        Showtime::create($validated);

        return back()->with('success', 'Showtime created successfully!');
    }

    public function updateShowtime(Request $request, Showtime $showtime)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'studio' => 'required|string',
            'price' => 'required|numeric',
        ]);

        $showtime->update($validated);

        return back()->with('success', 'Showtime updated successfully!');
    }

    public function destroyShowtime(Showtime $showtime)
    {
        $showtime->delete();
        return back()->with('success', 'Showtime deleted successfully!');
    }

    // Tickets Management
    public function tickets(Request $request)
    {
        $query = Ticket::with(['user', 'film', 'showtime'])->latest();
        
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }
        
        $tickets = $query->paginate(20);
        return view('admin.tickets', compact('tickets'));
    }

    public function showTicket(Ticket $ticket)
    {
        $ticket->load(['user', 'film', 'showtime']);
        return view('admin.tickets-show', compact('ticket'));
    }

    public function updateTicketStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,cancelled',
        ]);

        $ticket->update($validated);

        return back()->with('success', 'Ticket status updated!');
    }

    public function destroyTicket(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.tickets')->with('success', 'Ticket deleted successfully!');
    }

    // Users Management
    public function users()
    {
        $users = User::with(['tickets', 'reviews'])->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function destroyUser(User $user)
    {
        if ($user->role === 'admin') {
            return back()->withErrors(['error' => 'Cannot delete admin user']);
        }
        
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }

    // Reviews Management
    public function reviews()
    {
        $reviews = Review::with(['user', 'film'])->latest()->paginate(20);
        
        // Get films with most reviews for moderation insights
        $topReviewedFilms = Film::withCount('reviews')
            ->with('reviews')
            ->having('reviews_count', '>', 0)
            ->orderBy('reviews_count', 'desc')
            ->take(10)
            ->get();
        
        $totalReviews = Review::count();
        
        return view('admin.reviews', compact('reviews', 'topReviewedFilms', 'totalReviews'));
    }

    public function destroyReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review deleted successfully!');
    }
}
