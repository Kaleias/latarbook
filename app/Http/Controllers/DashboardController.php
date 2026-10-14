<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;

class DashboardController extends Controller
{
    public function adminHome()
    {
        $query = Room::query();

        if ($floors = request('floor')) {
            $query->whereIn('floor', $floors);
        }

        if ($capacity = request('capacity')) {
            $query->where('capacity', '>=', $capacity);
        }

        if ($amenities = request('amenities')) {
            foreach ($amenities as $amenity) {
                $query->whereJsonContains('amenities', $amenity);
            }
        }

        $rooms = $query->get();

        $bookings = Booking::whereIn('room_id', $rooms->pluck('id'))
            ->whereDate('start_time', today())
            ->get();

        $schedule = [];

        foreach ($bookings as $booking) {
            $startHour = (int) $booking->start_time->format('H');
            $endHour   = (int) $booking->end_time->format('H');
            $span      = max(1, $endHour - $startHour);

            $schedule[$booking->room_id][] = [
                'id'    => $booking->id,
                'title' => $booking->title,
                'start' => $startHour - 8,
                'span'  => $span,
            ];
        }


        $statuses = [];

        foreach ($rooms as $room) {
            $bookedHours = 0;

           foreach ($bookings as $booking) {
                if ($booking->room_id == $room->id) {
                    $bookedHours += $booking->start_time->diffInMinutes($booking->end_time) / 60;
                }
            }

            if ($bookedHours >= 7) {
                $statuses[$room->id] = 'fully-booked';
            } elseif ($bookedHours >= 4) {
                $statuses[$room->id] = 'partial';
            } else {
                $statuses[$room->id] = 'available';
            }
        }

        $availableCount = collect($statuses)->filter(fn($s) => $s === 'available')->count();
        $partialCount   = collect($statuses)->filter(fn($s) => $s === 'partial')->count();
        $bookedCount    = collect($statuses)->filter(fn($s) => $s === 'fully-booked')->count();


        return view('admin.dashboard', [
            'rooms'          => $rooms,
            'schedule'       => $schedule,
            'statuses'       => $statuses,
            'availableCount' => $availableCount,
            'partialCount'   => $partialCount,
            'bookedCount'    => $bookedCount,
        ]);
    }
    public function staffHome()
    {
        // whatever staff needs
        return view('staff.dashboard');
    }
}