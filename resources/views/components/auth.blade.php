<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    {{-- Icons --}}
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
            scroll-behavior: smooth;
            font-family: "Roboto", sans-serif;
        }

        :root {
            --bg-color: #0D1117;
            --sec-bg-color: #171B23;
            --text-color: #C4C4C4;
            --main-color: #254AB9;
            --accent-color: #58a6ff;
            --error-color: #f85149;
            --muted-color: #8b949e;
        }

        html {
            overflow-x: hidden;
        }

        body {
            background: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            display: flow-root; /* keeps the logo and card margins inside the page, so it doesn't scroll by a few pixels */
        }

        .logo {
            color: var(--main-color);
            font-weight: 1000;
            cursor: default;
        }

        .logo span {
            color: #FFEA00;
        }

        .background {
            background-image: url('/images/background.png');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        /* --- Login / form card --- */
        .login {
            display: grid;
            background-color: var(--bg-color);
            border-radius: 20px;
            font-family: "Poppins", sans-serif;
            margin: 2rem auto;
            padding: 3rem 2rem;
            color: #faf7f7;
            gap: 1rem;
            width: fit-content;
            min-width: 400px;
        }

        .login h2 {
            text-align: center;
            display: block;
        }

        /* --- Credentials block --- */
        .creds {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .creds h2 {
            text-align: left;
            font-size: 0.9rem;
            font-weight: 500;
            margin: 0.5rem 0 0.2rem 0;
            color: #c9d1d9;
        }

        /* --- Inputs --- */
        .creds input[type="email"],
        .creds input[type="password"],
        .creds input[type="text"] {
            width: 100%;
            min-width: 360px;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid white;
            background-color: var(--bg-color);
            color: var(--text-color);
            font-size: 1rem;
            font-family: "Poppins", sans-serif;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
            -webkit-text-fill-color: var(--text-color);
        }

        /* Override browser autofill styles */
        .creds input[type="email"]:-webkit-autofill,
        .creds input[type="password"]:-webkit-autofill,
        .creds input[type="text"]:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px var(--bg-color) inset !important;
            -webkit-text-fill-color: var(--text-color) !important;
            border: 1px solid white !important;
        }

        .creds input[type="email"]:focus,
        .creds input[type="password"]:focus,
        .creds input[type="text"]:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(88, 166, 255, 0.3);
        }

        .creds input[type="email"]::placeholder,
        .creds input[type="password"]::placeholder,
        .creds input[type="text"]::placeholder {
            color: var(--muted-color);
        }

        /* --- Errors --- */
        .invalid {
            color: var(--error-color);
            font-size: 0.8rem;
            margin: 0.2rem 0 0 0;
        }

        /* --- Forgot password link --- */
        .fpass {
            text-align: right;
            margin: 0.3rem 0;
        }

        .fpass a {
            color: var(--accent-color);
            text-decoration: none;
            font-size: 0.85rem;
        }

        .fpass a:hover {
            text-decoration: underline;
        }

        /* --- Remember me --- */
        .remember-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remember-wrapper input[type="checkbox"] {
            accent-color: var(--accent-color);
            width: 16px;
            height: 16px;
            cursor: pointer;
            margin: 0;
        }

        .remember-wrapper label {
            font-size: 0.85rem;
            color: #c9d1d9;
            cursor: pointer;
            margin: 0;
        }

        /* --- Submit button (works whether inside .creds or .login) --- */
        .login button {
            width: 100%;
            padding: 0.75rem;
            margin-top: 1rem;
            background-color: white;
            color: black;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            font-family: "Poppins", sans-serif;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }

        .login button:hover {
            background-color: #f0f0f0;
        }

        .login button:active {
            transform: scale(0.98);
        }

        /* --- Logo over background --- */
        .background .logo {
            margin-top: 2rem;
            text-align: center;
            font-size: 3rem;
        }
    
        /* --- Compact card (pages with many fields, e.g. reset password) --- */
        .background:has(.login--compact) .logo {
            margin-top: 1rem;
            font-size: 2.5rem;
        }

        .login.login--compact {
            margin: 1rem auto;
            padding: 1.5rem 2rem;
            gap: 0.5rem;
        }

        .login--compact .creds {
            gap: 0.3rem;
        }

        .login--compact .creds h2 {
            margin: 0.3rem 0 0.1rem 0;
        }

        .login--compact .creds input[type="email"],
        .login--compact .creds input[type="password"],
        .login--compact .creds input[type="text"] {
            padding: 0.55rem 0.9rem;
        }

        .login--compact button {
            margin-top: 0.6rem;
            padding: 0.65rem;
        }

        /* --- Phones: let the card and inputs shrink to the screen width --- */
        @media (max-width: 480px) {
            .creds input[type="email"],
            .creds input[type="password"],
            .creds input[type="text"] {
                min-width: 0;
            }

            .login {
                width: calc(100vw - 32px);
                min-width: 0;
                padding: 2rem 1.25rem;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body class="background">
    
    <p class="logo">LATARSMART<span>PA</span></p>
    {{ $slot }}
    <x-form-validation />

</body>
</html>