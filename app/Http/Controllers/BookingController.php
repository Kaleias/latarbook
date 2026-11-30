<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Notifications\RequestProcessed;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Bookings page (admin sees all departments, staff only their own).
     *
     * Stats are all-time: upcoming = active and not started, completed = ended and not cancelled,
     * total hours = active + completed. The list is filtered by tab:
     * upcoming (still running or in the future), past (ended), or cancelled. Results are grouped by day.
     */
    public function index()
    {
        $now = now();
        $filter = request('filter', 'upcoming');
        $user = auth()->user();

        $baseQuery = Booking::query();
        if ($user->role !== 'admin') {
            $baseQuery->where('department', $user->department);
        }

        // Stats (ALL TIME)
        $statsBookings = (clone $baseQuery)->get();

        // Upcoming = Has not started yet (Strictly future)
        $upcoming = $statsBookings->where('status', 'active')
            ->filter(fn ($b) => $b->start_time > $now)->count();

        $completed = $statsBookings->filter(fn ($b) => $b->end_time < $now && $b->status !== 'cancelled')->count();

        $cancelled = $statsBookings->where('status', 'cancelled')->count();

        $totalHours = $statsBookings->whereIn('status', ['active', 'completed'])
            ->sum(fn ($b) => $b->start_time->diffInMinutes($b->end_time) / 60);

        // List query
        $listQuery = (clone $baseQuery)->with('room');

        if ($filter === 'past') {
            $listQuery->whereIn('status', ['active', 'completed'])->where('end_time', '<', $now);
        } elseif ($filter === 'cancelled') {
            $listQuery->where('status', 'cancelled');
        } else {
            // Upcoming tab shows both Ongoing and Upcoming meetings
            $listQuery->where('status', 'active')->where('end_time', '>=', $now);
        }

        $direction = ($filter === 'past') ? 'desc' : 'asc';
        $bookings = $listQuery->orderBy('start_time', $direction)->get();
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

    /**
     * Edit a booking. Uses the same rules as a new booking (working hours, same day, no overlap),
     * ignoring the booking being edited when checking for overlaps.
     */
    public function update(Request $request, $id)
    {
        $booking = Booking::with('room')->findOrFail($id);
        $capacity = $booking->room?->capacity ?? 1;

        // 1. Validate input (attendees can't exceed the room's capacity)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'attendees' => 'required|integer|min:1|max:'.$capacity,
            'chairperson' => 'required|string|max:255',
            'booked_by' => 'required|string|max:255',
            'department' => ['required', Rule::exists('departments', 'code')],
        ]);

        // 2. Check working hours and days
        $start = Carbon::parse($validated['start_time']);
        $end = Carbon::parse($validated['end_time']);

        if ($start->format('H:i') < '08:00' || $end->format('H:i') > '23:59') {
            throw ValidationException::withMessages([
                'start_time' => ['Bookings must be between 8:00 AM and midnight.'],
            ]);
        }

        if (! $start->isSameDay($end)) {
            throw ValidationException::withMessages([
                'end_time' => ['Bookings must start and end on the same day.'],
            ]);
        }

        // A meeting can't be moved to a start time that has already passed (an ongoing meeting keeps its start)
        if (! $start->equalTo($booking->start_time) && $start->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => ['You cannot move a booking into the past.'],
            ]);
        }

        if ($start->diffInMinutes($end) < 15) {
            throw ValidationException::withMessages([
                'end_time' => ['Meetings must be at least 15 minutes long.'],
            ]);
        }

        // 3. Check overlap (Ignore the current booking being edited!)
        $conflict = Booking::where('room_id', $booking->room_id)
            ->where('id', '!=', $booking->id) // Ignore self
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
            'title' => $validated['title'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'attendees' => $validated['attendees'],
            'chairperson' => $validated['chairperson'],
            'booked_by' => $validated['booked_by'],
            'department' => $validated['department'],
        ]);

        return redirect()->back()->with('success', 'Booking updated successfully.');
    }

    /**
     * Booking requests page: pending requests first (soonest meeting first),
     * then approved and rejected requests in their own collapsible sections (most recently processed first).
     */
    public function requestsIndex()
    {
        $requests = BookingRequest::with(['user', 'room'])->get();

        $pending = $requests->where('status', 'pending')->sortBy('start_time')->values();
        $approved = $requests->where('status', 'approved')->sortByDesc('updated_at')->values();
        $rejected = $requests->where('status', 'rejected')->sortByDesc('updated_at')->values();

        return view('admin.requests', compact('pending', 'approved', 'rejected'));
    }

    /**
     * Approve or reject a staff booking request.
     *
     * Only pending requests can be processed. Approving checks the room still exists, the start time
     * hasn't passed and the slot is free, then creates the booking. Rejecting stores the admin's note.
     * The staff member is notified either way.
     */
    public function processRequest(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_note' => 'nullable|string|max:500',
        ]);

        $req = BookingRequest::findOrFail($id);
        $action = $request->input('action'); // 'approve' or 'reject'

        if ($req->status !== 'pending') {
            return back()->withErrors(['error' => 'This request has already been '.$req->status.'.']);
        }

        if ($action === 'approve') {
            if (! $req->room || $req->room->trashed()) {
                return back()->withErrors(['error' => 'Cannot approve. This room has been deleted.']);
            }

            if ($req->start_time->isPast()) {
                return back()->withErrors(['error' => 'Cannot approve. This request\'s start time has already passed.']);
            }

            // Make sure the room is still free
            $conflict = Booking::where('room_id', $req->room_id)
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '<', $req->end_time)
                ->where('end_time', '>', $req->start_time)
                ->exists();

            if ($conflict) {
                return back()->withErrors(['error' => 'Cannot approve. Room is already booked during this time.']);
            }

            // Create the booking and mark the request approved in one transaction
            DB::transaction(function () use ($req) {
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
                    'status' => 'active',
                ]);

                $req->update(['status' => 'approved']);
            });
            $msg = 'Request Approved and Booking Created!';
        } else {
            // Reject
            $req->update(['status' => 'rejected', 'admin_note' => $request->input('admin_note') ?: 'No reason provided']);
            $msg = 'Request Rejected.';
        }

        // Notify the Staff member of the verdict
        $req->user->notify(new RequestProcessed($req, $action));

        return back()->with('success', $msg);
    }

    /**
     * JSON endpoint: does the given time slot overlap an existing (non-cancelled) booking in this room?
     */
    public function checkBookingConflict(Request $request)
    {
        $validated = $request->validate([
            'room_id' => ['required', Rule::exists('rooms', 'id')->whereNull('deleted_at')],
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

    /**
     * Staff "My Requests" page: the user's own requests split into pending (soonest meeting first),
     * approved and rejected (most recently processed first).
     */
    public function myRequests()
    {
        $requests = BookingRequest::where('user_id', auth()->id())->with('room')->get();

        $pending = $requests->where('status', 'pending')->sortBy('start_time')->values();
        $approved = $requests->where('status', 'approved')->sortByDesc('updated_at')->values();
        $rejected = $requests->where('status', 'rejected')->sortByDesc('updated_at')->values();

        return view('staff.my-requests', compact('pending', 'approved', 'rejected'));
    }
}
