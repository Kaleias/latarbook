<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Basic Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <!-- Filled Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <!-- Brand Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
    
    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css'])
</head>

<body class="background">
    <header>
        <div class="header-navbar">
            <h1>LATARSMART<span>PA</span></h1>

            <nav class="header-nav-links">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('adminHome') }}">Rooms</a>
                    <a href="{{ route('admin.bookings.index') }}">My Bookings</a>
                    <a href="{{ route('admin.requests.index') }}">Requests</a> <!-- NEW -->
                    <a href="{{ route('admin.schedules') }}">My Schedule</a>
                    <a href="{{ route('reports.index') }}">Report</a>
                @endif

                @if (auth()->user()->role === 'staff')
                <a href="{{ route('staff.schedules') }}">My Schedule</a>
                    <a href="{{ route('staff.reports.index') }}">Report</a>
                    <a href="{{ route('staff.rooms') }}">Requests</a>
                @endif
            </nav>

            <div class="header-nav-actions">
                
                <!-- Status Badge -->
                <div class="header-status-badge">
                    <div class="dot" style="{{ $availableRooms > 0 ? 'background-color: var(--status-green); box-shadow: 0 0 8px var(--status-green);' : 'background-color: var(--error-color); box-shadow: 0 0 8px var(--error-color);' }}"></div>
                    <span>{{ $availableRooms > 0 ? $availableRooms . ' Available' : 'All Full' }}</span>
                </div>

                <!-- Icons -->
                <div class="header-nav-icons">
                    {{-- Tranlation Icon --}}
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-languages preview-icon">
                        <path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/>
                    </svg> --}}
                    
                    <!-- Bell Icon with Notification Dropdown -->
                    <div style="position: relative;" id="notification-wrapper">
                        <!-- The Bell Button -->
                        <div id="notification-bell" style="cursor: pointer; position: relative;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                            </svg>
                            
                            @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                            @if($unreadCount > 0)
                                <span style="position: absolute; top: -4px; right: -4px; background: var(--error-color); color: white; font-size: 0.6rem; font-weight: bold; width: 14px; height: 14px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </div>

                        <!-- The Dropdown Popup -->
                        <div id="notification-dropdown" style="display: none; position: absolute; top: 35px; right: -10px; width: 300px; background: var(--sec-bg-color); border: 1px solid var(--lined-color); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); z-index: 1000;">
                            <div style="padding: 12px 16px; border-bottom: 1px solid var(--lined-color); font-weight: bold; color: var(--text-color); font-size: 0.9rem;">
                                Notifications
                            </div>
                            
                            <div style="max-height: 300px; overflow-y: auto;">
                                @forelse(auth()->user()->notifications as $notification)
                                    <a href="{{ $notification->data['link'] ?? '#' }}" style="text-decoration: none; display: block; padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                        <span style="font-size: 0.85rem; color: var(--text-color); font-weight: bold;">{{ $notification->data['title'] }}</span><br>
                                        <span style="font-size: 0.8rem; color: var(--muted-color);">{{ $notification->data['message'] }}</span><br>
                                        <span style="font-size: 0.7rem; color: var(--main-color);">{{ $notification->created_at->diffForHumans() }}</span>
                                    </a>
                                @empty
                                    <div style="padding: 20px; text-align: center; color: var(--muted-color); font-size: 0.85rem;">No new notifications</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Avatar -->
                <a href="{{ route('account.index') }}" class="header-profile-avatar" title="Account Settings">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.925 20.056a6 6 0 0 0-11.851.001"/><circle cx="12" cy="11" r="4"/><circle cx="12" cy="12" r="10"/>
                    </svg>
                </a>

            </div>
        </div>
    </header>

    {{ $slot }}
    <x-chatbot />
</body>
</html>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bell = document.getElementById('notification-bell');
        const dropdown = document.getElementById('notification-dropdown');

        // Toggle dropdown when clicking the bell
        bell.addEventListener('click', function(e) {
            e.stopPropagation(); // Prevents the document click from firing immediately
            if (dropdown.style.display === 'none') {
                dropdown.style.display = 'block';
            } else {
                dropdown.style.display = 'none';
            }
        });

        // Close dropdown when clicking anywhere else
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && e.target !== bell) {
                dropdown.style.display = 'none';
            }
        });
    });
</script>