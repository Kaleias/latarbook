<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use Carbon\Carbon;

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
            ->whereIn('status', ['active', 'completed'])
            ->get();

        // Build schedule array for the timeline view
        $schedule = [];
        foreach ($bookings as $booking) {
            $startHour = (int) $booking->start_time->format('H');
            $endHour = (int) $booking->end_time->format('H');
            $span = max(1, $endHour - $startHour);

            $schedule[$booking->room_id][] = [
                'id' => $booking->id,
                'title' => $booking->title,
                'start' => $startHour - 8,
                'span' => $span,
            ];
        }

        // Use the helper method to calculate statuses
        $statuses = $this->calculateStatuses($rooms, $bookings);

        // Sidebar counts
        $availableCount = collect($statuses)->filter(fn ($s) => $s === 'available')->count();
        $partialCount = collect($statuses)->filter(fn ($s) => $s === 'partial')->count();
        $bookedCount = collect($statuses)->filter(fn ($s) => $s === 'fully-booked')->count();

        $pendingRequests = collect();
        if (auth()->user()->role === 'admin') {
            $pendingRequests = BookingRequest::where('status', 'pending')
                ->with(['user', 'room'])
                ->get();
        }

        $floors = Room::distinct()->pluck('floor')->sort();

        if ($status = request('booking_status')) {
            if ($status === 'booked') {
                $query->whereHas('bookings', function($q) {
                    $q->whereDate('start_time', today())->where('status', 'active');
                });
            } elseif ($status === 'available') {
                $query->whereDoesntHave('bookings', function($q) {
                    $q->whereDate('start_time', today())->where('status', 'active');
                });
            }
        }

        // Sort Filter
        if ($sort = request('sort')) {
            if ($sort === 'name') {
                $query->orderBy('name', 'asc');
            } elseif ($sort === 'capacity_high') {
                $query->orderBy('capacity', 'desc');
            } elseif ($sort === 'capacity_low') {
                $query->orderBy('capacity', 'asc');
            }
        }


        return view('admin.dashboard', [
            'rooms' => $rooms,
            'schedule' => $schedule,
            'statuses' => $statuses,
            'availableCount' => $availableCount,
            'partialCount' => $partialCount,
            'bookedCount' => $bookedCount,
            'pendingRequests' => $pendingRequests,
            'floors' => $floors,
        ]);
    }

    public function staffRooms()
    {
        $rooms = Room::all();
        
        // Fetch today's bookings for these rooms
        $bookings = Booking::whereIn('room_id', $rooms->pluck('id'))
            ->whereDate('start_time', today())
            ->whereIn('status', ['active', 'completed'])
            ->get();

        // Use the helper method to calculate statuses
        $statuses = $this->calculateStatuses($rooms, $bookings);

        return view('staff.rooms', [
            'rooms' => $rooms,
            'statuses' => $statuses,
        ]);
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
        $weekStart = request('week') ? Carbon::parse(request('week'))->startOfWeek() : now()->startOfWeek();
        $weekEnd = $weekStart->copy()->endOfWeek();

        $query = Booking::with('room')
            ->whereBetween('start_time', [$weekStart, $weekEnd])
            ->whereIn('status', ['active', 'completed']);

        if ($scopeToDepartment) {
            $query->where('department', auth()->user()->department);
        }

        $bookings = $query->get();

        // Stats
        $upcoming = $bookings->filter(fn ($b) => $b->end_time >= now())->count();
        $completed = $bookings->filter(fn ($b) => $b->end_time < now())->count();
        $totalHours = $bookings->sum(fn ($b) => $b->start_time->diffInMinutes($b->end_time) / 60);

        // Scope cancelled count to the user's department if they are staff
        $cancelledQuery = Booking::where('status', 'cancelled');
        if ($scopeToDepartment) {
            $cancelledQuery->where('department', auth()->user()->department);
        }
        $cancelled = $cancelledQuery->count();

        // Grid — [dayIndex][hour] = booking
        $grid = [];
        foreach ($bookings as $booking) {
            $dayIndex = $booking->start_time->dayOfWeekIso - 1;  // 0 = Mon ... 6 = Sun
            $hour = (int) $booking->start_time->format('H');
            $grid[$dayIndex][$hour] = $booking;
        }

        return view($view, [
            'weekStart' => $weekStart,
            'grid' => $grid,
            'upcoming' => $upcoming,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'totalHours' => round($totalHours),
        ]);
    }

    /**
     * Helper method to calculate the status of each room.
     */
    private function calculateStatuses($rooms, $bookings)
    {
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

        return $statuses;
    }
}