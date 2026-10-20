<x-header />

<main class="bookings-page">

    <div class="bookings-header">
        <div>
            <h1>MY BOOKINGS</h1>
            <p>Manage reserved meeting rooms</p>
        </div>
        <a href="{{ route('adminHome') }}" class="btn-new-booking">+ New Booking</a>
    </div>

    @if (session('success'))
        <div class="form-success">{{ session('success') }}</div>
    @endif

    <div class="bookings-stats">
        <div class="stat-card">
            <span class="stat-label">Upcoming</span>
            <span class="stat-value">{{ $upcoming }}</span>
            <span class="stat-sub">This Week</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Completed</span>
            <span class="stat-value">{{ $completed }}</span>
            <span class="stat-sub">All Time</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Cancelled</span>
            <span class="stat-value">{{ $cancelled }}</span>
            <span class="stat-sub">All Time</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Hours Booked</span>
            <span class="stat-value">{{ $totalHours }}h</span>
            <span class="stat-sub">Total Reserved</span>
        </div>
    </div>

    <div class="bookings-filters">
        <a href="{{ route('admin.bookings.index', ['filter' => 'upcoming']) }}"
        class="filter-btn {{ request('filter', 'upcoming') === 'upcoming' ? 'active' : '' }}">Upcoming</a>

        <a href="{{ route('admin.bookings.index', ['filter' => 'past']) }}"
        class="filter-btn {{ request('filter') === 'past' ? 'active' : '' }}">Past</a>

        <a href="{{ route('admin.bookings.index', ['filter' => 'cancelled']) }}"
        class="filter-btn {{ request('filter') === 'cancelled' ? 'active' : '' }}">Cancelled</a>

        <input type="text" id="booking-search" class="filter-search" placeholder="Search booking">
    </div>

    <div class="bookings-list" id="bookings-container">
        @forelse ($grouped as $date => $dayBookings)
            <div class="booking-date-header">
                {{ \Carbon\Carbon::parse($date)->format('D, d F Y') }}
            </div>

            @foreach ($dayBookings as $booking)
                <div class="booking-item">
                    <div class="booking-image">
                        <img src="{{ asset('images/' . $booking->room->image) }}" alt="">
                    </div>

                    <div class="booking-info">
                        @php
                            if ($booking->status === 'cancelled') {
                                $status = 'Cancelled';
                                $badgeClass = 'badge--cancelled';
                            } elseif ($booking->status === 'completed') {
                                $status = 'Completed';
                                $badgeClass = 'badge--completed';
                            } elseif ($booking->start_time < now() && $booking->end_time > now()) {
                                $status = 'Ongoing';
                                $badgeClass = 'badge--ongoing';
                            } else {
                                $status = 'Upcoming';
                                $badgeClass = 'badge--upcoming';
                            }
                        @endphp

                        <span class="booking-status-badge {{ $badgeClass }}">{{ $status }}</span>
                        <h3>{{ strtoupper($booking->title) }}</h3>

                        <div class="booking-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>
                                </svg> 
                                {{ $booking->room->name }} - Floor {{ $booking->room->floor }}
                            </span>
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/>
                                </svg> 
                                {{ $booking->attendees }} Attendees
                            </span>
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                </svg> 
                                {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                            </span>
                            <span>{{ round($booking->start_time->diffInMinutes($booking->end_time) / 60) }}h</span>
                        </div>

                        <div class="booking-amenities">
                            @foreach ($booking->room->amenities ?? [] as $amenity)
                                <span class="amenity-tag">{{ ucfirst($amenity) }}</span>
                            @endforeach
                        </div>
                    </div>

                    @if (auth()->user()->role === 'admin' && $booking->status === 'active' && $booking->end_time > now())
                        <div class="booking-actions-col">
                            <button class="btn-edit" 
                                    onclick="openEditModal(this)"
                                    data-id="{{ $booking->id }}"
                                    data-room="{{ $booking->room->name }}"
                                    data-floor="{{ $booking->room->floor }}"
                                    data-title="{{ $booking->title }}"
                                    data-start="{{ $booking->start_time->format('Y-m-d\TH:i') }}"
                                    data-end="{{ $booking->end_time->format('Y-m-d\TH:i') }}"
                                    data-attendees="{{ $booking->attendees }}"
                                    data-chairperson="{{ $booking->chairperson }}"
                                    data-booked_by="{{ $booking->booked_by }}"
                                    data-department="{{ $booking->department }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                                </svg>
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-cancel-booking">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg> 
                                    Cancel
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        @empty
            <p class="no-bookings">No bookings found.</p>
        @endforelse
    </div>
    <!-- Edit Booking Modal -->
    <div id="edit-booking-modal" class="modal-overlay" style="display:none;">
        <div class="modal-card booking-modal-card">
            <span class="modal-close" onclick="closeEditModal()">&times;</span>

            <div class="booking-header">
                <h1 id="edit-modal-room-name">Meeting Room</h1>
                <div class="booking-meta">
                    <span id="edit-modal-room-floor">Floor --</span>
                </div>
            </div>

            <form id="edit-booking-form" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="edit_title">Meeting Title</label>
                    <input type="text" id="edit_title" name="title" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_start_time">Start Time</label>
                        <input type="datetime-local" id="edit_start_time" name="start_time" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_end_time">End Time</label>
                        <input type="datetime-local" id="edit_end_time" name="end_time" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_attendees">Attendees</label>
                    <div class="range-row">
                        <input type="range" id="edit_attendees" name="attendees" min="1" max="50" required
                            oninput="document.getElementById('edit_attendees-value').textContent = this.value">
                        <span id="edit_attendees-value" class="range-value">1</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_chairperson">Chairperson</label>
                    <input type="text" id="edit_chairperson" name="chairperson" required>
                </div>

                <div class="form-group">
                    <label for="edit_booked_by">Booked By</label>
                    <input type="text" id="edit_booked_by" name="booked_by" required>
                </div>

                <div class="form-group">
                    <label for="edit_department">Department</label>
                    <select id="edit_department" name="department" required>
                        <option value="hr">HR</option>
                        <option value="finance">Finance</option>
                        <option value="it">IT</option>
                        <option value="marketing">Marketing</option>
                    </select>
                </div>

                <div class="booking-actions">
                    <button type="button" class="btn btn-cancel" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn btn-confirm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</main>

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
        document.getElementById('modal-room-name').textContent     = el.dataset.name;
        document.getElementById('modal-room-floor').textContent    = 'Floor ' + el.dataset.floor;
        document.getElementById('modal-room-capacity').textContent = 'Up to ' + el.dataset.capacity + ' person';

        // Set the hidden input
        document.getElementById('modal-room-id').value = el.dataset.id;

        const slider = document.getElementById('attendees');
        slider.max = el.dataset.capacity;
        slider.value = document.getElementById('attendees').value || 1; // Keep old value if exists
        document.getElementById('attendees-value').textContent = slider.value;

        // Set the form action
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

    // 3. Auto-Open Modal on Validation Error
    @if ($errors->any())
        // Show the modal
        document.getElementById('booking-modal').style.display = 'flex';
        
        // Re-build the form action using the old room_id
        let oldRoomId = "{{ old('room_id') }}";
        if (oldRoomId) {
            let actionUrl = "{{ route('bookings.store', ['id' => '__ID__']) }}";
            document.getElementById('booking-form').action = actionUrl.replace('__ID__', oldRoomId);
            document.getElementById('modal-room-id').value = oldRoomId;
            
            // Optional: Re-fill the room header name if you want
            document.getElementById('modal-room-name').textContent = 'Meeting Room ' + oldRoomId; 
        }
    @endif
</script>