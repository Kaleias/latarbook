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

    public function adminSchedules()
    {
        return $this->renderSchedules('admin.schedules', false);
    }

    public function staffSchedules()
    {
        return $this->renderSchedules('staff.schedules', true);
    }

    private function renderSchedules($view, $scopeToDepartment)
    {
        $weekStart = now()->startOfWeek();
        $weekEnd   = now()->endOfWeek();

        $query = Booking::with('room')
            ->whereBetween('start_time', [$weekStart, $weekEnd])
            ->where('status', 'active');

        if ($scopeToDepartment) {
            $query->where('department', auth()->user()->department);
        }

        $bookings = $query->get();

        // Stats
        $upcoming   = $bookings->filter(fn($b) => $b->end_time >= now())->count();
        $completed  = $bookings->filter(fn($b) => $b->end_time < now())->count();
        $cancelled  = Booking::where('status', 'cancelled')->count();
        $totalHours = $bookings->sum(fn($b) => $b->start_time->diffInMinutes($b->end_time) / 60);

        // Grid — [dayIndex][hour] = booking
        $grid = [];
        foreach ($bookings as $booking) {
            $dayIndex = $booking->start_time->dayOfWeekIso - 1;  // 0 = Mon ... 6 = Sun
            $hour     = (int) $booking->start_time->format('H');
            $grid[$dayIndex][$hour] = $booking;
        }

        return view($view, [
            'weekStart'  => $weekStart,
            'grid'       => $grid,
            'upcoming'   => $upcoming,
            'completed'  => $completed,
            'cancelled'  => $cancelled,
            'totalHours' => round($totalHours),
        ]);
    }
}