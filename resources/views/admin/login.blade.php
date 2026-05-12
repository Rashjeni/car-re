<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LuxeDrive Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #D40000;
            --dark: #000000;
        }
        body {
            background: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        .logo {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 28px;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 40px;
        }
        .form-control {
            background: #f1f1f1;
            border: none;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .btn-login {
            background: var(--dark);
            color: #fff;
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            border: none;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">Luxe<span style="color: var(--primary);">Admin</span></div>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="small fw-bold text-uppercase text-muted">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@luxedrive.com" required>
            </div>
            <div class="mb-4">
                <label class="small fw-bold text-uppercase text-muted">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            @if($errors->any())
                <div class="alert alert-danger py-2 small border-0 mb-4">{{ $errors->first() }}</div>
            @endif

            <button type="submit" class="btn-login">Sign In</button>
        </form>
        
        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-muted small text-decoration-none">← Back to Website</a>
        </div>
    </div>
</body>
</html>
