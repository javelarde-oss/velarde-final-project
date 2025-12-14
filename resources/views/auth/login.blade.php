<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laundry Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
        }

        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            max-width: 400px;
            width: 100%;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            font-size: 28px;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-top: 15px;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-login {
            background-color: var(--secondary-color);
            border: none;
            margin-top: 20px;
            padding: 10px;
            font-weight: 600;
        }

        .btn-login:hover {
            background-color: #2980b9;
        }

        .auth-links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .auth-links a {
            color: var(--secondary-color);
            text-decoration: none;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--secondary-color);
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="/" class="back-link">← Back to Home</a>

        <div class="login-header">
            <h1>Laundry Tracker</h1>
            <p class="text-muted">Sign in to your account</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100">Sign In</button>
        </form>

        <div class="auth-links">
            <p>Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
            @if (Route::has('password.request'))
                <p><a href="{{ route('password.request') }}">Forgot your password?</a></p>
            @endif
        </div>

        <!-- Test Credentials Section -->
        <hr class="my-4" style="border: none; border-top: 1px solid #ddd;">
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; margin-top: 20px;">
            <p style="font-weight: 600; color: var(--primary-color); margin-bottom: 10px;">📋 Test Credentials</p>
            
            <div style="font-size: 13px; line-height: 1.6;">
                <p style="margin-bottom: 8px;"><strong>Admin:</strong> admin@laundrysystem.com</p>
                
                <p style="margin-bottom: 8px;"><strong>Staff Members:</strong>
                    <br>maria@laundrysystem.com
                    <br>juan@laundrysystem.com
                </p>
                
                <p style="margin-bottom: 8px;"><strong>Payment Staff:</strong> ana@laundrysystem.com</p>
                
                <p style="margin-bottom: 8px;"><strong>Customers:</strong>
                    <br>john@example.com
                    <br>jane@example.com
                </p>
                
                <p style="margin-top: 10px; color: var(--secondary-color); font-weight: 600;">
                    Password: <span style="font-family: monospace; background: white; padding: 2px 6px; border-radius: 3px;">password123</span>
                </p>
            </div>
        </div>

        <!-- Quick Access Buttons -->
        <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd;">
            <p style="font-weight: 600; color: var(--primary-color); margin-bottom: 12px; font-size: 14px;">Quick Access Links</p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                <a href="{{ route('login') }}" class="btn btn-sm" style="background-color: var(--secondary-color); color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; border: none; cursor: pointer;">
                    ← Back
                </a>
                <a href="{{ route('register') }}" class="btn btn-sm" style="background-color: #6c757d; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; border: none; cursor: pointer;">
                    Register Now
                </a>
            </div>
        </div>

        <!-- Staff Dashboard Info -->
        <div style="background-color: #e8f4f8; padding: 12px; border-radius: 4px; margin-top: 15px; border-left: 4px solid var(--secondary-color);">
            <p style="font-size: 12px; color: #333; margin: 0;">
                <strong>Staff Dashboard:</strong> After logging in as a staff member, you'll be redirected to the Staff Dashboard where you can view and process orders.
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
