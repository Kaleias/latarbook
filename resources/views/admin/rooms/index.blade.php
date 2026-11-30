<x-header />

<main class="reports-page">
    <div class="reports-header">
        <h1>ROOM MANAGEMENT</h1>
        <p>Create, edit, or delete meeting rooms</p>
    </div>

    @if (session('success'))
        <div class="form-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="form-errors" style="margin-bottom: 20px;">
            <strong>The room was not saved:</strong>
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
        <button class="btn btn-confirm" onclick="openRoomModal()">+ NEW ROOM</button>
    </div>

    <div class="reports-list">
        @foreach($rooms as $room)
            <div class="report-row">
                <div class="report-row-header">
                    <div>
                        <h3>{{ $room->name }}</h3>
                        <span class="report-date">Floor {{ $room->floor }} | Capacity: {{ $room->capacity }}</span>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn btn-edit" style="padding: 6px 12px; font-size: 0.7rem;" 
                                onclick="openEditRoomModal(this)"
                                data-id="{{ $room->id }}"
                                data-name="{{ $room->name }}"
                                data-floor="{{ $room->floor }}"
                                data-capacity="{{ $room->capacity }}"
                                data-amenities="{{ implode(',', $room->amenities ?? []) }}">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.rooms.destroy', $room->id) }}" data-confirm="Delete {{ $room->name }}? Its upcoming bookings will be cancelled. Past bookings stay in history." data-confirm-title="Delete room" data-confirm-button="Delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-cancel-booking" style="padding: 6px 12px; font-size: 0.7rem;">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</main>

<!-- Create/Edit Modal -->
<div id="room-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card" style="max-width: 500px;">
        <span class="modal-close" onclick="closeRoomModal()">&times;</span>
        <h2 id="room-modal-title" style="text-align: center; margin-bottom: 20px;">NEW ROOM</h2>

        <form id="room-form" method="POST" action="{{ route('admin.rooms.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="room-method" name="_method" value="POST">

            <div class="form-group">
                <label>Room Image</label>
                <input type="file" name="image" accept="image/*" style="padding: 8px; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 6px; color: var(--text-color); width: 100%;">
                <small style="color: var(--muted-color); font-size: 0.75rem;">Leave blank to keep the current image or use the default.</small>
            </div>

            <div class="form-group">
                <label>Room Name</label>
                <input type="text" id="room-name" name="name" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Floor</label>
                    <input type="number" id="room-floor" name="floor" required>
                </div>
                <div class="form-group">
                    <label>Capacity</label>
                    <input type="number" id="room-capacity" name="capacity" required>
                </div>
            </div>

            <div class="form-group">
                <label>Amenities</label>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <label><input type="checkbox" name="amenities[]" value="display"> Display</label>
                    <label><input type="checkbox" name="amenities[]" value="wifi"> WiFi</label>
                    <label><input type="checkbox" name="amenities[]" value="whiteboard"> Whiteboard</label>
                </div>
            </div>

            <div class="booking-actions" style="margin-top: 24px;">
                <button type="button" class="btn btn-cancel" onclick="closeRoomModal()">CANCEL</button>
                <button type="submit" class="btn btn-confirm">SAVE ROOM</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRoomModal() {
        document.getElementById('room-modal-title').textContent = 'NEW ROOM';
        document.getElementById('room-form').action = "{{ route('admin.rooms.store') }}";
        document.getElementById('room-method').value = 'POST';
        document.getElementById('room-form').reset();
        document.getElementById('room-modal').style.display = 'flex';
    }

    function openEditRoomModal(el) {
        document.getElementById('room-modal-title').textContent = 'EDIT ROOM';
        document.getElementById('room-name').value = el.dataset.name;
        document.getElementById('room-floor').value = el.dataset.floor;
        document.getElementById('room-capacity').value = el.dataset.capacity;
        
        // Check the amenities boxes
        const amenities = el.dataset.amenities.split(',');
        document.querySelectorAll('input[name="amenities[]"]').forEach(cb => {
            cb.checked = amenities.includes(cb.value);
        });

        // Change form to PUT
        let actionUrl = "{{ route('admin.rooms.update', '__ID__') }}";
        document.getElementById('room-form').action = actionUrl.replace('__ID__', el.dataset.id);
        document.getElementById('room-method').value = 'PUT';

        document.getElementById('room-modal').style.display = 'flex';
    }

    function closeRoomModal() {
        document.getElementById('room-modal').style.display = 'none';
    }
</script>