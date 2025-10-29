<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | StockWise</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- FIX: Passing the standard app.js entry point along with the custom CSS file to satisfy the Vite helper's requirements for array input. -->
    @vite(['resources/js/app.js', 'resources/css/authentication.css'])
</head>
<body>
    <div class="container">
        <div class="left">
            <h1 class="stockwise-text">STOCKWISE</h1>
            <h3>Reset your password</h3>
        </div>

        <div class="right">
            <div class="signup-box">
                <h2>Forgot Password</h2>

                @if (session('status'))
                    <!-- Using a class for consistency -->
                    <p class="status-message">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <label for="email">Enter your email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your registered email" required>
                    <button type="submit" class="login-btn">Send Password Reset Link</button>
                </form>

                <p>
                    Remembered your password? <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
