<x-header />

<main class="schedule-page">

    {{-- Greeting Banner --}}
    <div class="greeting-banner">
        <div class="greeting-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h2>GOOD MORNING, {{ strtoupper(auth()->user()->name) }}!</h2>
            <p>Here's your schedule and meeting updates for today.</p>
            <p class="greeting-date">📅 {{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

    {{-- Stats --}}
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

    {{-- Grid --}}
    <div class="schedule-main">
        <h2 class="schedule-heading">My Schedule</h2>
        <p class="schedule-subheading">Weekly Schedule - 8AM - 5PM</p>
        <x-week-schedule :weekStart="$weekStart" :grid="$grid" />
    </div>

</main>