<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Request;

class BookingController extends Controller
{
    public function index()
    {
        $now = now();
        $filter = request('filter', 'upcoming');
        $user = auth()->user();

        // Base query — role-scoped
        $baseQuery = Booking::query();
        if ($user->role !== 'admin') {
            $baseQuery->where('department', $user->department);
        }

        // Stats — global for this user, ignores the current filter tab
        $statsBookings = (clone $baseQuery)->get();

        $upcoming = $statsBookings->where('status', 'active')
            ->filter(fn ($b) => $b->end_time >= $now)->count();

        $completed = $statsBookings->where('status', 'active')
            ->filter(fn ($b) => $b->end_time < $now)->count();

        $cancelled = $statsBookings->where('status', 'cancelled')->count();

        $totalHours = $statsBookings->where('status', 'active')
            ->sum(fn ($b) => $b->start_time->diffInMinutes($b->end_time) / 60);

        // List query — respects the filter tab
        $listQuery = (clone $baseQuery)->with('room');

        if ($filter === 'past') {
            // Include both active and completed so they don't vanish from the UI
            $listQuery->whereIn('status', ['active', 'completed'])->where('end_time', '<', $now);
        } 

        elseif ($filter === 'cancelled') {
            $listQuery->where('status', 'cancelled');
        } 
        
        else {
            // upcoming (default)
            $listQuery->where('status', 'active')->where('end_time', '>=', $now);
        }

        // Sort dynamically: Past gets 'desc', Upcoming/Cancelled get 'asc'
        $direction = ($filter === 'past') ? 'desc' : 'asc';
        
        $bookings = $listQuery->orderBy('start_time', $direction)->get();

        // Group by date (for the frontend date headers)
        $grouped = $bookings->groupBy(fn ($b) => $b->start_time->format('Y-m-d'));

        return view('admin.bookings', [
            'grouped' => $grouped,
            'upcoming' => $upcoming,
            'completed' => $completed,
            'cancelled' => $cancelled,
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

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        // 1. Validate input
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
            'attendees'   => 'required|integer|min:1',
            'chairperson' => 'required|string|max:255',
            'booked_by'   => 'required|string|max:255',
            'department'  => 'required|string',
        ]);

        // 2. Check working hours and days
        $start = \Carbon\Carbon::parse($validated['start_time']);
        $end   = \Carbon\Carbon::parse($validated['end_time']);

        if ($start->format('H:i') < '08:00' || $end->format('H:i') > '17:00') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'start_time' => ['Bookings must be between 8 AM and 5 PM.'],
            ]);
        }

        if (!$start->isSameDay($end)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'end_time' => ['Bookings must start and end on the same day.'],
            ]);
        }

        // 3. Check overlap (Ignore the current booking being edited!)
        $conflict = Booking::where('room_id', $booking->room_id)
            ->where('id', '!=', $booking->id) // <--- IMPORTANT: Ignore self
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($conflict) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'start_time' => ['This room is already booked during that time.'],
            ]);
        }

        // 4. Update the booking
        $booking->update([
            'title'       => $validated['title'],
            'start_time'  => $validated['start_time'],
            'end_time'    => $validated['end_time'],
            'attendees'   => $validated['attendees'],
            'chairperson' => $validated['chairperson'],
            'booked_by'   => $validated['booked_by'],
            'department'  => $validated['department'],
        ]);

        return redirect()->back()->with('success', 'Booking updated successfully.');
    }
}
