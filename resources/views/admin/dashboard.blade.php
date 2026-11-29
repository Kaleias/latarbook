<x-header />

{{-- dashboard --}}

<div class="layout">
            <x-sidebar>
        <form method="GET" action="{{ route('adminHome') }}" class="filter-form">
            
            <!-- SCROLLABLE AREA -->
            <div style="flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 16px; padding-right: 4px;">
                
                <div class="sidebar-section">
                    <h3>Status Today</h3>
                    <div class="status-row">
                        <span class="status-label"><span class="status-dot status-dot--available"></span> Available</span>
                        <span class="status-count">{{ $availableCount }}</span>
                    </div>
                    <div class="status-row">
                        <span class="status-label"><span class="status-dot status-dot--partial"></span> Partial</span>
                        <span class="status-count">{{ $partialCount }}</span>
                    </div>
                    <div class="status-row">
                        <span class="status-label"><span class="status-dot status-dot--fully-booked"></span> Fully Booked</span>
                        <span class="status-count">{{ $bookedCount }}</span>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Booking Status</h3>
                    <label>
                        Booked Today
                        <input type="radio" name="booking_status" value="booked" 
                            onchange="this.form.submit()" 
                            {{ request('booking_status') === 'booked' ? 'checked' : '' }}>
                    </label>
                    <label>
                        Not Booked
                        <input type="radio" name="booking_status" value="available" 
                            onchange="this.form.submit()" 
                            {{ request('booking_status') === 'available' ? 'checked' : '' }}>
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>    
                            Display
                        </span>
                        <input type="checkbox" name="amenities[]" value="display" {{ in_array('display', request('amenities', [])) ? 'checked' : '' }}>
                    </label>
                    <label>
                        <span class="filter-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/></svg>    
                            WiFi
                        </span>
                        <input type="checkbox" name="amenities[]" value="wifi" {{ in_array('wifi', request('amenities', [])) ? 'checked' : '' }}>
                    </label>
                    <label>
                        <span class="filter-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="m7 21 5-5 5 5"/></svg>
                            Whiteboard
                        </span>
                        <input type="checkbox" name="amenities[]" value="whiteboard" {{ in_array('whiteboard', request('amenities', [])) ? 'checked' : '' }}>
                    </label>
                </div>
            </div>

            <!-- PINNED BUTTONS -->
            <div style="margin-top: auto; display: flex; flex-direction: column; gap: 8px; padding-top: 12px; border-top: 1px solid var(--lined-color); flex-shrink: 0;">
                <button type="submit" style="width: 100%; padding: 10px; background: var(--main-color); color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Apply Filters</button>
                <a href="{{ route('adminHome') }}" class="btn btn-cancel" style="text-align: center; text-decoration: none; display: block; padding: 10px; border: 1px solid var(--main-color); border-radius: 6px; color: var(--text-color);">Reset Filters</a>
            </div>
            
        </form>
    </x-sidebar>
    
    <main class="cards-grid-content">
        @if (session('success'))
            <div class="form-success">{{ session('success') }}</div>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 16px; flex-wrap: wrap;">
            <button type="button" class="mobile-filter-toggle" onclick="const f = document.querySelector('.layout > .sidebar'); f.classList.toggle('is-open'); if (f.classList.contains('is-open')) f.scrollIntoView({ behavior: 'smooth' });">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M7 12h10M10 18h4"/></svg>
                Filters
            </button>
            <div class="view-toggle" style="margin-bottom: 0;">
                <button data-view-toggle="view-grid" class="active">Grid</button>
                <button data-view-toggle="view-timeline">Timeline</button>
            </div>

            <!-- Sort Dropdown -->
            <form method="GET" action="{{ route('adminHome') }}" style="display: flex; align-items: center; margin-left: auto;">
                @if(request('floor')) @foreach(request('floor') as $f) <input type="hidden" name="floor[]" value="{{ $f }}"> @endforeach @endif
                @if(request('capacity')) <input type="hidden" name="capacity" value="{{ request('capacity') }}"> @endif
                @if(request('booking_status')) <input type="hidden" name="booking_status" value="{{ request('booking_status') }}"> @endif
                @if(request('amenities')) @foreach(request('amenities') as $a) <input type="hidden" name="amenities[]" value="{{ $a }}"> @endforeach @endif

                <select name="sort" onchange="this.form.submit()" style="background: var(--sec-bg-color); color: var(--text-color); border: 1px solid var(--lined-color); padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; outline: none; cursor: pointer;">
                    <option value="">Sort By: Default</option>
                    <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Room Name</option>
                    <option value="capacity_high" {{ request('sort') === 'capacity_high' ? 'selected' : '' }}>Capacity (High to Low)</option>
                    <option value="capacity_low" {{ request('sort') === 'capacity_low' ? 'selected' : '' }}>Capacity (Low to High)</option>
                </select>
            </form>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.rooms.index') }}" class="btn-new-booking">Manage Rooms</a>
            @endif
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

@if(auth()->user()->role === 'staff')
    <x-request-modal />
@else
    <x-booking-modal />
@endif

<script>
    document.querySelectorAll('[data-view-toggle]').forEach(btn => {
        btn.addEventListener('click', () => {
            const container = document.getElementById('view-container');
            container.className = btn.dataset.viewToggle;

            document.querySelectorAll('.view-toggle button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    function openBookingModal(el) {
        document.getElementById('modal-room-name').textContent     = el.dataset.name;
        document.getElementById('modal-room-floor').textContent    = 'Floor ' + el.dataset.floor;
        document.getElementById('modal-room-capacity').textContent = 'Up to ' + el.dataset.capacity + ' person';

        document.getElementById('modal-room-id').value = el.dataset.id;

        const slider = document.getElementById('attendees');
        slider.max = el.dataset.capacity;
        slider.value = 1;
        document.getElementById('attendees-value').textContent = '1';

        let actionUrl = "{{ route('bookings.store', ['id' => '__ID__']) }}";
        document.getElementById('booking-form').action = actionUrl.replace('__ID__', el.dataset.id);

        document.getElementById('booking-modal').style.display = 'flex';
    }

    function closeBookingModal() {
        document.getElementById('booking-modal').style.display = 'none';
    }

    document.getElementById('booking-modal').addEventListener('click', function(e) {
        if (e.target === this) closeBookingModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeBookingModal();
    });

    @if ($errors->any())
        document.getElementById('booking-modal').style.display = 'flex';
        
        let failedRoomId = "{{ old('room_id') }}";
        if (failedRoomId) {
            let baseUrl = "{{ route('bookings.store', ['id' => '__ID__']) }}";
            document.getElementById('booking-form').action = baseUrl.replace('__ID__', failedRoomId);
            document.getElementById('modal-room-id').value = failedRoomId;
        }

        let oldName = "{{ old('room_name') }}";
        let oldFloor = "{{ old('room_floor') }}";
        let oldCapacity = "{{ old('room_capacity') }}";

        if (oldName) {
            document.getElementById('modal-room-name').textContent = oldName;
            document.getElementById('modal-room-floor').textContent = 'Floor ' + oldFloor;
            document.getElementById('modal-room-capacity').textContent = 'Up to ' + oldCapacity + ' person';
            document.getElementById('attendees').max = oldCapacity;
        }
    @endif
</script>