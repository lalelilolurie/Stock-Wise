<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | StockWise</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- FIX: Reverting to the most reliable array notation. If this fails, the issue is environmental (caching, vite.config, or missing app.js). -->
    @vite(['resources/css/register.css'])
</head>
<body>
    <div class="container">
        <div class="left">
            <h1 class="stockwise-text">STOCKWISE</h1>
            <h3>Create your new account</h3>
        </div>

        <div class="right">
            <div class="signup-box">
                <h2>Register</h2>

                @if(session('error'))
                    <p class="error-message">{{ session('error') }}</p>
                @endif
                @if(session('success'))
                    <p class="status-message">{{ session('success') }}</p>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <label for="fullname">Full Name:</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>

                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>

                    <label for="password_confirmation">Confirm Password:</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>

                    <button type="submit" class="login-btn">Register</button>
                </form>

                <p>
                    Already have an account? <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
