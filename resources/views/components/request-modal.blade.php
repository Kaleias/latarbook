<div id="request-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card booking-modal-card">
        <span class="modal-close" onclick="closeRequestModal()">&times;</span>

        <div class="booking-header">
            <h1 id="req-room-name">{{ old('room_name', 'Meeting Room') }}</h1>
            <div class="booking-meta">
                <span id="req-room-floor">Floor {{ old('room_floor', '--') }}</span>
            </div>
        </div>

        <form id="request-form" class="booking-form" method="POST" action="{{ route('rooms.request') }}">
            @csrf
            <input type="hidden" id="req-room-id" name="room_id" value="{{ old('room_id') }}">
            <input type="hidden" id="req-room-name-input" name="room_name" value="{{ old('room_name') }}">
            <input type="hidden" id="req-room-floor-input" name="room_floor" value="{{ old('room_floor') }}">

            @if ($errors->any())
                <div class="form-errors" style="margin-bottom: 15px; text-align: left;">
                    <strong style="color: var(--error-color);">Please fix the following:</strong>
                    <ul style="color: var(--error-color); font-size: 0.85rem; margin-top: 5px; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label>Meeting Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Start Time</label>
                    <!-- UPDATED TO MATCH LAYOUT CLASS -->
                    <input type="text" name="start_time" class="my-custom-date" value="{{ old('start_time') }}" required>
                </div>
                <div class="form-group">
                    <label>End Time</label>
                    <!-- UPDATED TO MATCH LAYOUT CLASS -->
                    <input type="text" name="end_time" class="my-custom-date" value="{{ old('end_time') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Attendees</label>
                <input type="number" name="attendees" min="1" value="{{ old('attendees', 1) }}" required>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select name="department" required>
                    <option value="hr" {{ old('department') == 'hr' ? 'selected' : '' }}>HR</option>
                    <option value="finance" {{ old('department') == 'finance' ? 'selected' : '' }}>Finance</option>
                    <option value="it" {{ old('department') == 'it' ? 'selected' : '' }}>IT</option>
                    <option value="marketing" {{ old('department') == 'marketing' ? 'selected' : '' }}>Marketing</option>
                </select>
            </div>

            <div class="form-group">
                <label>Reason for Request</label>
                <textarea name="reason" required style="width: 100%; background: var(--sec-bg-color); border: 1px solid var(--lined-color); border-radius: 8px; padding: 12px; color: var(--text-color);">{{ old('reason') }}</textarea>
            </div>

            <div class="booking-actions">
                <button type="button" class="btn btn-cancel" onclick="closeRequestModal()">Cancel</button>
                <button type="submit" class="btn btn-confirm">Send Request</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRequestModal(el) {
        document.getElementById('req-room-name').textContent = el.dataset.name;
        document.getElementById('req-room-floor').textContent = 'Floor ' + el.dataset.floor;
        
        document.getElementById('req-room-id').value = el.dataset.id; 
        document.getElementById('req-room-name-input').value = el.dataset.name; 
        document.getElementById('req-room-floor-input').value = el.dataset.floor; 
        
        document.getElementById('request-modal').style.display = 'flex';
    }

    function closeRequestModal() {
        document.getElementById('request-modal').style.display = 'none';
    }

    // AUTO-OPEN MODAL IF THERE ARE ERRORS
    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('request-modal').style.display = 'flex';
        });
    @endif
</script>