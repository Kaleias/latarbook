<x-header />

<main class="bookings-page">

    <div class="bookings-header">
        <div>
            <h1>MY BOOKINGS</h1>
            <p>Manage reserved meeting rooms</p>
        </div>
        <a href="{{ route('adminHome') }}" class="btn-new-booking">+ New Booking</a>
    </div>

    @if (session('success'))
        <div class="form-success">{{ session('success') }}</div>
    @endif

    <div class="bookings-stats">
        <div class="stat-card">
            <span class="stat-label">Upcoming</span>
            <span class="stat-value">{{ $upcoming }}</span>
            <span class="stat-sub">This Week</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Completed</span>
            <span class="stat-value">{{ $completed }}</span>
            <span class="stat-sub">All Time</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Cancelled</span>
            <span class="stat-value">{{ $cancelled }}</span>
            <span class="stat-sub">All Time</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Hours Booked</span>
            <span class="stat-value">{{ $totalHours }}h</span>
            <span class="stat-sub">Total Reserved</span>
        </div>
    </div>

    <div class="bookings-filters">
        <a href="{{ route('admin.bookings.index', ['filter' => 'upcoming']) }}"
        class="filter-btn {{ request('filter', 'upcoming') === 'upcoming' ? 'active' : '' }}">Upcoming</a>

        <a href="{{ route('admin.bookings.index', ['filter' => 'past']) }}"
        class="filter-btn {{ request('filter') === 'past' ? 'active' : '' }}">Past</a>

        <a href="{{ route('admin.bookings.index', ['filter' => 'cancelled']) }}"
        class="filter-btn {{ request('filter') === 'cancelled' ? 'active' : '' }}">Cancelled</a>

        <input type="text" class="filter-search" placeholder="search booking">
    </div>

    <div class="bookings-list">
        <div class="bookings-list">
            @forelse ($grouped as $date => $dayBookings)
                <div class="booking-date-header">
                    {{ \Carbon\Carbon::parse($date)->format('D, d F Y') }}
                </div>

                @foreach ($dayBookings as $booking)
                    <div class="booking-item">
                        {{-- your existing booking item markup, unchanged --}}
                        <div class="booking-image">
                            <img src="{{ asset('images/' . $booking->room->image) }}" alt="">
                        </div>

                        <div class="booking-info">
                            @php
                                if ($booking->status === 'cancelled') {
                                    $status = 'Cancelled';
                                    $badgeClass = 'badge--cancelled';
                                } elseif ($booking->end_time < now()) {
                                    $status = 'Completed';
                                    $badgeClass = 'badge--completed';
                                } elseif ($booking->start_time < now() && $booking->end_time > now()) {
                                    $status = 'Ongoing';
                                    $badgeClass = 'badge--ongoing';
                                } else {
                                    $status = 'Upcoming';
                                    $badgeClass = 'badge--upcoming';
                                }
                            @endphp

                            <span class="booking-status-badge {{ $badgeClass }}">{{ $status }}</span>
                            <h3>{{ strtoupper($booking->title) }}</h3>

                            <div class="booking-meta">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin preview-icon">
                                        <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>
                                    </svg> 
                                    {{ $booking->room->name }} 
                                    - Floor 
                                    {{ $booking->room->floor }}
                                </span>
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users preview-icon">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/>
                                    </svg> 
                                    {{ $booking->attendees }} 
                                    Attendees
                                </span>
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock preview-icon">
                                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                    </svg> 
                                    {{ $booking->start_time->format('g:i A') }}
                                     - 
                                    {{ $booking->end_time->format('g:i A') }}
                                </span>
                                <span>{{ round($booking->start_time->diffInMinutes($booking->end_time) / 60) }}h</span>
                            </div>

                            <div class="booking-amenities">
                                @foreach ($booking->room->amenities ?? [] as $amenity)

                                    <span class="amenity-tag">{{ ucfirst($amenity) }}</span>
                                @endforeach
                            </div>
                        </div>

                        @if (auth()->user()->role === 'admin' && $booking->status === 'active')
                            <div class="booking-actions-col">
                                <button class="btn-edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-pen preview-icon">
                                        <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                                    </svg>Edit
                                </button>
                                <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-cancel-booking">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash preview-icon">
                                            <path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg> 
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
                @empty
                <p class="no-bookings">No bookings yet.</p>
            @endforelse
        </div>
    </div>

</main>