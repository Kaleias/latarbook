<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\ValidationException;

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

        public function approveRequest($id)
    {
        $req = BookingRequest::findOrFail($id);
        
        // 1. Check for overlap before approving!
        $conflict = Booking::where('room_id', $req->room_id)
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<', $req->end_time)
            ->where('end_time', '>', $req->start_time)
            ->exists();

        if ($conflict) {
            return back()->withErrors(['error' => 'Cannot approve. Room is already booked during this time.']);
        }
        
        // 2. Create the actual booking
        Booking::create([
            'room_id' => $req->room_id,
            'user_id' => $req->user_id,
            'title' => $req->title,
            'start_time' => $req->start_time,
            'end_time' => $req->end_time,
            'attendees' => $req->attendees,
            'chairperson' => $req->user->name,
            'booked_by' => $req->user->name,
            'department' => $req->department,
            'status' => 'active'
        ]);
        
        // 3. Mark request as approved
        $req->update(['status' => 'approved']);
        
        return back()->with('success', 'Request Approved and Booking Created!');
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
            throw ValidationException::withMessages([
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
            throw ValidationException::withMessages([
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

    public function requestsIndex()
    {
        // Fetch all requests, newest first
        $requests = BookingRequest::with(['user', 'room'])->orderBy('created_at', 'desc')->get();
        return view('admin.requests', compact('requests'));
    }

    public function processRequest(Request $request, $id)
    {
        $req = BookingRequest::findOrFail($id);
        $action = $request->input('action'); // 'approve' or 'reject'

        if ($action === 'approve') {
            // Check for overlap before approving!
            $conflict = Booking::where('room_id', $req->room_id)
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '<', $req->end_time)
                ->where('end_time', '>', $req->start_time)
                ->exists();

            if ($conflict) {
                return back()->withErrors(['error' => 'Cannot approve. Room is already booked during this time.']);
            }

            // Create the Booking
            Booking::create([
                'room_id' => $req->room_id, 
                'user_id' => $req->user_id,
                'title' => $req->title, 
                'start_time' => $req->start_time, 
                'end_time' => $req->end_time,
                'attendees' => $req->attendees, 
                'chairperson' => $req->user->name,
                'booked_by' => $req->user->name, 
                'department' => $req->department, 
                'status' => 'active'
            ]);
            
            $req->update(['status' => 'approved']);
            $msg = 'Request Approved and Booking Created!';
        } else {
            // Reject
            $req->update(['status' => 'rejected', 'admin_note' => $request->input('admin_note', 'No reason provided')]);
            $msg = 'Request Rejected.';
        }

        // Notify the Staff member of the verdict
        $req->user->notify(new \App\Notifications\RequestProcessed($req, $action));

        return back()->with('success', $msg);
    }

    public function checkBookingConflict(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $conflict = Booking::where('room_id', $validated['room_id'])
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        return response()->json([
            'conflict' => $conflict,
            'message' => $conflict ? 'Room is already booked during that time.' : 'No conflict detected.',
        ]);
    }
}
