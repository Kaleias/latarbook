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

    @for ($hour = 8; $hour <= 23; $hour++)
        <div class="week-row">
            <div class="week-time-col">
                {{ $hour > 12 ? $hour - 12 : $hour }}{{ $hour >= 12 ? 'PM' : 'AM' }}
            </div>

            @for ($d = 0; $d < 7; $d++)
                <div class="week-cell" style="position: relative;">
                    @if (!empty($grid[$d][$hour]))
                        @foreach ($grid[$d][$hour] as $index => $item)
                            @php
                                $b = $item['booking'];
                                $offset = $item['offset'];
                                $duration = $item['duration'];
                                
                                $topPx = $offset;
                                $heightPx = max(20, $duration); 

                                // Stagger overlaps
                                $leftOffset = $index * 10;
                                $widthCalc = 100 - ($index * 10);
                                $zIndex = 10 + $index;
                            @endphp

                            <div class="week-booking dept-{{ strtolower($b->department) }}"
                                style="position: absolute; top: {{ $topPx }}px; height: {{ $heightPx }}px; left: {{ $leftOffset }}%; width: {{ $widthCalc }}%; z-index: {{ $zIndex }}; border-left: 2px solid rgba(255,255,255,0.2);"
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
                                
                                <span style="font-weight: bold; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $b->title }}</span>
                                <span style="font-size: 0.65rem; opacity: 0.8;">
                                    {{ $b->start_time->format('g:i A') }} - {{ $b->end_time->format('g:i A') }}
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>
            @endfor
        </div>
    @endfor
</div>