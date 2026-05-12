<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | LuxeDrive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #D40000;
            --dark: #1a1a1a;
            --sidebar: #000;
        }
        body {
            background: #f4f4f4;
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background: var(--sidebar);
            position: fixed;
            color: #fff;
            padding-top: 20px;
        }
        .sidebar a {
            color: #ccc;
            text-decoration: none;
            padding: 15px 25px;
            display: block;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            color: #fff;
            background: var(--primary);
        }
        .main-content {
            margin-left: 250px;
            padding: 40px;
        }
        .card-stat {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: none;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-5">Luxe<span>Admin</span></h4>
        <a href="{{ route('admin.dashboard') }}" class="{{ Route::is('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="{{ route('admin.vehicles') }}" class="{{ Route::is('admin.vehicles*') ? 'active' : '' }}"><i class="fas fa-car me-2"></i> Manage Vehicles</a>
        <a href="{{ route('admin.tours') }}" class="{{ Route::is('admin.tours*') ? 'active' : '' }}"><i class="fas fa-map-marked-alt me-2"></i> Manage Tours</a>
        <a href="{{ route('admin.bookings') }}" class="{{ Route::is('admin.bookings*') ? 'active' : '' }}"><i class="fas fa-calendar-check me-2"></i> Bookings</a>
        <a href="{{ route('admin.messages') }}" class="{{ Route::is('admin.messages*') ? 'active' : '' }}"><i class="fas fa-envelope me-2"></i> Messages</a>
        <a href="{{ route('admin.settings') }}" class="{{ Route::is('admin.settings*') ? 'active' : '' }}"><i class="fas fa-cog me-2"></i> Site Settings</a>
        <a href="{{ route('home') }}"><i class="fas fa-external-link-alt me-2"></i> View Website</a>
        
        <div class="mt-auto p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100 btn-sm fw-bold" style="border-radius: 50px;">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        @yield('content')
    </div>
</body>
</html>
