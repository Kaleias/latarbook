<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use App\Notifications\RequestProcessed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomManagementController extends Controller
{
    public function index()
    {
        $rooms = Room::all();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'floor' => 'required|integer|min:0',
            'capacity' => 'required|integer|min:1',
            'amenities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle Image Upload
        $imagePath = 'room1.jpeg'; // Default
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('rooms');
        }

        Room::create([
            'name' => $validated['name'],
            'floor' => $validated['floor'],
            'capacity' => $validated['capacity'],
            'image' => $imagePath,
            'status' => 'available',
            'amenities' => $validated['amenities'] ?? [],
            'bookings_today' => 0,
        ]);

        return back()->with('success', 'Room created successfully!');
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'floor' => 'required|integer|min:0',
            'capacity' => 'required|integer|min:1',
            'amenities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Capacity can't drop below the attendees of an upcoming booking in this room
        $largestUpcoming = Booking::where('room_id', $room->id)
            ->where('status', 'active')
            ->where('end_time', '>', now())
            ->max('attendees');

        if ($largestUpcoming && $validated['capacity'] < $largestUpcoming) {
            return back()->withErrors([
                'capacity' => "Capacity can't be lower than {$largestUpcoming}: an upcoming booking in {$room->name} has {$largestUpcoming} attendees. Edit that booking first.",
            ])->withInput();
        }

        $imagePath = $room->image; // Keep existing by default
        if ($request->hasFile('image')) {
            // Delete old image if it's not the default
            if ($room->image !== 'room1.jpeg' && Storage::exists($room->image)) {
                Storage::delete($room->image);
            }
            $imagePath = $request->file('image')->store('rooms');
        }

        $room->update([
            'name' => $validated['name'],
            'floor' => $validated['floor'],
            'capacity' => $validated['capacity'],
            'amenities' => $validated['amenities'] ?? [],
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Room updated successfully!');
    }

    /**
     * Delete a room (soft delete).
     *
     * Upcoming active bookings in the room are cancelled, pending requests are rejected (staff are notified),
     * and the room is hidden from the app. Past bookings and reports keep showing it, including its image.
     */
    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        $cancelledCount = Booking::where('room_id', $room->id)
            ->where('status', 'active')
            ->where('start_time', '>', now())
            ->update(['status' => 'cancelled']);

        $pendingRequests = BookingRequest::where('room_id', $room->id)->where('status', 'pending')->with('user')->get();
        foreach ($pendingRequests as $pendingRequest) {
            $pendingRequest->update(['status' => 'rejected', 'admin_note' => 'The room was removed.']);
            $pendingRequest->user?->notify(new RequestProcessed($pendingRequest, 'reject'));
        }

        $room->delete();

        $message = 'Room deleted. Past bookings stay in history.';
        if ($cancelledCount > 0 || $pendingRequests->isNotEmpty()) {
            $message .= " {$cancelledCount} upcoming booking(s) cancelled and {$pendingRequests->count()} pending request(s) rejected.";
        }

        return back()->with('success', $message);
    }
}
