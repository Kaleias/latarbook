<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    
    @vite(['resources/css/style.css'])
    @vite(['resources/js/script.js'])
    
    <title>Staff Dashboard - Booking System</title>
</head>
<body>
    <header class="header">
        <a href="#" class="logo">LATARSMART<span>PA</span></a>
        <nav class="navbar">
            <a href="/">Rooms</a>
            <a href="/staff/dashboard" class="active">My Schedules</a>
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
                <p>{{ $availableRooms ?? 3 }}</p>
            </div>
            <div class="sidebyside">
                <p><span class="yellow">●</span> Partial</p>
                <p>{{ $partialRooms ?? 5 }}</p>
            </div>
            <div class="sidebyside">
                <p><span class="red">●</span> Fully Booked</p>
                <p>{{ $bookedRooms ?? 0 }}</p>
            </div>
        </div>
    </div>

    <main class="main-content">
        <h1 class="page-title">Weekly Schedule</h1>
        
        {{-- Month/Year Selector --}}
        <div class="schedule-header">
            <span class="month-label" id="currentMonthLabel">{{ $currentMonthLabel ?? 'JULY - AUG 2026' }}</span>
            <div class="schedule-nav">
                <button class="nav-btn" onclick="prevWeek()">‹</button>
                <button class="nav-btn" onclick="nextWeek()">›</button>
            </div>
        </div>

        {{-- Time Range --}}
        <div class="time-range">8AM - 5PM</div>

        {{-- Schedule Table --}}
        <div class="schedule-table-wrapper">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th class="time-col">GMT +00</th>
                        @foreach($weekDays ?? [] as $day)
                            <th>{{ $day }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $timeSlots = ['8:00', '9:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'];
                        $timeDisplay = ['8AM', '9AM', '10AM', '11AM', '12PM', '1PM', '2PM', '3PM', '4PM', '5PM'];
                    @endphp
                    @foreach($timeSlots as $index => $time)
                        <tr>
                            <td class="time-col">{{ $timeDisplay[$index] }}</td>
                            @foreach($weekDays ?? [] as $dayIndex => $dayName)
                                <td>
                                    @php
                                        $meeting = $meetingsByTime[$dayIndex][$time] ?? null;
                                    @endphp
                                    @if($meeting)
                                        <div class="booking-event" 
                                             onclick="showMeetingDetails({{ json_encode($meeting) }})"
                                             title="{{ $meeting['title'] }}">
                                            {{ $meeting['title'] }}
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Event Legend --}}
        <div class="event-legend">
            <span class="event-tag blue">● Onboarding Presentation</span>
            <span class="event-tag green">● Webinar</span>
            <span class="event-tag orange">● Marketing Meet</span>
        </div>

        {{-- Upcoming Meetings List --}}
        <h3 class="upcoming-title">Upcoming Meetings</h3>
        <div class="event-list">
            @foreach($upcomingMeetings ?? [] as $meeting)
                <div class="event-item" onclick="showMeetingDetails({{ json_encode($meeting) }})">
                    <span class="event-dot {{ $meeting['status'] ?? 'blue' }}"></span>
                    <span class="event-name">{{ $meeting['title'] }}</span>
                    <span class="event-time">{{ date('g:i A', strtotime($meeting['start_time'])) }} - {{ date('g:i A', strtotime($meeting['end_time'])) }}</span>
                </div>
            @endforeach
            @if(empty($upcomingMeetings))
                <p style="color: #a0a0a0;">No upcoming meetings</p>
            @endif
        </div>
    </main>

    <!-- ✅ MEETING DETAILS MODAL -->
    <div id="meetingModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeMeetingModal()">&times;</span>
            <h2 id="meetingModalTitle">Meeting Details</h2>
            <div id="meetingModalDetails">
                <p><strong>Room:</strong> <span id="meetingRoom"></span></p>
                <p><strong>Date:</strong> <span id="meetingDate"></span></p>
                <p><strong>Time:</strong> <span id="meetingTime"></span></p>
                <p><strong>Description:</strong> <span id="meetingDescription"></span></p>
                <p><strong>Status:</strong> <span id="meetingStatus"></span></p>
            </div>
            <button class="book-btn" onclick="closeMeetingModal()">Close</button>
        </div>
    </div>

</body>
</html>