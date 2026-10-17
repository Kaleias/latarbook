<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $now    = now();
        $filter = request('filter', 'upcoming');
        $user   = auth()->user();

        // Base query — role-scoped
        $baseQuery = Booking::query();
        if ($user->role !== 'admin') {
            $baseQuery->where('department', $user->department);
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

        // Group by date (for the frontend date headers)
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

        // Redirect based on role
        $route = auth()->user()->role === 'admin' ? 'admin.bookings.index' : 'staff.bookings.index';

        return redirect()->route($route)->with('success', 'Booking cancelled.');
    }
}