<div id="request-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card booking-modal-card">
        <span class="modal-close" onclick="closeRequestModal()">&times;</span>

        <div class="booking-header">
            <h1 id="req-room-name">Meeting Room</h1>
            <div class="booking-meta">
                <span id="req-room-floor">Floor --</span>
            </div>
        </div>

        <form id="request-form" class="booking-form" method="POST" action="{{ route('rooms.request') }}">
            @csrf
            <input type="hidden" id="req-room-id" name="room_id" value="">

            <div class="form-group">
                <label>Meeting Title</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Start Time</label>
                    <input type="datetime-local" name="start_time" required>
                </div>
                <div class="form-group">
                    <label>End Time</label>
                    <input type="datetime-local" name="end_time" required>
                </div>
            </div>

            <div class="form-group">
                <label>Attendees</label>
                <input type="number" name="attendees" min="1" value="1" required>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select name="department" required>
                    <option value="hr">HR</option>
                    <option value="finance">Finance</option>
                    <option value="it">IT</option>
                    <option value="marketing">Marketing</option>
                </select>
            </div>

            <div class="form-group">
                <label>Reason for Request</label>
                <textarea name="reason" required style="width: 100%; background: var(--sec-bg-color); border: 1px solid var(--lined-color); border-radius: 8px; padding: 12px; color: var(--text-color);"></textarea>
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
        document.getElementById('request-modal').style.display = 'flex';
    }
    
    function closeRequestModal() {
        document.getElementById('request-modal').style.display = 'none';
    }
</script>