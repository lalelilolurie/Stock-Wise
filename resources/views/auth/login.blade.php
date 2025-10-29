<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | StockWise</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link the new CSS file using Vite -->
    @vite('resources/css/login.css')
</head>
<body>

<div class="login-container">
    <h2>Login to StockWise</h2>

    @if(session('error'))
        <p class="message error">{{ session('error') }}</p>
    @endif
    @if(session('status'))
        <p class="message status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <button type="submit" class="login-button">
            Login
        </button>
    </form>

    <div class="footer-links">
        <p>
            <a href="{{ route('password.request') }}">Forgot your password?</a>
        </p>

        <p>
            Don’t have an account? <a href="{{ url('/register') }}">Sign up</a>
        </p>
    </div>
</div>

</body>
</html>
