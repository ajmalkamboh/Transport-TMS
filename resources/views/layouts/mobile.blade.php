<!DOCTYPE html>
<html data-bs-theme="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="theme-color" content="#2c7be5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicons/favicon.ico') }}">
    <title>{{ $title ?? 'TMS Driver Portal' }}</title>

    <script src="{{ asset('assets/js/config.js') }}"></script>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.min.css') }}" rel="stylesheet" id="style-default">
    <link href="{{ asset('assets/css/user.min.css') }}" rel="stylesheet" id="user-style-default">
    <style>
        body { -webkit-tap-highlight-color: transparent; padding-bottom: 4.5rem; }
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body>
    <main class="main" id="top">
        <!-- Falcon Mobile Sticky Glass Top Bar -->
        <nav class="navbar navbar-glass sticky-top border-bottom px-3 py-2">
            <div class="d-flex align-items-center justify-content-between w-100">
                <a class="navbar-brand d-flex align-items-center py-0 me-0" href="{{ route('mobile.driver.dashboard') }}">
                    <img class="me-2" src="{{ asset('assets/img/icons/spot-illustrations/falcon.png') }}" alt="TMS" width="28" />
                    <span class="font-sans-serif fw-bolder text-primary fs-8">TMS</span>
                    <span class="badge badge-subtle-primary ms-2 fs-11">Driver App</span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-subtle-success fs-11">
                        <span class="fas fa-circle me-1" style="font-size: 7px;"></span>{{ auth()->user()?->name ?? 'Driver' }}
                    </span>
                    <button class="btn btn-falcon-default btn-sm px-2 py-1" type="button" value="light" data-theme-control="theme" title="Toggle Light/Dark" onclick="document.documentElement.setAttribute('data-bs-theme', document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark')">
                        <span class="fas fa-adjust fs-10"></span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-falcon-danger btn-sm px-2 py-1 fs-11">
                            <span class="fas fa-sign-out-alt"></span>
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Main Mobile Container -->
        <div class="container-fluid py-3 px-3" style="max-width: 640px;">
            @if(session('success'))
                <div class="alert alert-success border-0 d-flex align-items-center py-2 px-3 fs-10 mb-3" role="alert">
                    <span class="fas fa-check-circle me-2"></span>
                    <div class="flex-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 d-flex align-items-center py-2 px-3 fs-10 mb-3" role="alert">
                    <span class="fas fa-exclamation-circle me-2"></span>
                    <div class="flex-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </div>

        <!-- Falcon Mobile Bottom Bar -->
        <nav class="mobile-bottom-nav bg-body-emphasis border-top py-2 px-4 shadow-lg">
            <div class="d-flex justify-content-around align-items-center" style="max-width: 640px; margin: 0 auto;">
                <a href="{{ route('mobile.driver.dashboard') }}" class="text-decoration-none d-flex flex-column align-items-center fs-11 fw-semi-bold {{ request()->routeIs('mobile.driver.dashboard') ? 'text-primary' : 'text-600' }}">
                    <span class="fas fa-route fs-8 mb-1"></span>
                    <span>My Trips</span>
                </a>
                <button type="button" onclick="captureCurrentLocation()" class="btn btn-link text-decoration-none p-0 d-flex flex-column align-items-center fs-11 fw-semi-bold text-info">
                    <span class="fas fa-satellite-dish fs-8 mb-1"></span>
                    <span>Send GPS</span>
                </button>
                @if(!auth()->user()?->driver_id)
                <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex flex-column align-items-center fs-11 fw-semi-bold text-600">
                    <span class="fas fa-desktop fs-8 mb-1"></span>
                    <span>ERP Desk</span>
                </a>
                @endif
            </div>
        </nav>
    </main>

    <script src="{{ asset('vendors/popper/popper.min.js') }}"></script>
    <script src="{{ asset('vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('vendors/is/is.min.js') }}"></script>
    <script src="{{ asset('vendors/fontawesome/all.min.js') }}"></script>
    <script src="{{ asset('vendors/lodash/lodash.min.js') }}"></script>
    <script src="{{ asset('assets/js/theme.min.js') }}"></script>
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(function(err) { console.log('SW registration failed', err); });
        }

        function captureCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    fetch('{{ route("mobile.driver.location") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude,
                            speed_kmh: position.coords.speed ? (position.coords.speed * 3.6) : 0,
                            heading: position.coords.heading || 0
                        })
                    }).then(function(r) { return r.json(); }).then(function() {
                        alert('Location captured and uploaded successfully!');
                    }).catch(function() { alert('Failed to sync location.'); });
                }, function(error) {
                    alert('Geolocation access denied or unavailable: ' + error.message);
                });
            } else {
                alert('Geolocation is not supported by your mobile browser.');
            }
        }
    </script>
</body>
</html>
