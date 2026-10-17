@props(['weekStart', 'grid'])

<div class="week-schedule">
    <div class="week-header-row">
        <div class="week-time-col">GMT +00</div>
        @for ($i = 0; $i < 7; $i++)
            @php $d = $weekStart->copy()->addDays($i); @endphp
            <div class="week-day-header">
                <span class="day-name">{{ $d->format('D') }}</span>
                <span class="day-num">{{ $d->format('d.m') }}</span>
            </div>
        @endfor
    </div>

    @for ($hour = 8; $hour <= 17; $hour++)
        <div class="week-row">
            <div class="week-time-col">
                {{ $hour > 12 ? $hour - 12 : $hour }}{{ $hour >= 12 ? 'PM' : 'AM' }}
            </div>

            @for ($d = 0; $d < 7; $d++)
                <div class="week-cell">
                    @if (!empty($grid[$d][$hour]))
                        @php $b = $grid[$d][$hour]; @endphp
                        <div class="week-booking dept-{{ strtolower($b->department) }}"
                            data-title="{{ $b->title }}"
                            data-room="{{ $b->room->name ?? 'N/A' }}"
                            data-floor="{{ $b->room->floor ?? '' }}"
                            data-start="{{ $b->start_time->format('g:i A') }}"
                            data-end="{{ $b->end_time->format('g:i A') }}"
                            data-date="{{ $b->start_time->format('D, d M Y') }}"
                            data-department="{{ ucfirst($b->department) }}"
                            data-chairperson="{{ $b->chairperson }}"
                            data-attendees="{{ $b->attendees }}"
                            data-booked-by="{{ $b->booked_by }}"
                            onclick="showScheduleDetails(this)">
                            {{ $b->title }}
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    @endfor
</div>