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
                    <a href="{{ route('bookings.index') }}">My Bookings</a>
                    <a href="{{ route('admin.schedules') }}">My Schedule</a>
                    <a href="{{ route('reports.index') }}">Report</a>
                @endif

                @if (auth()->user()->role === 'staff')
                    <a href="{{ route('staffHome') }}">Rooms</a>
                    <a href="{{ route('staff.reports.index') }}">Report</a>
                    <a href="{{ route('staff.schedules') }}">My Schedule</a>
                @endif
            </nav>

            <div class="header-nav-actions">
                
                <!-- 1. Temporary Status Badge -->
                <div class="header-status-badge">
                    <div class="dot"></div>
                    <span>1 Available</span>
                </div>

                <!-- 2. Nav Icons (Language & Bell) -->
                <div class="header-nav-icons">
                    <!-- Language Icon (Placeholder SVG) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-languages preview-icon">
                        <path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/>
                    </svg>
                    
                    <!-- Bell Icon (Placeholder SVG) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                    </svg>
                </div>

                <!-- 3. Profile Avatar -->
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="header-profile-avatar" style="border: none; background: transparent; cursor: pointer; padding: 0;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.925 20.056a6 6 0 0 0-11.851.001"/><circle cx="12" cy="11" r="4"/><circle cx="12" cy="12" r="10"/>
                        </svg>
                    </button>
                </form>

            </div>
        </div>
    </header>

    {{ $slot }}

</body>
</html>