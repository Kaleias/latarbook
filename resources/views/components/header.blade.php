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

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
</head>

<body class="background">
    <header>
        <div class="header-navbar">
            <h1>LATARSMART<span>PA</span></h1>

            {{--
                Menu links. On phones they collapse into the dropdown opened by the menu button;
                the icons and the highlighted current page only show there.
            --}}
            @php
                $menuIcons = [
                    'rooms' => '<path d="M3 21V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v16"/><path d="M3 21h18"/><path d="M9 21v-6h6v6"/>',
                    'bookings' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
                    'requests' => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
                    'schedule' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
                    'report' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
                ];
                $menuLinks = auth()->user()->role === 'admin'
                    ? [
                        ['label' => 'Rooms', 'route' => 'adminHome', 'active' => ['adminHome', 'admin.rooms.*'], 'icon' => 'rooms'],
                        ['label' => 'Bookings', 'route' => 'admin.bookings.index', 'active' => ['admin.bookings.*'], 'icon' => 'bookings'],
                        ['label' => 'Requests', 'route' => 'admin.requests.index', 'active' => ['admin.requests.*'], 'icon' => 'requests'],
                        ['label' => 'My Schedule', 'route' => 'admin.schedules', 'active' => ['admin.schedules'], 'icon' => 'schedule'],
                        ['label' => 'Report', 'route' => 'reports.index', 'active' => ['reports.*'], 'icon' => 'report'],
                    ]
                    : [
                        ['label' => 'My Schedule', 'route' => 'staff.schedules', 'active' => ['staff.schedules'], 'icon' => 'schedule'],
                        ['label' => 'Report', 'route' => 'staff.reports.index', 'active' => ['staff.reports.*'], 'icon' => 'report'],
                        ['label' => 'Rooms', 'route' => 'staff.rooms', 'active' => ['staff.rooms'], 'icon' => 'rooms'],
                        ['label' => 'My Requests', 'route' => 'staff.requests.index', 'active' => ['staff.requests.*'], 'icon' => 'requests'],
                    ];
            @endphp
            <nav class="header-nav-links" id="header-nav-links" aria-label="Main menu">
                @foreach ($menuLinks as $link)
                    @php $isCurrentPage = request()->routeIs(...$link['active']); @endphp
                    <a href="{{ route($link['route']) }}" @class(['is-active' => $isCurrentPage]) @if ($isCurrentPage) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $menuIcons[$link['icon']] !!}</svg>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="header-nav-actions">
                <!-- Status Badge -->
                @php
                    if (!isset($availableCount)) {
                        $allRooms = \App\Models\Room::all();
                        $todayBookings = \App\Models\Booking::whereDate('start_time', today())
                            ->whereIn('status', ['active', 'completed'])
                            ->get();
                        
                        $availableCount = $allRooms->filter(function($room) use ($todayBookings) {
                            $bookedHours = $todayBookings->where('room_id', $room->id)
                                ->sum(fn($b) => $b->start_time->diffInMinutes($b->end_time) / 60);
                            return $bookedHours < 4; // Less than 4 hours = Available
                        })->count();
                    }
                @endphp

                
                <div class="header-status-badge">
                    <div class="dot" style="{{ $availableCount > 0 ? 'background-color: var(--status-green); box-shadow: 0 0 8px var(--status-green);' : 'background-color: var(--error-color); box-shadow: 0 0 8px var(--error-color);' }}"></div>
                    <span>{{ $availableCount > 0 ? $availableCount . ' Available' : 'All Full' }}</span>
                </div>

                <!-- Icons -->
                <div class="header-nav-icons">
                    <!-- Bell Icon with Notification Dropdown -->
                    <div style="position: relative;" id="notification-wrapper">
                        <div id="notification-bell" style="cursor: pointer; position: relative;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                            </svg>
                            
                            @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                            @if($unreadCount > 0)
                                <span id="notification-badge" style="position: absolute; top: -4px; right: -4px; background: var(--error-color); color: white; font-size: 0.6rem; font-weight: bold; width: 14px; height: 14px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </div>

                        <!-- The Dropdown Popup -->
                        <div id="notification-dropdown" style="display: none; position: absolute; top: 35px; right: -10px; width: 300px; background: var(--sec-bg-color); border: 1px solid var(--lined-color); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); z-index: 1000;">
                            <div style="padding: 12px 16px; border-bottom: 1px solid var(--lined-color); font-weight: bold; color: var(--text-color); font-size: 0.9rem;">
                                Notifications
                            </div>
                            
                            <div id="notification-list" style="max-height: 300px; overflow-y: auto;">
                                @foreach(auth()->user()->menuNotifications as $notification)
                                    <div class="notification-item" data-id="{{ $notification->id }}" style="display: flex; align-items: flex-start; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                        <a href="{{ $notification->data['link'] ?? '#' }}" style="flex: 1; min-width: 0; text-decoration: none; display: block; padding: 12px 0 12px 16px;">
                                            <span style="font-size: 0.85rem; color: var(--text-color); font-weight: bold;">{{ $notification->data['title'] }}</span><br>
                                            <span style="font-size: 0.8rem; color: var(--muted-color);">{{ $notification->data['message'] }}</span><br>
                                            <span style="font-size: 0.7rem; color: var(--main-color);">{{ $notification->created_at->diffForHumans() }}</span>
                                        </a>
                                        <button type="button" class="notification-dismiss" aria-label="Remove notification" title="Remove" style="background: none; border: none; color: var(--muted-color); cursor: pointer; padding: 10px 12px; line-height: 0;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                        </button>
                                    </div>
                                @endforeach
                                <div id="notification-empty" style="padding: 20px; text-align: center; color: var(--muted-color); font-size: 0.85rem; {{ auth()->user()->menuNotifications->isEmpty() ? '' : 'display: none;' }}">No new notifications</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Avatar -->
                <a href="{{ route('account.index') }}" class="header-profile-avatar" title="Account Settings" style="overflow: hidden; padding: 0;">
                    @if(auth()->user()->avatar)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.925 20.056a6 6 0 0 0-11.851.001"/><circle cx="12" cy="11" r="4"/><circle cx="12" cy="12" r="10"/>
                        </svg>
                    @endif
                </a>

                <!-- Menu button (phones only) -->
                <button type="button" class="header-menu-toggle" id="header-menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="header-nav-links">
                    <svg class="menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg class="menu-icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{ $slot }}
    <x-chatbot />
    <x-confirm-modal />
    <x-form-validation />

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // Initialize Flatpickr globally
            flatpickr(".my-custom-date", {
                enableTime: true,
                time_24hr: true,
                dateFormat: "Y-m-d H:i",
                altInput: true, 
                altFormat: "d/m/Y H:i",
            });

            // Phone menu: the menu button opens and closes the list of pages
            const menuToggle = document.getElementById('header-menu-toggle');
            const menuLinks = document.getElementById('header-nav-links');

            function setMobileMenuOpen(isOpen) {
                if (!menuToggle || !menuLinks) {
                    return;
                }
                menuLinks.classList.toggle('is-open', isOpen);
                menuToggle.classList.toggle('is-open', isOpen);
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                menuToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
            }

            if (menuToggle && menuLinks) {
                menuToggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = !menuLinks.classList.contains('is-open');
                    setMobileMenuOpen(willOpen);
                    const notificationMenu = document.getElementById('notification-dropdown');
                    if (willOpen && notificationMenu) {
                        notificationMenu.style.display = 'none';
                    }
                });

                /*
                 * While the menu is open, a tap on the page below only closes the menu, so it doesn't also
                 * press whatever was underneath (a room card, a button). Taps inside the header still work.
                 */
                document.addEventListener('click', function (e) {
                    if (!menuLinks.classList.contains('is-open') || e.target.closest('.header-navbar')) {
                        return;
                    }
                    e.preventDefault();
                    e.stopPropagation();
                    setMobileMenuOpen(false);
                }, true);

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        setMobileMenuOpen(false);
                    }
                });
            }

            // Notification dropdown
            const bell = document.getElementById('notification-bell');
            const dropdown = document.getElementById('notification-dropdown');

            if (bell && dropdown) {
                bell.addEventListener('click', function(e) {
                    e.stopPropagation(); 
                    if (dropdown.style.display === 'none') {
                        dropdown.style.display = 'block';
                        setMobileMenuOpen(false);

                        // Opening the bell marks everything as read, so the red count goes away now
                        const unreadBadge = document.getElementById('notification-badge');
                        if (unreadBadge) {
                            unreadBadge.remove();
                        }

                        // Mark all notifications as read when the dropdown opens
                        fetch('{{ route('notifications.read') }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        }).catch(() => {});
                    } else {
                        dropdown.style.display = 'none';
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!dropdown.contains(e.target) && e.target !== bell) {
                        dropdown.style.display = 'none';
                    }
                });

                // The X on a notification removes it from the menu straight away, then deletes it on the server
                dropdown.querySelectorAll('.notification-dismiss').forEach(function (button) {
                    button.addEventListener('click', function (e) {
                        e.stopPropagation();
                        const item = button.closest('.notification-item');
                        fetch('{{ url('/notifications') }}/' + encodeURIComponent(item.dataset.id), {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        }).catch(() => {});
                        item.remove();
                        if (!dropdown.querySelector('.notification-item')) {
                            document.getElementById('notification-empty').style.display = '';
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>