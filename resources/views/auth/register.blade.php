<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Laundry Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
        }

        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-container {
            max-width: 500px;
            width: 100%;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h1 {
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

        .btn-register {
            background-color: var(--secondary-color);
            border: none;
            margin-top: 20px;
            padding: 10px;
            font-weight: 600;
        }

        .btn-register:hover {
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
    <div class="register-container">
        <a href="/" class="back-link">← Back to Home</a>

        <div class="register-header">
            <h1>Laundry Tracker</h1>
            <p class="text-muted">Create a new account</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number (Optional)</label>
                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address (Optional)</label>
                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}">
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="city" class="form-label">City (Optional)</label>
                    <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city') }}">
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="postal_code" class="form-label">Postal Code (Optional)</label>
                    <input type="text" class="form-control @error('postal_code') is-invalid @enderror" id="postal_code" name="postal_code" value="{{ old('postal_code') }}">
                    @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-muted">At least 8 characters</small>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-primary btn-register w-100">Create Account</button>
        </form>

        <div class="auth-links">
            <p>Already have an account? <a href="{{ route('login') }}">Sign in here</a></p>
        </div>

        <!-- Test Credentials Section -->
        <hr class="my-4" style="border: none; border-top: 1px solid #ddd;">
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; margin-top: 20px;">
            <p style="font-weight: 600; color: var(--primary-color); margin-bottom: 10px;">📋 Test Credentials for Demo</p>
            
            <div style="font-size: 12px; line-height: 1.6; color: #666;">
                <p style="margin-bottom: 8px;"><strong>Admin Account:</strong>
                    <br>Email: admin@laundrysystem.com
                    <br>Password: password123
                </p>
                
                <p style="margin-bottom: 8px;"><strong>Staff Accounts:</strong>
                    <br>Email: maria@laundrysystem.com
                    <br>Email: juan@laundrysystem.com
                    <br>Password: password123
                </p>
                
                <p style="margin-bottom: 8px;"><strong>Payment Staff:</strong>
                    <br>Email: ana@laundrysystem.com
                    <br>Password: password123
                </p>
                
                <p style="margin-bottom: 8px;"><strong>Customer Accounts:</strong>
                    <br>Email: john@example.com
                    <br>Email: jane@example.com
                    <br>Password: password123
                </p>
            </div>
        </div>

        <!-- Staff Dashboard Access Info -->
        <div style="background-color: #fff3cd; padding: 12px; border-radius: 4px; margin-top: 15px; border-left: 4px solid #ffc107;">
            <p style="font-size: 12px; color: #856404; margin: 0; font-weight: 500;">
                <strong>👤 Staff Dashboard:</strong> Log in with staff credentials to access the Staff Dashboard for order management and delivery tracking.
            </p>
        </div>

        <!-- Quick Navigation -->
        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
            <p style="font-size: 12px; color: #666; text-align: center;">
                <a href="{{ route('login') }}" style="color: var(--secondary-color); text-decoration: none; font-weight: 500;">← Back to Login</a> | 
                <a href="/" style="color: var(--secondary-color); text-decoration: none; font-weight: 500;">Home →</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>