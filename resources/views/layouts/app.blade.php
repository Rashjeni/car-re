<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LuxeDrive | Premium Car Rental')</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header id="header">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo">
                <a href="{{ route('home') }}">Luxe<span>Drive</span></a>
            </div>
            <nav class="navbar d-none d-lg-block">
                <ul>
                    <li><a class="{{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li><a class="{{ Route::is('vehicles') ? 'active' : '' }}" href="{{ route('vehicles') }}">Fleet</a></li>
                    <li><a class="{{ Route::is('tours') ? 'active' : '' }}" href="{{ route('tours') }}">Tours</a></li>
                    <li><a class="{{ Route::is('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    <li><a class="{{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>
            <a href="{{ route('vehicles') }}" class="btn-cta">Rent Now</a>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer style="background: var(--dark); color: var(--light); padding: 80px 0 40px 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="logo mb-4">
                        <a href="{{ route('home') }}" style="color: #fff;">Luxe<span style="color: var(--primary);">Drive</span></a>
                    </div>
                    <p style="color: var(--text-secondary); font-size: 14px;">Redefining luxury mobility. The world's most exclusive fleet at your command.</p>
                </div>
                <div class="col-lg-2 offset-lg-2">
                    <h6 style="font-weight: 800; margin-bottom: 24px;">Links</h6>
                    <ul style="list-style: none; padding: 0; font-size: 14px; color: var(--text-secondary);">
                        <li class="mb-2"><a href="{{ route('home') }}" style="color: inherit;">Home</a></li>
                        <li class="mb-2"><a href="{{ route('vehicles') }}" style="color: inherit;">Fleet</a></li>
                        <li class="mb-2"><a href="{{ route('admin.dashboard') }}" style="color: var(--primary); font-weight: 700;">Admin Dashboard</a></li>
                        @guest
                        <li class="mb-2"><a href="{{ route('login') }}" style="font-size: 11px; color: #555;">Admin Login</a></li>
                        @endguest
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 style="font-weight: 800; margin-bottom: 24px;">Newsletter</h6>
                    <div class="d-flex">
                        <input type="text" placeholder="Your Email" style="background: #111; border: 1px solid #333; color: #fff; padding: 10px 15px; border-radius: 50px 0 0 50px; width: 100%;">
                        <button style="background: var(--primary); border: none; padding: 0 25px; border-radius: 0 50px 50px 0; color: #000; font-weight: 700;">→</button>
                    </div>
                </div>
            </div>
            <hr style="margin: 60px 0 30px 0; border-color: #333;">
            <div class="text-center" style="font-size: 12px; color: var(--text-secondary);">
                &copy; 2026 LuxeDrive Premium. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
