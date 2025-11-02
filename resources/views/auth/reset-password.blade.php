<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | StockWise</title>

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

    <div class="right">
      <div class="signup-box">
        <h2>Reset Password</h2>

        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">
          
          <label for="email">Email:</label>
          <input type="email" name="email" value="{{ request()->email }}" required>

          <label for="password">New Password:</label>
          <input type="password" name="password" placeholder="Enter new password" required>

          <label for="password_confirmation">Confirm Password:</label>
          <input type="password" name="password_confirmation" placeholder="Confirm new password" required>

          <button type="submit" class="login-btn">Reset Password</button>
        </form>
        <p style="margin-top: 15px;" class="signup-text">
          Back to <a href="{{ route('login') }}">Login</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
