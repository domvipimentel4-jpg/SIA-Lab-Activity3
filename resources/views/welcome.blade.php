<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=Bebas+Neue&family=Righteous&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */@layer theme{:root,:host{--font-sans:'Instrument Sans',ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";--font-serif:ui-serif,Georgia,Cambria,"Times New Roman",Times,serif;--font-mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;--color-red-50:oklch(.971 .013 17.38);--color-red-100:oklch(.936 .032 17.717);--color-red-200:oklch(.885 .062 18.334);--color-red-300:oklch(.808 .114 19.571);--color-red-400:oklch(.704 .191 22.216);--color-red-500:oklch(.637 .237 25.331);--color-red-600:oklch(.577 .245 27.325);--color-red-700:oklch(.505 .213 27.518);--color-red-800:oklch(.444 .177 26.899);--color-red-900:oklch(.396 .141 25.723);--color-red-950:oklch(.258 .092 26.042);--color-white:#fff;--spacing:.25rem;--breakpoint-sm:40rem;--breakpoint-md:48rem;--breakpoint-lg:64rem}}@layer base{*,:after,:before{box-sizing:border-box;border:0 solid;margin:0;padding:0}html{-webkit-text-size-adjust:100%;line-height:1.5;font-family:var(--font-sans)}body{line-height:inherit}a{color:inherit;text-decoration:inherit}button,input{font:inherit;color:inherit;background-color:transparent;border-radius:0}[hidden]{display:none!important}}@layer utilities{.absolute{position:absolute}.relative{position:relative}.inset-0{inset:0}.flex{display:flex}.hidden{display:none}.inline-block{display:inline-block}.min-h-screen{min-height:100vh}.w-full{width:100%}.flex-col{flex-direction:column}.items-center{align-items:center}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}.gap-4{gap:1rem}.rounded-sm{border-radius:.25rem}.border{border-style:solid;border-width:1px}.p-6{padding:1.5rem}.px-5{padding-inline:1.25rem}.py-1\.5{padding-block:.375rem}.mb-6{margin-bottom:1.5rem}.text-sm{font-size:.875rem;line-height:1.25rem}.font-medium{font-weight:500}.text-white{color:#fff}.transition-all{transition-property:all;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}.opacity-100{opacity:1}@media (width>=64rem){.lg\:p-8{padding:2rem}.lg\:max-w-4xl{max-width:56rem}.lg\:block{display:block}.lg\:justify-center{justify-content:center}.lg\:grow{flex-grow:1}}.not-has-\[nav\]\:hidden:not(:has(:is(nav))){display:none}}
            </style>
        @endif

        <style>
            body {
                background-image: linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), url('/images/canteen.jpg') !important;
                background-size: cover !important;
                background-position: center !important;
                background-attachment: fixed !important;
            }

            /* ── Hero Title ── */
            .hero-wrapper {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0;
                text-align: center;
                padding: 2.5rem 2rem 2rem;
                background: rgba(0, 128, 0, 0.70);
                border: 2px solid rgba(50, 205, 50, 0.4);
                border-radius: 1.5rem;
                backdrop-filter: blur(6px);
                box-shadow: 0 8px 48px rgba(0, 128, 0, 0.3), inset 0 1px 0 rgba(50, 205, 50, 0.2);
                max-width: 900px;
                width: 90%;
            }

            .hero-top {
                font-family: 'Bebas Neue', 'Black Han Sans', Impact, sans-serif;
                font-size: clamp(1.1rem, 4vw, 2rem);
                letter-spacing: 0.55em;
                text-transform: uppercase;
                color: #f5c842;
                text-shadow:
                    0 0 12px rgba(245, 200, 66, 0.6),
                    0 2px 4px rgba(0,0,0,0.8);
                margin-bottom: 0.1em;
                display: block;
            }

            .hero-to {
                font-family: 'Righteous', 'Bebas Neue', sans-serif;
                font-size: clamp(0.8rem, 2.5vw, 1.2rem);
                letter-spacing: 0.4em;
                text-transform: uppercase;
                color: rgba(255,255,255,0.65);
                margin-bottom: 0.15em;
                display: block;
            }

            .hero-main {
                font-family: 'Bebas Neue', 'Black Han Sans', Impact, sans-serif;
                text-transform: uppercase;
                line-height: 0.88;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0;
            }

            .hero-canteen {
                font-size: clamp(4.5rem, 16vw, 10.5rem);
                letter-spacing: 0.04em;
                color: transparent;
                -webkit-text-stroke: 3px #e8372a;
                text-stroke: 3px #e8372a;
                background: linear-gradient(180deg, #ff6b35 0%, #e8372a 45%, #8b1a10 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                filter: drop-shadow(0 4px 8px rgba(0,0,0,0.7)) drop-shadow(0 0 20px rgba(232,55,42,0.4));
                position: relative;
            }

            .hero-order {
                font-size: clamp(2.8rem, 10vw, 6.5rem);
                letter-spacing: 0.12em;
                color: #ffffff;
                text-shadow:
                    0 3px 0 rgba(0,0,0,0.9),
                    0 0 30px rgba(255,255,255,0.15),
                    -2px -2px 0 rgba(0,0,0,0.5),
                    2px 2px 0 rgba(0,0,0,0.5);
            }

            .hero-system {
                font-size: clamp(1.8rem, 6vw, 4rem);
                letter-spacing: 0.22em;
                color: transparent;
                -webkit-text-stroke: 1.5px rgba(255,255,255,0.7);
                text-stroke: 1.5px rgba(255,255,255,0.7);
                text-shadow: none;
                filter: drop-shadow(0 2px 6px rgba(0,0,0,0.8));
            }

            /* divider line under CANTEEN */
            .hero-divider {
                width: 70%;
                height: 2px;
                background: linear-gradient(90deg, transparent, #e8372a, #f5c842, #e8372a, transparent);
                margin: 0.3em auto 0.25em;
                border-radius: 2px;
            }

            /* nav button tweaks */
            .nav-login {
                background: rgba(0,0,0,0.35);
                border: 1px solid rgba(255,255,255,0.3);
                color: #fff;
                transition: all 0.2s;
            }
            .nav-login:hover { background: rgba(0,0,0,0.6); }

            .nav-register {
                background: #e8372a;
                border: 1px solid transparent;
                color: #fff;
                font-weight: 600;
                transition: all 0.2s;
            }
            .nav-register:hover { background: #c0281d; }
        </style>
    </head>
    <body class="text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col relative">

        <header class="w-full lg:max-w-4xl text-sm mb-6 not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="nav-login inline-block px-5 py-1.5 rounded-sm text-sm leading-normal transition-all">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="nav-login inline-block px-5 py-1.5 rounded-sm text-sm leading-normal transition-all">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="nav-register inline-block px-5 py-1.5 rounded-sm text-sm leading-normal transition-all">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <div class="flex items-center justify-center w-full lg:grow">
            <main class="flex w-full items-center justify-center">
                <div class="hero-wrapper">

                    <span class="hero-top">Welcome</span>
                    <span class="hero-to">to the</span>

                    <div class="hero-main">
                        <span class="hero-canteen">Canteen</span>
                        <div class="hero-divider"></div>
                        <span class="hero-order">Ordering</span>
                        <span class="hero-system">System</span>
                    </div>

                </div>
            </main>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>