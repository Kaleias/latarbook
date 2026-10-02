<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
    <style>
        body { font-family: Arial; background: #0D1117; color: #C4C4c4; padding: 2rem; margin: 0; }
        .container { max-width: 500px; margin: 0 auto; background: #171B23; padding: 2rem; border-radius: 12px; border: 1px solid #2a2f3a; }
        h1 { color: #fff; }
        label { display: block; margin-top: 1rem; color: #C4C4c4; font-size: 0.9rem; }
        input, select { width: 100%; padding: 0.6rem; background: #0D1117; border: 1px solid #2a2f3a; border-radius: 6px; color: #fff; box-sizing: border-box; }
        button { background: #254AB9; color: #fff; border: none; padding: 0.8rem; border-radius: 6px; width: 100%; margin-top: 1.5rem; cursor: pointer; font-size: 1rem; }
        .back { color: #a0a0a0; text-decoration: none; display: inline-block; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Booking</h1>

        <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
            @csrf
            @method('PUT')

            <label>Meeting Title</label>
            <input type="text" name="title" value="{{ $booking->title }}" required>

            <label>Department</label>
            <select name="department" required>
                @foreach(['Management', 'IT', 'Marketing', 'HR', 'Finance'] as $dept)
                    <option value="{{ $dept }}" {{ $booking->department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>

            <label>Room</label>
            <select name="room_id" required>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ $booking->room_id == $room->id ? 'selected' : '' }}>{{ $room->name }}</option>
                @endforeach
            </select>

            <label>Date</label>
            <input type="date" name="date" value="{{ $booking->date }}" required>

            <label>Start Time</label>
            <input type="time" name="start_time" value="{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}" required>

            <label>End Time</label>
            <input type="time" name="end_time" value="{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}" required>

            <button type="submit">Update Booking</button>
        </form>

        <a href="{{ route('admin.bookings') }}" class="back">← Back to Bookings</a>
    </div>
</body>
</html>