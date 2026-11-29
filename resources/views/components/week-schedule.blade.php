@props(['weekStart', 'grid'])

@php
    $roomColors = \App\Models\Room::scheduleColors();
    $now = now();

    /*
     * $grid is keyed [day 0-6][start hour][] (see DashboardController::renderSchedules).
     * Flatten it into one time-ordered list of meetings per day for the agenda.
     */
    $days = collect(range(0, 6))->map(function (int $dayIndex) use ($grid, $weekStart) {
        $meetings = collect($grid[$dayIndex] ?? [])
            ->flatten(1)
            ->pluck('booking')
            ->sortBy('start_time')
            ->values();

        return ['date' => $weekStart->copy()->addDays($dayIndex), 'meetings' => $meetings];
    });
@endphp

{{-- Weekly agenda: every day of the week with its meetings in time order. Click a meeting for details. --}}
<div class="agenda">
    @foreach ($days as $day)
        @php $isToday = $day['date']->isToday(); @endphp

        <section class="agenda-day {{ $isToday ? 'is-today' : '' }}">
            <header class="agenda-day-header">
                <h3>
                    {{ strtoupper($day['date']->format('l, d M')) }}
                    @if ($isToday)
                        <span class="agenda-today-tag">TODAY</span>
                    @endif
                </h3>
                <span class="agenda-day-count" data-total="{{ $day['meetings']->count() }}">
                    {{ $day['meetings']->count() }} {{ Str::plural('meeting', $day['meetings']->count()) }}
                </span>
            </header>

            <p class="agenda-empty" @if ($day['meetings']->isNotEmpty()) hidden @endif>No meetings.</p>

            @foreach ($day['meetings'] as $b)
                @php
                    $color = $roomColors[$b->room_id] ?? '#64748b';
                    $isNow = $b->start_time <= $now && $b->end_time > $now;
                    $isPast = $b->end_time <= $now;
                @endphp

                <button type="button"
                    class="agenda-item {{ $isNow ? 'is-now' : '' }} {{ $isPast ? 'is-past' : '' }}"
                    style="--room-color: {{ $color }};"
                    data-room-id="{{ $b->room_id }}"
                    data-title="{{ $b->title }}"
                    data-room="{{ $b->room->name ?? 'N/A' }}"
                    data-floor="{{ $b->room->floor ?? '' }}"
                    data-start="{{ $b->start_time->format('g:i A') }}"
                    data-end="{{ $b->end_time->format('g:i A') }}"
                    data-date="{{ $b->start_time->format('D, d M Y') }}"
                    data-department="{{ \App\Models\Department::nameFor($b->department) }}"
                    data-chairperson="{{ $b->chairperson }}"
                    data-attendees="{{ $b->attendees }}"
                    data-booked-by="{{ $b->booked_by }}"
                    onclick="showScheduleDetails(this)">

                    <span class="agenda-time">
                        {{ $b->start_time->format('g:i') }}{{ $b->start_time->format('A') === $b->end_time->format('A') ? '' : ' '.$b->start_time->format('A') }}
                        &ndash; {{ $b->end_time->format('g:i A') }}
                        @if ($isNow)
                            <span class="agenda-status agenda-status--now">Now</span>
                        @elseif ($isPast)
                            <span class="agenda-status">Done</span>
                        @endif
                    </span>

                    <span class="agenda-title">
                        {{ $b->title }}
                        <small>Chair: {{ $b->chairperson }} &middot; {{ $b->attendees }} {{ Str::plural('attendee', $b->attendees) }}</small>
                    </span>

                    <span class="agenda-room">
                        <span class="agenda-dot"></span>
                        {{ $b->room->name ?? 'N/A' }}
                    </span>

                    <span class="agenda-dept">{{ \App\Models\Department::nameFor($b->department) }}</span>
                </button>
            @endforeach
        </section>
    @endforeach
</div>
