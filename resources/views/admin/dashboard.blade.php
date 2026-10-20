<x-header />

<div class="layout">
    <x-sidebar>
        <form method="GET" action="{{ route('adminHome') }}" class="filter-form">

            <div class="sidebar-section">
                <h3>Status Today</h3>

                <div class="status-row">
                    <span class="status-label">
                        <span class="status-dot status-dot--available"></span>
                        Available
                    </span>
                    <span class="status-count">{{ $availableCount }}</span>
                </div>

                <div class="status-row">
                    <span class="status-label">
                        <span class="status-dot status-dot--partial"></span>
                        Partial
                    </span>
                    <span class="status-count">{{ $partialCount }}</span>
                </div>

                <div class="status-row">
                    <span class="status-label">
                        <span class="status-dot status-dot--fully-booked"></span>
                        Fully Booked
                    </span>
                    <span class="status-count">{{ $bookedCount }}</span>
                </div>
            </div>

            <div class="sidebar-section">
                <h3>Floor</h3>
                <label>
                    Floor 1
                    <input type="checkbox" name="floor[]" value="1"
                        {{ in_array(1, request('floor', [])) ? 'checked' : '' }}>
                </label>
                <label>
                    Floor 2
                    <input type="checkbox" name="floor[]" value="2"
                        {{ in_array(2, request('floor', [])) ? 'checked' : '' }}>
                </label>
                <label>
                    Floor 3
                    <input type="checkbox" name="floor[]" value="3"
                        {{ in_array(3, request('floor', [])) ? 'checked' : '' }}>
                </label>
            </div>

            <div class="sidebar-section">
                <h3>Minimum Capacity</h3>
                <div class="range-row">
                    <input type="range" id="capacity-slider" name="capacity" min="1" max="50"
                        value="{{ request('capacity', 1) }}"
                        oninput="document.getElementById('capacity-value').textContent = this.value">
                    <span id="capacity-value" class="range-value">{{ request('capacity', 1) }}</span>
                </div>
            </div>

            <div class="sidebar-section">
                <h3>Amenities</h3>
                <label>
                    <span class="filter-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-monitor preview-icon">
                            <rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>
                        </svg>    
                        Display
                    </span>
                    <input type="checkbox" name="amenities[]" value="display"
                        {{ in_array('display', request('amenities', [])) ? 'checked' : '' }}>
                </label>
                <label>
                    <span class="filter-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wifi preview-icon">
                            <path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>
                        </svg>    
                        WiFi
                    </span>
                    <input type="checkbox" name="amenities[]" value="wifi"
                        {{ in_array('wifi', request('amenities', [])) ? 'checked' : '' }}>
                </label>
                <label>
                    <span class="filter-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-presentation preview-icon">
                            <path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="m7 21 5-5 5 5"/>
                        </svg>
                        Whiteboard
                    </span>
                    <input type="checkbox" name="amenities[]" value="whiteboard"
                        {{ in_array('whiteboard', request('amenities', [])) ? 'checked' : '' }}>
                </label>
            </div>

            <button type="submit">Apply Filters</button>
        </form>
    </x-sidebar>
    
    <main class="cards-grid-content">

        @if (session('success'))
            <div class="form-success">{{ session('success') }}</div>
        @endif

        <div class="view-toggle">
            <button data-view-toggle="view-grid" class="active">Grid</button>
            <button data-view-toggle="view-timeline">Timeline</button>
        </div>

        <div id="view-container" class="view-grid">

            <div class="view-panel view-panel-grid">
                @foreach ($rooms as $room)
                    <x-meetingcards :room="$room" :status="$statuses[$room->id] ?? 'available'" />
                @endforeach
            </div>

            <div class="view-panel view-panel-timeline">
                <x-schedule-table :rooms="$rooms" :schedule="$schedule" />
            </div>

        </div>
    </main>
</div>

<x-booking-modal />

<script>
    // 1. The Grid/Timeline Toggle Logic
    document.querySelectorAll('[data-view-toggle]').forEach(btn => {
        btn.addEventListener('click', () => {
            const container = document.getElementById('view-container');
            container.className = btn.dataset.viewToggle;

            document.querySelectorAll('.view-toggle button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    // 2. The Booking Modal Logic
    function openBookingModal(el) {
        // Set header info
        document.getElementById('modal-room-name').textContent     = el.dataset.name;
        document.getElementById('modal-room-floor').textContent    = 'Floor ' + el.dataset.floor;
        document.getElementById('modal-room-capacity').textContent = 'Up to ' + el.dataset.capacity + ' person';

        // Set hidden room ID
        document.getElementById('modal-room-id').value = el.dataset.id;

        // Set attendees slider
        const slider = document.getElementById('attendees');
        slider.max = el.dataset.capacity;
        slider.value = 1;
        document.getElementById('attendees-value').textContent = '1';

        // Set form action dynamically
        let actionUrl = "{{ route('bookings.store', ['id' => '__ID__']) }}";
        document.getElementById('booking-form').action = actionUrl.replace('__ID__', el.dataset.id);

        // Show the modal
        document.getElementById('booking-modal').style.display = 'flex';
    }

    function closeBookingModal() {
        document.getElementById('booking-modal').style.display = 'none';
    }

    // Close on outside click & Escape
    document.getElementById('booking-modal').addEventListener('click', function(e) {
        if (e.target === this) closeBookingModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeBookingModal();
    });

    // 3. Auto-Open Modal on Validation Error (The Bug Fix)
        // 3. Auto-Open Modal on Validation Error (The Bug Fix)
    @if ($errors->any())
        document.getElementById('booking-modal').style.display = 'flex';
        
        // Rebuild Form Action
        let failedRoomId = "{{ old('room_id') }}";
        if (failedRoomId) {
            let baseUrl = "{{ route('bookings.store', ['id' => '__ID__']) }}";
            document.getElementById('booking-form').action = baseUrl.replace('__ID__', failedRoomId);
            document.getElementById('modal-room-id').value = failedRoomId;
        }

        // Rebuild Header
        let oldName = "{{ old('room_name') }}";
        let oldFloor = "{{ old('room_floor') }}";
        let oldCapacity = "{{ old('room_capacity') }}";

        if (oldName) {
            document.getElementById('modal-room-name').textContent = oldName;
            document.getElementById('modal-room-floor').textContent = 'Floor ' + oldFloor;
            document.getElementById('modal-room-capacity').textContent = 'Up to ' + oldCapacity + ' person';
            
            // Also set the slider max
            document.getElementById('attendees').max = oldCapacity;
        }
    @endif
</script>