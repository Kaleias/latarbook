<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    public function book(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        // 1. Validate input
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
            'attendees'   => 'required|integer|min:1',
            'chairperson' => 'required|string|max:255',
            'booked_by'   => 'required|string|max:255',
            'department'  => ['required', Rule::in(['hr', 'finance', 'it', 'marketing'])],
        ]);

        $start = \Carbon\Carbon::parse($validated['start_time']);
        $end   = \Carbon\Carbon::parse($validated['end_time']);

        if ($start->format('H:i') < '08:00' || $end->format('H:i') > '17:00') {
            throw ValidationException::withMessages([
                'start_time' => ['Bookings must be between 8 AM and 5 PM.'],
            ]);
        }

        if (!$start->isSameDay($end)) {
            throw ValidationException::withMessages([
                'end_time' => ['Bookings must start and end on the same day.'],
            ]);
        }


        // 2. Check overlap (before saving)
        $conflict = Booking::where('room_id', $room->id)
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
            'room_id'     => $room->id,
            'user_id'     => auth()->id(),
            'title'       => $validated['title'],
            'start_time'  => $validated['start_time'],
            'end_time'    => $validated['end_time'],
            'attendees'   => $validated['attendees'],
            'chairperson' => $validated['chairperson'],
            'booked_by'   => $validated['booked_by'],
            'department'  => $validated['department'],
        ]);

        return redirect()->route('rooms.show', $room->id)
            ->with('success', 'Booking confirmed!');
    }
    public function show($id)
    {
        $room = Room::findOrFail($id);
        return view('rooms.show', ['room' => $room]);
    }
}
