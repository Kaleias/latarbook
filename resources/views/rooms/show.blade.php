
@vite(['resources/css/app.css'])
<div class="booking-page">
    <form class="booking-form" method="POST" action="{{ route('bookings.store', $room->id) }}">
    @csrf
        <div class="booking-header">
            <h1>{{ $room->name }}</h1>
            <div class="booking-meta">
                <span>Floor {{ $room->floor }}</span>
                <span>Up to {{ $room->capacity }} person</span>
            </div>
        </div>

        <div class="form-group">
            <label for="title">Meeting Title</label>
            <input type="text" id="title" name="title">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="start_time">Start Time</label>
                <input type="datetime-local" id="start_time" name="start_time">
            </div>
            <div class="form-group">
                <label for="end_time">End Time</label>
                <input type="datetime-local" id="end_time" name="end_time">
            </div>
        </div>

        <div class="form-group">
            <label for="attendees">Attendees</label>
            <div class="range-row">
                <input type="range" id="attendees" name="attendees" 
                    min="1" max="{{ $room->capacity }}" value="1"
                    oninput="document.getElementById('attendees-value').textContent = this.value">
                <span id="attendees-value" class="range-value">1</span>
            </div>
        </div>

        <div class="form-group">
            <label for="chairperson">Chairperson</label>
            <input type="text" id="chairperson" name="chairperson">
        </div>

        <div class="form-group">
            <label for="booked_by">Booked By</label>
            <input type="text" id="booked_by" name="booked_by">
        </div>

        <div class="form-group">
            <label for="department">Department</label>
            <input type="text" id="department" name="department">
        </div>

        <div class="booking-actions">
            <button type="button" class="btn btn-cancel">Cancel</button>
            <button type="submit" class="btn btn-confirm">Confirm Booking</button>
        </div>
    </form>
</div>