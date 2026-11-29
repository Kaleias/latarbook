<x-header />

<div style="display: block; width: 100%; height: 100%; overflow-y: auto; position: relative;">
    <main class="schedule-page" style="margin: 0; max-width: 100%; height: auto;">

        <div class="page-title-block">
            <h1>MY SCHEDULE</h1>
            <p>View your daily and weekly meeting schedule. Click on a meeting to see more details.</p>
        </div>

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
                <span class="stat-sub">This Week</span>
            </div>
        </div>

        <div class="schedule-nav-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: var(--sec-bg-color); padding: 10px 20px; border-radius: 8px; border: 1px solid var(--lined-color);">
            <a href="?week={{ $weekStart->copy()->subWeek()->format('Y-m-d') }}" class="btn btn-cancel" style="padding: 8px 16px; font-size: 1.2rem;">&lsaquo;</a>
            
            <h2 style="color: var(--text-color); margin: 0; font-size: 1.1rem; font-weight: bold;">
                {{ $weekStart->format('d M') }} – {{ $weekStart->copy()->endOfWeek()->format('d M Y') }}
            </h2>
            
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('staff.schedules') }}" class="btn btn-confirm" style="padding: 8px 16px; font-size: 0.8rem;">Today</a>
                <a href="?week={{ $weekStart->copy()->addWeek()->format('Y-m-d') }}" class="btn btn-cancel" style="padding: 8px 16px; font-size: 1.2rem;">&rsaquo;</a>
            </div>
        </div>

        <div class="schedule-layout" style="display: flex; align-items: flex-start; flex-shrink: 0; width: 100%;">

            <div class="schedule-main" style="flex-shrink: 0; overflow-x: auto; width: 100%;">
                <h2 class="schedule-heading">My Schedule</h2>
                <p class="schedule-subheading">Weekly Schedule - 8AM - 12AM</p>
                <x-week-schedule :weekStart="$weekStart" :grid="$grid" />
            </div>

                        <aside class="schedule-legend" style="flex-shrink: 0;">
                <h3>Schedule Color</h3>
                <ul>
                    @php
                        // Same color logic as the week grid, so the legend colors match
                        $baseColors = [
                            '#38bdf8', '#f472b6', '#a78bfa', '#fb923c', 
                            '#22C55E', '#EAB308', '#ef4444', '#14b8a6'
                        ];
                        
                        $roomColorMap = [];
                        $usedColors = [];
                        $allRooms = \App\Models\Room::all();

                        foreach ($allRooms as $room) {
                            $baseColor = $baseColors[$room->id % count($baseColors)];
                            $color = $baseColor;
                            $attempt = 0;
                            while (in_array($color, $usedColors)) {
                                $attempt++;
                                $hex = str_replace('#', '', $baseColor);
                                $r = hexdec(substr($hex, 0, 2));
                                $g = hexdec(substr($hex, 2, 2));
                                $b = hexdec(substr($hex, 4, 2));
                                $shift = $attempt * 15; 
                                $r = ($r + $shift) % 255;
                                $g = ($g + $shift) % 255;
                                $b = ($b + $shift) % 255;
                                $color = sprintf("#%02x%02x%02x", $r, $g, $b);
                            }
                            $roomColorMap[$room->id] = $color;
                            $usedColors[] = $color;
                        }
                    @endphp
                    
                    @foreach($allRooms as $room)
                        <li>
                            <span class="legend-dot" style="background: {{ $roomColorMap[$room->id] }};"></span> 
                            {{ $room->name }}
                        </li>
                    @endforeach
                </ul>
            </aside>

        </div>

    </main>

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
</div>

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