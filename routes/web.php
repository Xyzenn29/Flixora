<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReviewController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/films', [HomeController::class, 'films'])->name('films');
Route::get('/reviews', [HomeController::class, 'allReviews'])->name('reviews');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Authentication Routes
require __DIR__.'/auth.php';

// User Routes (Protected by auth and isUser middleware)
Route::middleware(['auth', 'isUser'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/films', [UserController::class, 'films'])->name('films');
    Route::get('/tickets', [UserController::class, 'myTickets'])->name('tickets');
    Route::get('/reviews', [UserController::class, 'myReviews'])->name('reviews');
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::post('/settings', [UserController::class, 'updateSettings'])->name('settings.update');
    Route::get('/debug-photo', function() {
        return view('user.debug-photo');
    })->name('debug.photo');
    
    // Ticket Booking
    Route::get('/book/{film}', [TicketController::class, 'book'])->name('book');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}/download', [TicketController::class, 'downloadPDF'])->name('tickets.download');
    Route::get('/showtimes/{showtime}/booked-seats', [TicketController::class, 'getBookedSeats'])->name('booked-seats');
    
    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Admin Routes (Protected by auth and isAdmin middleware)
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Films Management
    Route::get('/films', [AdminController::class, 'films'])->name('films');
    Route::get('/films/create', [AdminController::class, 'createFilm'])->name('films.create');
    Route::post('/films', [AdminController::class, 'storeFilm'])->name('films.store');
    Route::get('/films/{film}/edit', [AdminController::class, 'editFilm'])->name('films.edit');
    Route::put('/films/{film}', [AdminController::class, 'updateFilm'])->name('films.update');
    Route::delete('/films/{film}', [AdminController::class, 'destroyFilm'])->name('films.destroy');
    
    // Showtimes Management
    Route::get('/showtimes', [AdminController::class, 'showtimes'])->name('showtimes');
    Route::post('/showtimes', [AdminController::class, 'storeShowtime'])->name('showtimes.store');
    Route::put('/showtimes/{showtime}', [AdminController::class, 'updateShowtime'])->name('showtimes.update');
    Route::delete('/showtimes/{showtime}', [AdminController::class, 'destroyShowtime'])->name('showtimes.destroy');
    
    // Tickets Management
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/{ticket}', [AdminController::class, 'showTicket'])->name('tickets.show');
    Route::put('/tickets/{ticket}', [AdminController::class, 'updateTicketStatus'])->name('tickets.update');
    Route::delete('/tickets/{ticket}', [AdminController::class, 'destroyTicket'])->name('tickets.destroy');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    
    // Reviews Management
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('/reviews/{review}', [AdminController::class, 'destroyReview'])->name('reviews.destroy');
});
