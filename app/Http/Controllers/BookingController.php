<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $bookings = Booking::with('room')
                ->orderBy('start_time', 'desc')
                ->get();
        } else {
            $bookings = Booking::with('room')
                ->where('department', auth()->user()->department)
                ->orderBy('start_time', 'desc')
                ->get();
        }

        $filter = request('filter', 'upcoming');
        $now = now();

        if ($filter === 'past') {
            $bookings = $bookings->filter(fn($b) => $b->end_time < $now);000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000
        } elseif ($filter === 'upcoming') {
            $bookings = $bookings->filter(fn($b) => $b->end_time >= $now);
        }
        // 'cancelled' filter: no-op for now since you don't track cancelled status yet

        $now = now();

        $upcoming  = $bookings->filter(fn($b) => $b->start_time > $now)->count();
        $completed = $bookings->filter(fn($b) => $b->end_time < $now)->count();
        $totalHours = $bookings->sum(fn($b) => $b->start_time->diffInMinutes($b->end_time) / 60);

        return view('admin.bookings', [
            'bookings'   => $bookings,
            'upcoming'   => $upcoming,
            'completed'  => $completed,
            'totalHours' => round($totalHours),
        ]);
    }

    public function destroy($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Booking cancelled.');
    }
}