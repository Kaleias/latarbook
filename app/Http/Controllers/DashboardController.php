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

        // FIXED: Only consider a room "Booked" if it has an ongoing or upcoming meeting today.
        // If it only had a meeting yesterday, or ended at 9 AM, it's "Available" now.
        if ($status = request('booking_status')) {
            if ($status === 'booked') {
                $query->whereHas('bookings', function($q) {
                    $q->whereDate('start_time', today())
                      ->where('status', 'active')
                      ->where('end_time', '>=', now()); // <--- FIXED
                });
            } elseif ($status === 'available') {
                $query->whereDoesntHave('bookings', function($q) {
                    $q->whereDate('start_time', today())
                      ->where('status', 'active')
                      ->where('end_time', '>=', now()); // <--- FIXED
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

    // ... (rest of the controller stays the same)