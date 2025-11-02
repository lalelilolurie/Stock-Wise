<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | StockWise</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body>
  <div class="container">
    <!-- LEFT SIDE -->
    <div class="left">
      <div class="welcome-text">
        <h3>WELCOME TO</h3>
        <h1 class="stockwise-text">STOCKWISE</h1>
      </div>
      <img src="{{ asset('assets/images/Authentication.png') }}" alt="Authentication Image" class="auth-image">
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
      <div class="signup-box">
        <h2>SIGN UP</h2>

        <form id="signupForm" method="POST" action="{{ route('register') }}">
            @csrf
            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="password">Password:</label>
            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <img src="{{ asset('assets/images/Invisible.png') }}" alt="Toggle Password" class="eye-icon" id="togglePassword">
            </div>

            <label for="password_confirmation">Confirm Password:</label>
            <div class="password-container">
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
                <img src="{{ asset('assets/images/Invisible.png') }}" alt="Toggle Password" class="eye-icon" id="togglePassword">
            </div>

          <p class="terms-text">
            By selecting Agree and Continue,<br>
            I agree to StockWise’s 
            <a href="#">Terms and Conditions</a>.
          </p>

          <button type="submit" class="login-btn">SIGN UP</button>

          <p class="signup-text">
            Already have an account? <a href="{{ url('/login') }}">Login</a>
          </p>
        </form>

        <p id="message" style="text-align:center; margin-top:10px;"></p>
      </div>
    </div>
  </div>
  <script src="{{ asset('assets/js/auth/register.js') }}"></script>
</body>
</html>
