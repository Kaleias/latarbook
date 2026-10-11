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

    {{-- @vite(['resources/css/style.css']) --}}

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    *{
        margin: 0;
        background: var(--bg-color);
    }
    :root {
        --bg-color: #0D1117;
        --sec-bg-color: #171B23;
        --text-color: #C4C4C4;
        --main-color: #254AB9;
        --accent-color: #58a6ff;
        --error-color: #f85149;
        --muted-color: #8b949e;
        --lined-color: #2E3545;

        /* These 4 are required so the "Only change colors" rule works */
        --logo-yellow: #FFD700;
        --status-green: #22C55E;
        --profile-bg: #D8B4FE;
        --profile-icon: #4C1D95;
    }
        

        /* --- Header Container --- */
    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: var(--bg-color); 
        padding: 0.75rem 2rem;
        font-family: 'Inter', sans-serif; /* Recommended font for this clean UI */
        color: var(--text-color); 
        width: 100%;
        box-sizing: border-box;
        border-bottom: 1px solid var(--lined-color);
    }

    /* --- Logo Section --- */
    .navbar h1 {
        background: var(--bg-color);
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: -0.5px;
        margin: 0;
        color: var(--main-color); 
        display: flex;
        align-items: center;
        white-space: nowrap;
    }

    .navbar h1 span {
        color: var(--logo-yellow);
        background: var(--bg-color);
    }

    /* --- Navigation Links (Centered) --- */
    /* Assuming these divs/links are wrapped in a parent container */
    .nav-links {
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-color);
        gap: 2.5rem; 
        flex-grow: 1; 
    }

    .nav-links a, 
    .nav-links div {
        color: var(--muted-color);
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 400;
        background: var(--bg-color);
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .nav-links a:hover, 
    .nav-links div:hover {
        color: var(--text-color); 
    }

    /* --- Right Side Container --- */
    .nav-actions {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        background: var(--bg-color);
    }

    /* --- "1 Available" Status Badge --- */
    /* TEMPORARY STATUS BADGE: Feel free to replace this with actual dynamic data later */
    .status-badge {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--sec-bg-color); 
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-size: 0.85rem;
        color: var(--text-color); 
        border:solid var(--lined-color);
        
    }

    .status-badge .dot {
        width: 8px;
        height: 8px;
        background-color: var(--status-green); 
        border-radius: 50%;
        box-shadow: 0 0 8px var(--status-green); 
    }

    /* --- Icons (Language, Notifications) --- */
    .nav-icons {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: var(--muted-color); 
    }

    .nav-icons svg {
        width: 22px;
        height: 22px;
        cursor: pointer;
        fill: currentColor;
        transition: opacity 0.2s;
    }

    .nav-icons svg:hover {
        opacity: 0.8;
    }

    /* --- Profile Avatar --- */
    .profile-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: var(--profile-bg); 
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--profile-icon); 
    }
    </style>

</head>
<header>
    <div class="navbar">
        <h1>LATARSMART<span>PA</span></h1>

        <div class="nav-links">
            <a href="#">Rooms</a>
            <a href="#">My Bookings</a>
            <a href="#">My Schedule</a>
            <a href="#">Report</a>
        </div>

        <div class="nav-actions">
            
            <!-- 1. Temporary Status Badge -->
            <div class="status-badge">
                <div class="dot"></div>
                <span>1 Available</span>
            </div>

            <!-- 2. Nav Icons (Language & Bell) -->
            <div class="nav-icons">
                <!-- Language Icon (Placeholder SVG) -->
                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-languages preview-icon">
                    <path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/>
                </svg>
                
                <!-- Bell Icon (Placeholder SVG) -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                </svg>
            </div>

            <!-- 3. Profile Avatar -->
            <div class="profile-avatar">
                <!-- Your User Icon SVG (Notice: NO width/height attributes here) -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.925 20.056a6 6 0 0 0-11.851.001"/><circle cx="12" cy="11" r="4"/><circle cx="12" cy="12" r="10"/>
                </svg>
            </div>

        </div>
    </div>
</header>
<body class="background">

    {{ $slot }}

</body>
</html>