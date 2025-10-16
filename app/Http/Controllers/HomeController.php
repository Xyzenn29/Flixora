<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Landing page - only about cinema info
        return view('welcome');
    }

    public function films()
    {
        $films = Film::with('showtimes')->latest()->get();
        return view('public.films', compact('films'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function allReviews()
    {
        $reviews = Review::with(['user', 'film'])
            ->latest()
            ->paginate(12);
        
        // Get films with most reviews
        $topReviewedFilms = Film::withCount('reviews')
            ->having('reviews_count', '>', 0)
            ->orderBy('reviews_count', 'desc')
            ->take(5)
            ->get();
        
        return view('public.reviews', compact('reviews', 'topReviewedFilms'));
    }
}
