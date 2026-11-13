<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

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
            'floor' => 'required|integer',
            'capacity' => 'required|integer',
            'amenities' => 'nullable|array',
        ]);

        Room::create([
            'name' => $validated['name'],
            'floor' => $validated['floor'],
            'capacity' => $validated['capacity'],
            'image' => 'room1.jpeg', // Default image for new rooms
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
            'floor' => 'required|integer',
            'capacity' => 'required|integer',
            'amenities' => 'nullable|array',
        ]);

        $room->update([
            'name' => $validated['name'],
            'floor' => $validated['floor'],
            'capacity' => $validated['capacity'],
            'amenities' => $validated['amenities'] ?? [],
        ]);

        return back()->with('success', 'Room updated successfully!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return back()->with('success', 'Room deleted successfully!');
    }
}