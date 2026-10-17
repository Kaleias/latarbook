<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- Basic Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <!-- Filled Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <!-- Brand Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
    
    @vite(['resources/css/style.css'])
    @vite(['resources/js/script.js'])
    <title>Meeting</title>
</head>
<body>
    <header class="header">
        <a href="#" class="logo">
            LATARSMART<span>PA</span>
        </a>

        <nav class="navbar">
            <a href="/meetings">My Schedules</a>
            <a href="#report">Reports</a>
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
                <p>3</p>
            </div>

            <div class="sidebyside">
                <p><span class="yellow">●</span> Partial</p>
                <p>5</p>
            </div>

            <div class="sidebyside">
                <p><span class="red">●</span> Fully Booked</p>
                <p>0</p>
            </div>
        </div>
    </div>

    <main class="main-content">
        {{-- @foreach($rooms as $room)
            <div class="room-card" onclick="openPopup({{ $room->id }})">
                <h3>{{ $room->name }}</h3>
                <p>Floor {{ $room->floor }}</p>
                <p>Capacity: {{ $room->capacity }}</p>
            </div>
        @endforeach --}}
        <h1 class="page-title">Meeting Rooms</h1>

        <div class="room-grid">
            <!-- Room 1 -->
            <div class="room-card" data-room="1" onclick="openPopup(1)">
                <h3>MEETING ROOM 1</h3>
                <p>Up to 20 person</p>
                <p><strong>Floor 1</strong></p>
                <p>3 bookings today</p>
                <div class="room-amenities">
                    <span>🖥️ Display</span>
                    <span>📶 Wifi</span>
                </div>
            </div>

            <!-- Room 2 -->
            <div class="room-card" data-room="2" onclick="openPopup(2)">
                <h3>MEETING ROOM 2</h3>
                <p>Up to 50 person</p>
                <p><strong>Floor 2</strong></p>
                <p>4 bookings today</p>
                <div class="room-amenities">
                    <span>🖥️ Display</span>
                    <span>📶 Wifi</span>
                </div>
            </div>

            <!-- Room 3 -->
            <div class="room-card" data-room="3" onclick="openPopup(3)">
                <h3>MEETING ROOM 3</h3>
                <p>Up to 10 person</p>
                <p><strong>Floor 3</strong></p>
                <p>2 bookings today</p>
                <div class="room-amenities">
                    <span>🖥️ Display</span>
                    <span>📋 Whiteboard</span>
                    <span>📶 Wifi</span>
                </div>
            </div>

            <!-- Room 4 -->
            <div class="room-card" data-room="4" onclick="openPopup(4)">
                <h3>MEETING ROOM 4</h3>
                <p>Up to 10 person</p>
                <p><strong>Floor 3</strong></p>
                <p>2 bookings today</p>
                <div class="room-amenities">
                    <span>🖥️ Display</span>
                    <span>📋 Whiteboard</span>
                    <span>📶 Wifi</span>
                </div>
            </div>
        </div>
    </main>

    <!--  POPUP MODAL -->
    <div id="roomModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closePopup()">&times;</span>
            <h2 id="modalTitle">Room Name</h2>
            <p id="modalDetails">Room details will appear here.</p>
            <button class="book-btn" onclick="bookRoom()">Book This Room</button>
        </div>
    </div>

    <!--  JAVASCRIPT -->
    <script>
        // Room data
        const rooms = {
            1: {
                name: 'MEETING ROOM 1',
                capacity: 'Up to 20 person',
                floor: 'Floor 1',
                bookings: '3 bookings today',
                amenities: 'Display, Wifi',
                description: 'Spacious room with natural lighting and modern amenities.'
            },
            2: {
                name: 'MEETING ROOM 2',
                capacity: 'Up to 50 person',
                floor: 'Floor 2',
                bookings: '4 bookings today',
                amenities: 'Display, Wifi',
                description: 'Large conference room with projector and sound system.'
            },
            3: {
                name: 'MEETING ROOM 3',
                capacity: 'Up to 10 person',
                floor: 'Floor 3',
                bookings: '2 bookings today',
                amenities: 'Display, Whiteboard, Wifi',
                description: 'Ideal for small team meetings and brainstorming sessions.'
            },
            4: {
                name: 'MEETING ROOM 4',
                capacity: 'Up to 10 person',
                floor: 'Floor 3',
                bookings: '2 bookings today',
                amenities: 'Display, Whiteboard, Wifi',
                description: 'Perfect for client presentations and workshops.'
            }
        };

        // Open popup
        function openPopup(roomId) {
            const room = rooms[roomId];
            if (!room) return;

            document.getElementById('modalTitle').textContent = room.name;
            document.getElementById('modalDetails').innerHTML = `
                <p><strong>Capacity:</strong> ${room.capacity}</p>
                <p><strong>Floor:</strong> ${room.floor}</p>
                <p><strong>Bookings:</strong> ${room.bookings}</p>
                <p><strong>Amenities:</strong> ${room.amenities}</p>
                <p><strong>Description:</strong> ${room.description}</p>
            `;

            document.getElementById('roomModal').style.display = 'flex';
        }

        // Close popup
        function closePopup() {
            document.getElementById('roomModal').style.display = 'none';
        }

        // Book room button
        function bookRoom() {
            alert('Booking functionality coming soon!');
            // You can redirect to a booking page here
            // window.location.href = '/bookings/create';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('roomModal');
            if (event.target === modal) {
                closePopup();
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closePopup();
            }
        });
    </script>

</body>
</html>