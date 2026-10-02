<!DOCTYPE html>
<html>
<head>
    <title>All Bookings</title>
    <style>
        body { font-family: Arial; background: #0D1117; color: #C4C4c4; padding: 2rem; margin: 0; }
        h1 { color: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 0.6rem; text-align: left; border-bottom: 1px solid #2a2f3a; }
        th { background: #171B23; color: #fff; }
        tr:hover { background: #171B23; }
        .btn { padding: 0.3rem 0.8rem; border-radius: 4px; text-decoration: none; color: #fff; font-size: 0.85rem; margin-right: 0.3rem; display: inline-block; }
        .btn-edit { background: #254AB9; }
        .btn-delete { background: #ef4444; border: none; cursor: pointer; color: #fff; padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 0.85rem; }
        .success { background: #064e3b; color: #34d399; padding: 0.8rem; border-radius: 6px; margin-bottom: 1rem; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; }
        .btn-new { background: #22c55e; padding: 0.6rem 1rem; border-radius: 6px; color: #fff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>All Bookings</h1>
        <a href="/" class="btn-new">← Back to Rooms</a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Department</th>
                <th>Room</th>
                <th>Date</th>
                <th>Start</th>
                <th>End</th>
                <th>By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->title }}</td>
                    <td>{{ $booking->department }}</td>
                    <td>{{ $booking->room->name ?? 'N/A' }}</td>
                    <td>{{ $booking->date }}</td>
                    <td>{{ $booking->start_time }}</td>
                    <td>{{ $booking->end_time }}</td>
                    <td>{{ $booking->user->name ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-edit">Edit</a>
                        <form method="POST" action="{{ route('admin.bookings.delete', $booking) }}" style="display:inline;" onsubmit="return confirm('Delete this booking?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>