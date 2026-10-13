<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function show($id)
    {
        $room = \App\Models\Room::findOrFail($id);
        return view('rooms.show', ['room' => $room]);
    }
}
