<?php

namespace App\Http\Controllers;

use App\Models\Room;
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
            'floor' => 'required|integer|min:0',       // <--- FIXED
            'capacity' => 'required|integer|min:1',    // <--- FIXED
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
            'floor' => 'required|integer|min:0',       // <--- FIXED
            'capacity' => 'required|integer|min:1',    // <--- FIXED
            'amenities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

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

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        // Optionally delete the image file from storage here if it's not the default
        $room->delete();

        return back()->with('success', 'Room deleted successfully!');
    }
}