<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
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
            'attendees' => 'required|integer|min:1',
            'chairperson' => 'required|string|max:255',
            'booked_by' => 'required|string|max:255',
            'department' => ['required', Rule::in(['hr', 'finance', 'it', 'marketing'])],
        ]);

        $start = Carbon::parse($validated['start_time']);
        $end = Carbon::parse($validated['end_time']);

        // Ensure booking is within working hours (8 AM to 12 AM)
        if ($start->format('H:i') < '08:00' || $end->format('H:i') > '23:59') {
            throw ValidationException::withMessages([
                'start_time' => ['Bookings must be between 8 AM and 12 AM.'],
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

        // 2. Check overlap (ignoring cancelled bookings)
        $conflict = Booking::where('room_id', $room->id)
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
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
            'status' => 'active', // Explicitly set
        ]);

        return redirect()->back()->with('success', 'Booking confirmed!');
    }
}
