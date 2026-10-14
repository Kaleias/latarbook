@if (session('success'))
    <div class="form-success">{{ session('success') }}</div>
@endif
@vite(['resources/css/app.css'])
<div class="booking-page">
    <form class="booking-form" method="POST" action="{{ route('bookings.store', $room->id) }}">
    @csrf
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
        <div class="booking-header">
            <h1>{{ $room->name }}</h1>
            <div class="booking-meta">
                <span>Floor {{ $room->floor }}</span>
                <span>Up to {{ $room->capacity }} person</span>
            </div>
        </div>

        <div class="form-group">
            <label for="title">Meeting Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="start_time">Start Time</label>
                <input type="datetime-local" id="start_time" name="start_time" value="{{ old('start_time') }}">
            </div>
            <div class="form-group">
                <label for="end_time">End Time</label>
                <input type="datetime-local" id="end_time" name="end_time" value="{{ old('end_time') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="attendees">Attendees</label>
            <div class="range-row">
                <input type="range" id="attendees" name="attendees" 
                    min="1" max="{{ $room->capacity }}" value="{{ old('attendees', 1) }}"
                    oninput="document.getElementById('attendees-value').textContent = this.value">
                <span id="attendees-value" class="range-value">{{ old('attendees', 1) }}</span>
            </div>
        </div>

        <div class="form-group">
            <label for="chairperson">Chairperson</label>
            <input type="text" id="chairperson" name="chairperson" value="{{ old('chairperson') }}">
        </div>

        <div class="form-group">
            <label for="booked_by">Booked By</label>
            <input type="text" id="booked_by" name="booked_by" value="{{ old('booked_by') }}">
        </div>

        <div class="form-group">
            <label for="department">Department</label>
            <input type="text" id="department" name="department" value="{{ old('department') }}">
        </div>

        <div class="booking-actions">
            <a href="{{ route('adminHome') }}" class="btn btn-cancel">Cancel</a>
            <button type="submit" class="btn btn-confirm">Confirm Booking</button>
        </div>
    </form>
</div>