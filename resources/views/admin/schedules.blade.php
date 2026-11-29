<x-header />

<!-- Page wrapper: block layout so the schedule page scrolls inside the flex layout -->
<div style="display: block; width: 100%; height: 100%; overflow-y: auto; position: relative;">
    <main class="schedule-page" style="margin: 0; max-width: 100%; height: auto;">

        {{-- Greeting Banner --}}
        <div class="greeting-banner">
            <div class="greeting-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                @php
                    $hour = now()->hour;
                    $greeting = $hour < 12 ? 'GOOD MORNING' : ($hour < 18 ? 'GOOD AFTERNOON' : 'GOOD EVENING');
                @endphp
                <h2>{{ $greeting }}, {{ strtoupper(auth()->user()->name) }}!</h2>
                <p>Here's your schedule and meeting updates for today.</p>
                <p class="greeting-date">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 2v3"/><path d="M16 2v3"/><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/>
                    </svg>
                    {{ now()->format('l, d F Y') }}
                </p>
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
                <span class="stat-sub">This Week</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Cancelled</span>
                <span class="stat-value">{{ $cancelled }}</span>
                <span class="stat-sub">This Week</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Hours Booked</span>
                <span class="stat-value">{{ $totalHours }}h</span>
                <span class="stat-sub">Total Reserved</span>
            </div>
        </div>

        <div class="schedule-nav-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: var(--sec-bg-color); padding: 10px 20px; border-radius: 8px; border: 1px solid var(--lined-color);">
            <a href="?week={{ $weekStart->copy()->subWeek()->format('Y-m-d') }}" class="btn btn-cancel" style="padding: 8px 16px; font-size: 1.2rem;">&lsaquo;</a>
            
            <h2 style="color: var(--text-color); margin: 0; font-size: 1.1rem; font-weight: bold;">
                {{ $weekStart->format('d M') }} – {{ $weekStart->copy()->endOfWeek()->format('d M Y') }}
            </h2>
            
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.schedules') }}" class="btn btn-confirm" style="padding: 8px 16px; font-size: 0.8rem;">Today</a>
                <a href="?week={{ $weekStart->copy()->addWeek()->format('Y-m-d') }}" class="btn btn-cancel" style="padding: 8px 16px; font-size: 1.2rem;">&rsaquo;</a>
            </div>
        </div>

        <section class="agenda-card">
            <div class="agenda-card-header">
                <div>
                    <h2 class="schedule-heading">My Schedule</h2>
                    <p class="schedule-subheading">Meetings this week. Click one for details.</p>
                </div>
                <x-schedule-legend />
            </div>

            <x-week-schedule :weekStart="$weekStart" :grid="$grid" />
        </section>

    </main>

    {{-- Click-to-detail modal --}}
    <div id="schedule-details-modal" class="modal-overlay" style="display:none;">
        <div class="modal-card">
            <span class="modal-close" onclick="closeScheduleDetails()">&times;</span>

            <h2 id="modal-title">Meeting Title</h2>

            <div class="modal-grid">
                <p><strong>Room:</strong> <span id="modal-room"></span></p>
                <p><strong>Date:</strong> <span id="modal-date"></span></p>
                <p><strong>Time:</strong> <span id="modal-time"></span></p>
                <p><strong>Department:</strong> <span id="modal-dept"></span></p>
                <p><strong>Chairperson:</strong> <span id="modal-chair"></span></p>
                <p><strong>Attendees:</strong> <span id="modal-attendees"></span></p>
                <p><strong>Booked By:</strong> <span id="modal-booked-by"></span></p>
            </div>
        </div>
    </div>
</div> <!-- End page wrapper -->

<script>
    function showScheduleDetails(el) {
        document.getElementById('modal-title').textContent       = el.dataset.title;
        document.getElementById('modal-room').textContent        = el.dataset.room + ' (Floor ' + el.dataset.floor + ')';
        document.getElementById('modal-date').textContent        = el.dataset.date;
        document.getElementById('modal-time').textContent        = el.dataset.start + ' - ' + el.dataset.end;
        document.getElementById('modal-dept').textContent        = el.dataset.department;
        document.getElementById('modal-chair').textContent       = el.dataset.chairperson;
        document.getElementById('modal-attendees').textContent   = el.dataset.attendees;
        document.getElementById('modal-booked-by').textContent   = el.dataset.bookedBy;

        document.getElementById('schedule-details-modal').style.display = 'flex';
    }

    function closeScheduleDetails() {
        document.getElementById('schedule-details-modal').style.display = 'none';
    }

    document.getElementById('schedule-details-modal').addEventListener('click', function(e) {
        if (e.target === this) closeScheduleDetails();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeScheduleDetails();
    });
</script>