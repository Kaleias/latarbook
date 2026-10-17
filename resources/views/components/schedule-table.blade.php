@props(['rooms', 'schedule' => []])

<div class="schedule">
    <div class="schedule-header">
        <div class="room-label"></div>
        @for ($h = 8; $h <= 17; $h++)
            <div class="time-header">{{ $h }}:00</div>
        @endfor
    </div>

    @foreach ($rooms as $room)
        @php
            $rowBookings = $schedule[$room->id] ?? [];
            $rowCollection = collect($rowBookings);
            $occupied = [];
            
            foreach ($rowBookings as $b) {
                for ($i = $b['start']; $i < $b['start'] + $b['span']; $i++) {
                    $occupied[$i] = true;
                }
            }
        @endphp

        <div class="schedule-row">
            <div class="room-label">{{ $room->name }}</div>

            @for ($col = 0; $col < 10; $col++)
                @php
                    $booking = $rowCollection->firstWhere('start', $col);
                @endphp

                @if ($booking)
                    <div class="booking-block" style="grid-column: {{ $col + 2 }} / span {{ $booking['span'] }};">
                        {{ $booking['title'] }}
                    </div>
                @elseif (!isset($occupied[$col]))
                    <div class="slot"></div>
                @endif
            @endfor
        </div>
    @endforeach
</div>