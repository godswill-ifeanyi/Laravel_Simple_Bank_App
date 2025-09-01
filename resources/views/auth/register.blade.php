<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horizon Bank - Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/register/style.css') }}">
    <script src="{{ asset('js/register/script.js') }}" defer></script>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="bank-logo">
                <div class="logo-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <h1>HORIZON BANK</h1>
            </div>

            <div class="welcome-text">
                <h2>Create Account</h2>
                <p>Join Horizon Bank for a secure financial future</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="name-fields">
                    <div class="form-group" style="flex: 1;">
                        <label for="firstName">First Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="firstname" id="firstName" placeholder="First name" required>
                            @error('firstname') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="form-group" style="flex: 1;">
                        <label for="lastName">Last Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="lastname" id="lastName" placeholder="Last name" required>
                            @error('lastname') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" id="email" placeholder="Enter your email" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <div class="input-with-icon">
                        <i class="fas fa-phone"></i>
                        <input type="tel" name="phone" id="phone" placeholder="1-234-567-8910" pattern="[0-9]{1}-[0-9]{3}-[0-9]{3}-[0-9]{4}" required>
                    </div>
                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="accountType">Account Type</label>
                    <div class="input-with-icon">
                        <i class="fas fa-piggy-bank"></i>
                        <select id="accountType" name="account_type" required>
                            <option value="" disabled selected>Select account type</option>
                            <option value="checking">Checking Account</option>
                            <option value="savings">Savings Account</option>
                            <option value="both">Both Checking and Savings</option>
                        </select>
                        @error('account_type') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Create a password" required>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="passwordStrengthBar"></div>
                    </div>
                    <div class="password-hint">Use at least 8 characters with a mix of letters, numbers & symbols</div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password_confirmation" id="confirmPassword" placeholder="Confirm your password" required>
                    @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="register-btn">Create Account</button>
                </div>
            </form>

            <div class="login-text">
                Already have an account? <a href="{{ url('/') }}">Sign In</a>
            </div>

            <div class="security-notice">
                <i class="fas fa-shield-alt"></i> We use advanced encryption to keep your information secure
            </div>
        </div>
    </div>
</body>
</html>
