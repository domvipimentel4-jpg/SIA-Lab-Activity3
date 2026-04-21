<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background-image: url('{{ asset('images/canteen.jpg') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
                min-height: 100vh;
            }

            .auth-wrapper {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 1.5rem;
                position: relative;
            }

            .auth-card {
                background: #b3e5fc;
                border-radius: 1rem;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
                padding: 2.5rem 2rem;
                width: 100%;
                max-width: 420px;
            }

            .auth-card .auth-title {
                font-family: 'Bebas Neue', sans-serif;
                font-size: 1.8rem;
                letter-spacing: 0.12em;
                color: #1b1b18;
                text-align: center;
                margin-bottom: 1.5rem;
                border-bottom: 3px solid #e8372a;
                padding-bottom: 0.75rem;
            }

            .auth-card label,
            .auth-card .block.font-medium {
                color: #1b1b18 !important;
                font-weight: 700 !important;
                font-size: 0.95rem !important;
            }

            .auth-card input[type="email"],
            .auth-card input[type="password"],
            .auth-card input[type="text"] {
                background: #f9f9f9 !important;
                border: 2px solid #d1d5db !important;
                border-radius: 0.5rem !important;
                color: #1b1b18 !important;
                font-size: 1rem !important;
                padding: 0.6rem 0.85rem !important;
                width: 100% !important;
                transition: border-color 0.2s, box-shadow 0.2s;
            }

            .auth-card input[type="email"]:focus,
            .auth-card input[type="password"]:focus,
            .auth-card input[type="text"]:focus {
                border-color: #e8372a !important;
                box-shadow: 0 0 0 3px rgba(232, 55, 42, 0.15) !important;
                outline: none !important;
                background: #fff !important;
            }

            .auth-card .text-gray-600,
            .auth-card span.ms-2 {
                color: #374151 !important;
                font-size: 0.9rem !important;
            }

            .auth-card a {
                color: #e8372a !important;
                font-weight: 600;
                text-decoration: underline;
                text-underline-offset: 3px;
            }

            .auth-card a:hover {
                color: #c0281d !important;
            }

            .auth-card button[type="submit"] {
                background: #e8372a !important;
                border: none !important;
                border-radius: 0.5rem !important;
                color: #ffffff !important;
                font-family: 'Bebas Neue', sans-serif !important;
                font-size: 1.15rem !important;
                letter-spacing: 0.1em !important;
                padding: 0.55rem 1.75rem !important;
                cursor: pointer;
                transition: background 0.2s, transform 0.1s;
                box-shadow: 0 4px 12px rgba(232, 55, 42, 0.35);
            }

            .auth-card button[type="submit"]:hover {
                background: #c0281d !important;
                transform: translateY(-1px);
            }

            .auth-card input[type="checkbox"] {
                accent-color: #e8372a;
                width: 1rem;
                height: 1rem;
            }

            .auth-card .text-red-600,
            .auth-card .text-sm.text-red-600 {
                color: #dc2626 !important;
                font-size: 0.85rem !important;
                font-weight: 600 !important;
            }

            /* Nav buttons — top right corner */
            .auth-nav {
                position: absolute;
                top: 1.25rem;
                right: 16rem;
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }

            .auth-nav a {
                font-size: 0.9rem !important;
                color: #fff !important;
                text-decoration: none !important;
                font-weight: 600 !important;
                padding: 0.4rem 1rem;
                border-radius: 0.4rem;
                border: 2px solid rgba(255,255,255,0.5);
                background: rgba(0,0,0,0.3);
                transition: all 0.2s;
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
            }

            .auth-nav a:hover {
                border-color: #fff !important;
                background: rgba(0,0,0,0.5) !important;
                color: #fff !important;
                text-decoration: none !important;
            }

            .auth-nav a.btn-primary {
                background: #e8372a !important;
                color: #fff !important;
                border-color: #e8372a !important;
            }

            .auth-nav a.btn-primary:hover {
                background: #c0281d !important;
                border-color: #c0281d !important;
                color: #fff !important;
            }

            /* Logo area */
            .logo-wrapper {
                display: flex;
                flex-direction: column;
                align-items: center;
                margin-bottom: 1.25rem;
            }

            .logo-wrapper img {
                height: 75px;
                width: auto;
                filter: drop-shadow(0 4px 10px rgba(0,0,0,0.3));
            }

            .logo-wrapper .site-name {
                font-family: 'Bebas Neue', sans-serif;
                font-size: 1rem;
                letter-spacing: 0.3em;
                color: #ffffff;
                margin-top: 0.4rem;
                text-shadow: 0 2px 6px rgba(0,0,0,0.7);
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="auth-wrapper">

            <!-- Top Right Navigation -->
            <div class="auth-nav">
                {{-- Always show Home --}}
                <a href="{{ url('/') }}">← Home</a>

                {{-- If on Login page, show Register button --}}
                @if (request()->routeIs('login'))
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary">Register →</a>
                    @endif
                @endif

                {{-- If on Register page, show Login button --}}
                @if (request()->routeIs('register'))
                    <a href="{{ route('login') }}" class="btn-primary">← Log In</a>
                @endif

                {{-- If on Password Reset page, show Login button --}}
                @if (request()->routeIs('password.request'))
                    <a href="{{ route('login') }}" class="btn-primary">← Back to Login</a>
                @endif
            </div>

            <!-- Logo -->
            <div class="logo-wrapper">
                <a href="/">
                    <img src="{{ asset('images/logo.png') }}" alt="Canteen Logo">
                </a>
                <span class="site-name">Canteen Ordering System</span>
            </div>

            <!-- Auth Card -->
            <div class="auth-card">
                <div class="auth-title">
                    {{ request()->routeIs('login') ? 'Log In' : (request()->routeIs('register') ? 'Create Account' : 'Reset Password') }}
                </div>

                {{ $slot }}
            </div>

        </div>
    </body>
</html>