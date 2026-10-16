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
        <a href="{{ route('bookings.index', ['filter' => 'upcoming']) }}"
        class="filter-btn {{ request('filter', 'upcoming') === 'upcoming' ? 'active' : '' }}">Upcoming</a>

        <a href="{{ route('bookings.index', ['filter' => 'past']) }}"
        class="filter-btn {{ request('filter') === 'past' ? 'active' : '' }}">Past</a>

        <a href="{{ route('bookings.index', ['filter' => 'cancelled']) }}"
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
                                <span>📍 {{ $booking->room->name }} - Floor {{ $booking->room->floor }}</span>
                                <span>👤 {{ $booking->attendees }} Attendees</span>
                                <span>🕐 {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}</span>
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
                                <button class="btn-edit">✏ Edit</button>
                                <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-cancel-booking">🗑 Cancel</button>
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