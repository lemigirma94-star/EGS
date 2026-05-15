<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Car Rental System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0F172A;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #1F2937;
            border: 1px solid #374151;
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }
        .login-brand {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-brand i {
            font-size: 3rem;
            color: #D4AF37;
        }
        .login-brand h2 {
            color: #D4AF37;
            font-weight: 700;
            margin-top: 0.5rem;
        }
        .login-brand p {
            color: #94A3B8;
            font-size: 0.9rem;
        }
        .form-control-login {
            background: #0F172A;
            border: 1px solid #374151;
            color: #F1F5F9;
            border-radius: 8px;
            padding: 0.7rem 1rem 0.7rem 2.75rem;
        }
        .form-control-login:focus {
            background: #0F172A;
            border-color: #D4AF37;
            color: #F1F5F9;
            box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
        }
        .form-control-login::placeholder {
            color: #94A3B8;
        }
        .input-icon-wrapper {
            position: relative;
        }
        .input-icon-wrapper i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
        }
        .btn-login {
            background: #D4AF37;
            color: #0F172A;
            border: none;
            font-weight: 600;
            padding: 0.7rem;
            border-radius: 8px;
            width: 100%;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background: #E8C84A;
            color: #0F172A;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }
        .form-check-input:checked {
            background-color: #D4AF37;
            border-color: #D4AF37;
        }
        .form-check-label {
            color: #94A3B8;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <i class="bi bi-car-front-fill"></i>
            <h2>CarRental Pro</h2>
            <p>Admin Dashboard Login</p>
        </div>

        @if($errors->any())
            <div class="alert mb-3" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #EF4444; border-radius: 8px; font-size: 0.85rem;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <div class="input-icon-wrapper">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" class="form-control form-control-login" placeholder="Email Address" value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <div class="input-icon-wrapper">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" class="form-control form-control-login" placeholder="Password" required>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <div class="text-center mt-3" style="color: #64748B; font-size: 0.8rem;">
            Default: admin@carrental.com / password
        </div>
    </div>
</body>
</html>
