<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
    
    @vite(['resources/css/style.css'])
    @vite(['resources/js/scripts.js'])
    
    <title>System</title>
</head>
<body>
    <header class="header">
        <a href="#" class="logo">LATARSMART<span>PA</span></a>
        <nav class="navbar">
            <a href="#room">Rooms</a>
            @auth
                <a href="#book">Bookings</a>
                @if(auth()->user()->role === 'staff')
                    <a href="/staff/dashboard">Dashboard</a>
                @endif
                @if(auth()->user()->role === 'admin')
                    <a href="/admin/dashboard">Admin Panel</a>
                    <a href="/admin/users">Users</a>
                    <a href="/admin/rooms">Manage Rooms</a>
                    <a href="/admin/bookings">Bookings</a>
                @endif
            @endauth
            @guest
                <a href="/login">Login</a>
            @endguest
        </nav>
        <div class="objects">
            <a href="#a"><i class="bx bx-translate"></i></a>
            <a href="#w"><i class="bx bx-bell"></i></a>
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;">
                    <a><i class="bx bx-user"></i></a>
                </button>
            </form>
        </div>
    </header>

    <div class="sidenav">
        <div class="sidediv">
            <h2 class="sidefont">Status Today</h2>
            <div class="sidebyside">
                <p><span class="green">●</span> Available</p>
                <p id="availableCount">0</p>
            </div>
            <div class="sidebyside">
                <p><span class="yellow">●</span> Partial</p>
                <p id="partialCount">0</p> 
            </div>
            <div class="sidebyside">
                <p><span class="red">●</span> Fully Booked</p>
                <p id="bookedCount">0</p>   
            </div>
        </div>
        <div class="sidediv">
            <h2 class="sidefont">Floor</h2>
            <div class="sidebyside"><p>Floor 1 ▼</p></div>
            <div class="sidebyside"><p>Floor 2 ▼</p></div>
            <div class="sidebyside"><p>Floor 3 ▼</p></div>
        </div>
        <div class="sidediv">
            <h2 class="sidefont">Amenities</h2>
            <div class="sidebyside"><p>Display ▼</p></div>
            <div class="sidebyside"><p>Whiteboard ▼</p></div>
            <div class="sidebyside"><p>Wifi ▼</p></div>
        </div>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#clients">Clients</a>
        <a href="#contact">Contact</a>
    </div>

    <main class="main-content">
        <h1 class="page-title">Meeting Rooms</h1>
        <div class="room-grid">
            @foreach($rooms as $room)
                @if(auth()->user()->role === 'admin')
                    <div class="room-card" onclick="window.location.href='/admin/book/{{ $room->id }}'">
                        <h3>{{ $room->name }}</h3>
                        <p>Floor {{ $room->floor }}</p>
                        <p>Capacity: {{ $room->capacity }}</p>
                    </div>
                @else
                    <div class="room-card">
                        <h3>{{ $room->name }}</h3>
                        <p>Floor {{ $room->floor }}</p>
                        <p>Capacity: {{ $room->capacity }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </main>

    <!-- POPUP MODAL WITH BOOKING FORM -->
    <div id="roomModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closePopup()">&times;</span>
            <h2 id="modalTitle">Room Name</h2>
            <div id="modalDetails">
                <p><strong>Capacity:</strong> <span id="roomCapacity"></span></p>
                <p><strong>Floor:</strong> <span id="roomFloor"></span></p>
                <p><strong>Amenities:</strong> <span id="roomAmenities"></span></p>
                <p><strong>Description:</strong> <span id="roomDescription"></span></p>
            </div>

            <form id="bookingForm" onsubmit="submitBooking(event)">
                @csrf
                <input type="hidden" id="roomId" name="room_id">
                
                <div class="form-group">
                    <label>Meeting Title</label>
                    <input type="text" id="meetingTitle" placeholder="e.g., Team Sync" required>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" id="bookingDate" required>
                </div>
                <div class="form-group">
                    <label>Start Time</label>
                    <input type="time" id="startTime" required>
                </div>
                <div class="form-group">
                    <label>End Time</label>
                    <input type="time" id="endTime" required>
                </div>

                <button type="submit" class="book-btn">Confirm Booking</button>
                <button type="button" class="cancel-btn" onclick="closePopup()">Cancel</button>
            </form>
        </div>
    </div>

    {{--  ALL JAVASCRIPT IS NOW IN script.js --}}
    {{-- DO NOT ADD ANY <script> TAGS HERE --}}

</body>
</html>