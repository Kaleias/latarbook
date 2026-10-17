<!DOCTYPE html>
<html>
<head>
    <title>Book {{ $room->name }}</title>
    <style>
        body { font-family: Arial; background: #0D1117; color: #C4C4c4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .container { background: #171B23; padding: 2rem; border-radius: 12px; border: 1px solid #2a2f3a; width: 400px; }
        h1 { color: #fff; font-size: 1.5rem; margin-bottom: 1.5rem; }
        .room-info { background: #0D1117; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #2a2f3a; }
        .room-info p { margin: 0.3rem 0; }
        label { display: block; margin-top: 1rem; color: #C4C4c4; font-size: 0.9rem; }
        input, select { width: 100%; padding: 0.6rem; background: #0D1117; border: 1px solid #2a2f3a; border-radius: 6px; color: #fff; box-sizing: border-box; }
        button { background: #254AB9; color: #fff; border: none; padding: 0.8rem; border-radius: 6px; width: 100%; margin-top: 1.5rem; cursor: pointer; font-size: 1rem; }
        button:hover { background: #1a3a8a; }
        .back { color: #a0a0a0; text-decoration: none; display: inline-block; margin-top: 1rem; }
        .back:hover { color: #fff; }
        .error { color: #ef4444; font-size: 0.85rem; margin-top: 0.3rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Book {{ $room->name }}</h1>

        <div class="room-info">
            <p><strong>Floor:</strong> {{ $room->floor }}</p>
            <p><strong>Capacity:</strong> {{ $room->capacity }} people</p>
            <p><strong>Amenities:</strong> {{ is_array($room->amenities) ? implode(', ', $room->amenities) : $room->amenities }}</p>
        </div>

        <form method="POST" action="{{ route('book.store', $room) }}">
            @csrf

            <label>Meeting Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., Team Sync" required>
            @error('title') <p class="error">{{ $message }}</p> @enderror

            <label>Department</label>
            <select name="department" required>
                <option value="">-- Select Department --</option>
                @foreach(['Management', 'IT', 'Marketing', 'HR', 'Finance'] as $dept)
                    <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
            @error('department') <p class="error">{{ $message }}</p> @enderror

            <label>Date</label>
            <input type="date" name="date" value="{{ old('date') }}" min="{{ date('Y-m-d') }}" required>
            @error('date') <p class="error">{{ $message }}</p> @enderror

            <label>Start Time</label>
            <input type="time" name="start_time" value="{{ old('start_time') }}" required>
            @error('start_time') <p class="error">{{ $message }}</p> @enderror

            <label>End Time</label>
            <input type="time" name="end_time" value="{{ old('end_time') }}" required>
            @error('end_time') <p class="error">{{ $message }}</p> @enderror

            <button type="submit">Confirm Booking</button>
        </form>

        <a href="/" class="back">← Back to Rooms</a>
    </div>
</body>
</html>