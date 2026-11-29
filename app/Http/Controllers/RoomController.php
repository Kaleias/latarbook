<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use App\Models\User;
use App\Notifications\NewBookingRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    /**
     * Admin books a room directly.
     *
     * Rules: attendees within room capacity, starts at 8 AM or later, same day, not in the past,
     * at least 15 minutes long, and no overlap with an active or completed booking.
     */
    public function book(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $request->merge(['room_id' => $room->id]);

        $request->merge([
            'room_id' => $room->id,
            'room_name' => $room->name,
            'room_floor' => $room->floor,
            'room_capacity' => $room->capacity,
        ]);

        // 1. Validate input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'attendees' => 'required|integer|min:1|max:'.$room->capacity,
            'chairperson' => 'required|string|max:255',
            'booked_by' => 'required|string|max:255',
            'department' => ['required', Rule::exists('departments', 'code')],
        ]);

        $start = Carbon::parse($validated['start_time']);
        $end = Carbon::parse($validated['end_time']);

        // Ensure booking is within working hours (8 AM to midnight)
        if ($start->format('H:i') < '08:00' || $end->format('H:i') > '23:59') {
            throw ValidationException::withMessages([
                'start_time' => ['Bookings must be between 8:00 AM and midnight.'],
            ]);
        }

        // Ensure booking does not span multiple days
        if (! $start->isSameDay($end)) {
            throw ValidationException::withMessages([
                'end_time' => ['Bookings must start and end on the same day.'],
            ]);
        }

        // Ensure booking is not in the past
        if ($start->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => ['You cannot book a room in the past.'],
            ]);
        }

        if ($start->diffInMinutes($end) < 15) {
            throw ValidationException::withMessages([
                'end_time' => ['Meetings must be at least 15 minutes long.'],
            ]);
        }

        // 2. Check overlap (ignoring cancelled bookings)
        $conflict = Booking::where('room_id', $room->id)
            ->whereIn('status', ['active', 'completed'])
            ->where(function ($query) use ($validated) {
                $query->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'start_time' => ['This room is already booked during that time.'],
            ]);
        }

        // 3. Save
        Booking::create([
            'room_id' => $room->id,
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'attendees' => $validated['attendees'],
            'chairperson' => $validated['chairperson'],
            'booked_by' => $validated['booked_by'],
            'department' => $validated['department'],
            'status' => 'active',
        ]);

        return redirect()->back()->with('success', 'Booking confirmed!');
    }

    /**
     * Staff send a booking request for admin approval (same time rules as a direct booking).
     * All admins are notified.
     */
    public function requestBooking(Request $request)
    {
        $request->merge([
            'room_id' => $request->input('room_id'),
            'room_name' => $request->input('room_name'),
            'room_floor' => $request->input('room_floor'),
        ]);

        $request->validate([
            'room_id' => ['required', Rule::exists('rooms', 'id')->whereNull('deleted_at')],
        ]);
        $room = Room::findOrFail($request->input('room_id'));

        $validated = $request->validate([
            'room_id' => ['required', Rule::exists('rooms', 'id')->whereNull('deleted_at')],
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'attendees' => 'required|integer|min:1|max:'.$room->capacity,
            'department' => ['required', Rule::exists('departments', 'code')],
            'reason' => 'required|string|max:500',
        ]);

        $start = Carbon::parse($validated['start_time']);
        $end = Carbon::parse($validated['end_time']);

        if ($start->diffInMinutes($end) < 15) {
            return redirect()->route('staff.rooms')->withErrors(['end_time' => 'Meetings must be at least 15 minutes long.'])->withInput();
        }

        if ($start->isPast()) {
            return redirect()->route('staff.rooms')->withErrors(['start_time' => 'You cannot request a room in the past.'])->withInput();
        }

        // Ensure booking is within working hours (8 AM to midnight)
        if ($start->format('H:i') < '08:00') {
            return redirect()->route('staff.rooms')->withErrors(['start_time' => 'Bookings must be between 8:00 AM and midnight.'])->withInput();
        }

        // Ensure booking does not span multiple days
        if (! $start->isSameDay($end)) {
            return redirect()->route('staff.rooms')->withErrors(['end_time' => 'Meetings must start and end on the same day.'])->withInput();
        }

        $bookingRequest = BookingRequest::create([
            'user_id' => auth()->id(),
            'room_id' => $validated['room_id'],
            'title' => $validated['title'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'attendees' => $validated['attendees'],
            'department' => $validated['department'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewBookingRequest($bookingRequest, auth()->user()->name));
        }

        return back()->with('success', 'Request sent to Admin for approval!');
    }
}
