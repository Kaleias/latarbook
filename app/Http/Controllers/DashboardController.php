<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Admin room dashboard.
     *
     * Applies the sidebar filters (floor, minimum capacity, amenities, booked today or not) and sorting,
     * then builds today's timeline (hours offset from 8 AM) and each room's status for the status counts.
     */
    public function adminHome()
    {
        $query = Room::query();

        // 1. APPLY FILTERS FIRST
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

        if ($status = request('booking_status')) {
            if ($status === 'booked') {
                $query->whereHas('bookings', function ($q) {
                    $q->whereDate('start_time', today())
                        ->where('status', 'active')
                        ->where('end_time', '>=', now());
                });
            } elseif ($status === 'available') {
                $query->whereDoesntHave('bookings', function ($q) {
                    $q->whereDate('start_time', today())
                        ->where('status', 'active')
                        ->where('end_time', '>=', now());
                });
            }
        }

        // 2. APPLY SORTING SECOND
        if ($sort = request('sort')) {
            if ($sort === 'name') {
                $query->orderBy('name', 'asc');
            } elseif ($sort === 'capacity_high') {
                $query->orderBy('capacity', 'desc');
            } elseif ($sort === 'capacity_low') {
                $query->orderBy('capacity', 'asc');
            }
        }

        // 3. FETCH ROOMS THIRD
        $rooms = $query->get();

        // 4. GET BOOKINGS FOR THOSE ROOMS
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

        $statuses = $this->calculateStatuses($rooms, $bookings);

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

        $bookings = Booking::whereIn('room_id', $rooms->pluck('id'))
            ->whereDate('start_time', today())
            ->whereIn('status', ['active', 'completed'])
            ->get();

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

    /**
     * Build the weekly schedule page shared by admin and staff.
     *
     * The week shown comes from ?week= (defaults to this week). Stats cover that week only.
     * $grid[day][hour] holds each booking with its minute offset and duration so the view can position it.
     */
    private function renderSchedules($view, $scopeToDepartment)
    {
        $weekStart = request('week') ? Carbon::parse(request('week'))->startOfWeek() : now()->startOfWeek();
        $weekEnd = $weekStart->copy()->endOfWeek();
        $now = now();

        $query = Booking::with('room')
            ->whereBetween('start_time', [$weekStart, $weekEnd])
            ->whereIn('status', ['active', 'completed']);

        if ($scopeToDepartment) {
            $query->where('department', auth()->user()->department);
        }

        $bookings = $query->get();

        $upcoming = 0;
        $completed = 0;

        foreach ($bookings as $b) {
            if ($b->end_time < $now) {
                $completed++;
            } elseif ($b->start_time > $now) {
                $upcoming++;
            }
        }

        $cancelledQuery = Booking::where('status', 'cancelled')
            ->whereBetween('start_time', [$weekStart, $weekEnd]);
        if ($scopeToDepartment) {
            $cancelledQuery->where('department', auth()->user()->department);
        }
        $cancelled = $cancelledQuery->count();

        $totalHours = $bookings->sum(fn ($b) => $b->start_time->diffInMinutes($b->end_time) / 60);

        // Group bookings by day (0 = Monday) and start hour for the week grid
        $grid = [];
        foreach ($bookings as $booking) {
            $dayIndex = $booking->start_time->dayOfWeekIso - 1;
            $hour = (int) $booking->start_time->format('H');

            $offsetMinutes = (int) $booking->start_time->format('i');
            $durationMinutes = $booking->start_time->diffInMinutes($booking->end_time);

            $grid[$dayIndex][$hour][] = [
                'booking' => $booking,
                'offset' => $offsetMinutes,
                'duration' => $durationMinutes,
            ];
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
     * Today's status per room from the hours already booked:
     * 7+ hours = fully-booked, 4-7 hours = partial, under 4 hours = available.
     *
     * @return array<int, string>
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
