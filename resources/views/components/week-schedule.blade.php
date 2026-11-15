@props(['weekStart', 'grid'])

@php
    // Base palette
    $baseColors = [
        '#38bdf8', // Blue
        '#f472b6', // Pink
        '#a78bfa', // Purple
        '#fb923c', // Orange
        '#22C55E', // Green
        '#EAB308', // Yellow
        '#ef4444', // Red
        '#14b8a6', // Teal
    ];
    
    // We need to pre-calculate the colors for all rooms so the Legend matches perfectly.
    // We'll generate a unique color per room ID and store it.
    $roomColorMap = [];
    $usedColors = [];
    $allRooms = \App\Models\Room::all();

    foreach ($allRooms as $room) {
        $baseColor = $baseColors[$room->id % count($baseColors)];
        
        // If the base color is already used, generate a new one by shifting the hex value
        $color = $baseColor;
        $attempt = 0;
        while (in_array($color, $usedColors)) {
            $attempt++;
            // Slightly shift the color by mixing it with a small amount of white/black
            // This is a simple hex shift. It guarantees a new color.
            $hex = str_replace('#', '', $baseColor);
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            
            // Shift the RGB values slightly based on the attempt count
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
                                $leftOffset = $index * 10; 
                                $widthCalc = 100 - ($index * 10);
                                $zIndex = 10 + $index;
                                
                                // Get the pre-calculated unique color for this room
                                $color = $roomColorMap[$b->room_id] ?? '#64748b';
                            @endphp

                            <div class="week-booking"
                                style="position: absolute; top: 0; left: {{ $leftOffset }}%; width: {{ $widthCalc }}%; height: 100%; z-index: {{ $zIndex }}; background-color: {{ $color }}; border-left: 2px solid rgba(255,255,255,0.2); padding: 4px; border-radius: 4px; overflow: hidden;"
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
                                
                                <span style="font-weight: bold; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.75rem; color: #fff;">{{ $b->title }}</span>
                                <span style="font-size: 0.65rem; opacity: 0.9; display: block; margin-top: 2px; color: #fff;">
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