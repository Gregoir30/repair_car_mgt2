<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700|nunito:400,600,700" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        :root {
            --app-bg: #f3f6ef;
            --app-bg-soft: #e8efe2;
            --app-ink: #162018;
            --app-muted: #607066;
            --app-accent: #2f7a4f;
            --app-accent-dark: #25633f;
            --app-surface: rgba(255, 255, 255, 0.86);
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--app-ink);
            background:
                radial-gradient(circle at 14% 12%, rgba(180, 221, 187, 0.35), transparent 30%),
                radial-gradient(circle at 86% 18%, rgba(168, 205, 174, 0.32), transparent 34%),
                linear-gradient(150deg, var(--app-bg), var(--app-bg-soft));
            font-family: "Nunito", sans-serif;
        }

        #app {
            min-height: 100vh;
        }

        .navbar {
            margin: 14px auto 0;
            max-width: 1180px;
            border: 1px solid rgba(31, 57, 39, 0.1);
            border-radius: 16px;
            background: var(--app-surface) !important;
            backdrop-filter: blur(8px);
        }

        .navbar-brand {
            font-family: "Space Grotesk", sans-serif;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: var(--app-accent) !important;
        }

        .navbar .nav-link {
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            color: #2c4b37;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            color: var(--app-accent-dark);
        }

        .navbar .navbar-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .navbar .nav-item {
            margin: 0;
        }

        .navbar .navbar-collapse {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
        }

        .navbar .navbar-toggler {
            border-color: rgba(47, 122, 79, 0.4);
        }

        .navbar .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(47, 122, 79, 0.2);
        }

        .navbar .navbar-toggler-icon {
            background-image: none;
            position: relative;
            width: 1.3rem;
            height: 1.1rem;
        }

        .navbar .navbar-toggler-icon::before,
        .navbar .navbar-toggler-icon::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            background: #2f7a4f;
            border-radius: 999px;
        }

        .navbar .navbar-toggler-icon::before {
            top: 0.15rem;
            box-shadow: 0 0.35rem 0 #2f7a4f;
        }

        .navbar .navbar-toggler-icon::after {
            bottom: 0.1rem;
        }

        .dropdown-menu {
            border: 1px solid rgba(31, 57, 39, 0.14);
            border-radius: 12px;
            box-shadow: 0 14px 40px rgba(27, 48, 34, 0.12);
        }

        .app-main {
            padding: 1.25rem 1rem 2rem;
        }

        @media (max-width: 768px) {
            .navbar .navbar-collapse {
                align-items: flex-start;
            }

            .navbar .navbar-nav {
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                gap: 0.2rem;
            }

            .navbar .navbar-nav.ms-auto {
                margin-top: 0.35rem;
            }

            .navbar {
                margin: 0;
                border-left: 0;
                border-right: 0;
                border-top: 0;
                border-radius: 0;
            }

            .app-main {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4 app-main">
            @yield('content')
        </main>
    </div>
</body>
</html>
