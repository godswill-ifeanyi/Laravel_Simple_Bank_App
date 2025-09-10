<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kairos State Bank - Secure Online Banking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login/login.css') }}">
    <script src="{{ asset('js/login/login.js') }}" defer></script>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="bank-logo">
                <div class="logo-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <h1>KAIROS STATE BANK</h1>
            </div>

            <div class="welcome-text">
                <h2>Welcome Back!</h2>
                <p>Sign in to access your online banking</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="email" name="email" id="email" placeholder="Enter your email" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Enter your password">
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="options">
                    <div class="remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    {{-- <a href="#" class="forgot-password">Forgot Password?</a> --}}
                </div>

                <div class="btn-container">
                    <button type="submit" class="login-btn"> Sign In </button>
                </div>
            </form>

            <div class="signup-text">
                Don't have an account? <a href={{ url('/register') }}>Sign Up</a>
            </div>

            <div class="security-notice">
                <i class="fas fa-shield-alt"></i> We use advanced encryption to keep your information secure
            </div>
        </div>
    </div>
</body>
</html>
