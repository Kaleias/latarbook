<div id="booking-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card booking-modal-card">

        <span class="modal-close" onclick="closeBookingModal()">&times;</span>

        <div class="booking-header">
            <h1 id="modal-room-name">Meeting Room</h1>
            <div class="booking-meta">
                <span id="modal-room-floor">Floor --</span>
                <span id="modal-room-capacity">Up to -- person</span>
            </div>
        </div>

        <form id="booking-form" class="booking-form" method="POST" action="">
            @csrf
            <input type="hidden" id="modal-room-id" name="room_id" value="">

            @if ($errors->any())
                <div class="form-errors">
                    <strong>Please fix the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="title">Meeting Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}">
                @error('title') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_time">Start Time</label>
                    <!-- CHANGED: Type text, custom class, no ID -->
                    <input type="text" name="start_time" class="my-custom-date" value="{{ old('start_time') }}">
                    @error('start_time') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="end_time">End Time</label>
                    <!-- CHANGED: Type text, custom class, no ID -->
                    <input type="text" name="end_time" class="my-custom-date" value="{{ old('end_time') }}">
                    @error('end_time') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="attendees">Attendees</label>
                <div class="range-row">
                    <input type="range" id="attendees" name="attendees"
                           min="1" max="20" value="{{ old('attendees', 1) }}"
                           oninput="document.getElementById('attendees-value').textContent = this.value">
                    <span id="attendees-value" class="range-value">{{ old('attendees', 1) }}</span>
                </div>
                @error('attendees') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="chairperson">Chairperson</label>
                <input type="text" id="chairperson" name="chairperson" value="{{ old('chairperson') }}">
                @error('chairperson') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="booked_by">Booked By</label>
                <input type="text" id="booked_by" name="booked_by" value="{{ old('booked_by') }}">
                @error('booked_by') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department">
                    <option value="">-- Select --</option>
                    <option value="hr" {{ old('department') === 'hr' ? 'selected' : '' }}>HR</option>
                    <option value="finance" {{ old('department') === 'finance' ? 'selected' : '' }}>Finance</option>
                    <option value="it" {{ old('department') === 'it' ? 'selected' : '' }}>IT</option>
                    <option value="marketing" {{ old('department') === 'marketing' ? 'selected' : '' }}>Marketing</option>
                </select>
                @error('department') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="booking-actions">
                <button type="button" class="btn btn-cancel" onclick="closeBookingModal()">Cancel</button>
                <button type="submit" class="btn btn-confirm">Confirm Booking</button>
            </div>
        </form>

    </div>
</div>