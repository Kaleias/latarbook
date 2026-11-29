@php
    $roomColors = \App\Models\Room::scheduleColors();
    $legendRooms = \App\Models\Room::orderBy('name')->get(['id', 'name']);
@endphp

{{-- Room filter chips: every room (including newly created ones) can be shown or hidden. --}}
<div class="room-chips" role="group" aria-label="Filter by room">
    @foreach ($legendRooms as $room)
        <label class="room-chip" style="--room-color: {{ $roomColors[$room->id] ?? '#64748b' }};">
            <input type="checkbox" class="room-filter" value="{{ $room->id }}" checked>
            {{ $room->name }}
        </label>
    @endforeach
</div>

<script>
    /**
     * Room filter: hides meetings of unticked rooms, updates each day's meeting count,
     * and remembers the choice in this browser so it stays the same when changing weeks.
     */
    const roomFilterStorageKey = 'latarbook.hiddenRooms';

    function readHiddenRooms() {
        try {
            return JSON.parse(localStorage.getItem(roomFilterStorageKey) || '[]');
        } catch (error) {
            return [];
        }
    }

    function applyRoomFilters() {
        const hiddenRooms = [...document.querySelectorAll('.room-filter')]
            .filter(box => !box.checked)
            .map(box => box.value);

        document.querySelectorAll('.agenda-item').forEach(item => {
            item.hidden = hiddenRooms.includes(item.dataset.roomId);
        });

        document.querySelectorAll('.agenda-day').forEach(day => {
            const visible = day.querySelectorAll('.agenda-item:not([hidden])').length;
            const total = day.querySelectorAll('.agenda-item').length;
            const counter = day.querySelector('.agenda-day-count');
            counter.textContent = visible === total
                ? `${total} ${total === 1 ? 'meeting' : 'meetings'}`
                : `${visible} of ${total} shown`;
            day.querySelector('.agenda-empty').hidden = visible > 0;
        });

        try {
            localStorage.setItem(roomFilterStorageKey, JSON.stringify(hiddenRooms));
        } catch (error) {
            // Storage unavailable (e.g. private mode): the filter still works for this page.
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const hiddenRooms = readHiddenRooms();
        document.querySelectorAll('.room-filter').forEach(box => {
            box.checked = !hiddenRooms.includes(box.value);
            box.addEventListener('change', applyRoomFilters);
        });
        applyRoomFilters();
    });
</script>
