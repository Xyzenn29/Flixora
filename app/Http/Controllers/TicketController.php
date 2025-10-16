<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Showtime;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function book(Film $film)
    {
        $showtimes = $film->showtimes()->where('date', '>=', now()->toDateString())->get();
        return view('user.book-ticket', compact('film', 'showtimes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'film_id' => 'required|exists:films,id',
            'showtime_id' => 'required|exists:showtimes,id',
            'seat' => 'required|string',
        ]);

        $showtime = Showtime::findOrFail($validated['showtime_id']);
        
        // Check if seat is already taken
        $seatTaken = Ticket::where('showtime_id', $validated['showtime_id'])
            ->where('seat', $validated['seat'])
            ->where('payment_status', '!=', 'cancelled')
            ->exists();

        if ($seatTaken) {
            return back()->withErrors(['seat' => 'This seat is already taken.']);
        }

        // Generate QR Code
        $qrCode = Str::uuid();

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'film_id' => $validated['film_id'],
            'showtime_id' => $validated['showtime_id'],
            'seat' => $validated['seat'],
            'price' => $showtime->price,
            'payment_status' => 'paid', // Auto paid for demo
            'qr_code' => $qrCode,
        ]);

        return redirect()->route('user.tickets')->with('success', 'Ticket booked successfully!');
    }

    public function downloadPDF(Ticket $ticket)
    {
        // Check if user owns this ticket
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        // Generate QR Code as SVG (doesn't require Imagick)
        $qrCodeSvg = QrCode::size(200)->generate($ticket->qr_code);

        $pdf = Pdf::loadView('pdf.ticket', compact('ticket', 'qrCodeSvg'));
        
        return $pdf->download('ticket-' . $ticket->id . '.pdf');
    }

    public function getBookedSeats(Showtime $showtime)
    {
        $bookedSeats = Ticket::where('showtime_id', $showtime->id)
            ->where('payment_status', '!=', 'cancelled')
            ->pluck('seat')
            ->toArray();

        return response()->json($bookedSeats);
    }
}
