<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | StockWise</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body>
  <div class="container">
    <!-- LEFT SIDE -->
    <div class="left">
      <div class="welcome-text">
        <h3>WELCOME BACK TO</h3>
        <h1 class="stockwise-text">STOCKWISE</h1>
      </div>
      <img src="{{ asset('assets/images/Authentication.png') }}" alt="Authentication Image" class="auth-image">
  </div>

    <!-- RIGHT SIDE -->
    <div class="right">
      <div class="signup-box">
        <h2>LOGIN</h2>
        @if(session('error'))
            <p class="message error">{{ session('error') }}</p>
        @endif
        @if(session('status'))
            <p class="message status">{{ session('status') }}</p>
        @endif

        <form id="signupForm" method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="password">Password:</label>
            <div class="password-container">
                <a href="{{ route('password.request') }}" class="forgot">Forgot password?</a>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <img src="{{ asset('assets/images/Invisible.png') }}" alt="Toggle Password" class="eye-icon" id="togglePassword">
            </div>

          <button type="submit" class="login-btn">LOGIN</button>

          <p class="signup-text">
            Don’t have an account? <a href="{{ url('/register') }}">Sign Up</a>
          </p>
        </form>

        <p id="message" style="text-align:center; margin-top:10px;"></p>
      </div>
    </div>
  </div>
  <script src="{{ asset('assets/js/auth/login.js') }}"></script>
</body>
</html>