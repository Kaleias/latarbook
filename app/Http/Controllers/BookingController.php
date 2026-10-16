<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $now    = now();
        $filter = request('filter', 'upcoming');

        // Base query — role-scoped
        $baseQuery = Booking::query();
        if (auth()->user()->role !== 'admin') {
            $baseQuery->where('department', auth()->user()->department);
        }

        // Stats — global for this user, ignores the current filter tab
        $statsBookings = (clone $baseQuery)->get();

        $upcoming  = $statsBookings->where('status', 'active')
            ->filter(fn($b) => $b->end_time >= $now)->count();

        $completed = $statsBookings->where('status', 'active')
            ->filter(fn($b) => $b->end_time < $now)->count();

        $cancelled = $statsBookings->where('status', 'cancelled')->count();

        $totalHours = $statsBookings->where('status', 'active')
            ->sum(fn($b) => $b->start_time->diffInMinutes($b->end_time) / 60);

        // List query — respects the filter tab
        $listQuery = (clone $baseQuery)->with('room');

        if ($filter === 'past') {
            $listQuery->where('status', 'active')->where('end_time', '<', $now);
        } elseif ($filter === 'cancelled') {
            $listQuery->where('status', 'cancelled');
        } else {
            // upcoming (default)
            $listQuery->where('status', 'active')->where('end_time', '>=', $now);
        }

        $bookings = $listQuery->orderBy('start_time', 'desc')->get();

        // Group by date
        $grouped = $bookings->groupBy(fn($b) => $b->start_time->format('Y-m-d'));

        return view('admin.bookings', [
            'grouped'    => $grouped,
            'upcoming'   => $upcoming,
            'completed'  => $completed,
            'cancelled'  => $cancelled,
            'totalHours' => round($totalHours),
        ]);
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking cancelled.');
    }
}