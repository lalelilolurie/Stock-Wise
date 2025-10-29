<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password | StockWise</title>
  <link rel="stylesheet" href="{{ asset('authentication.css') }}">
</head>
<body>
  <div class="container">
    <div class="left">
      <h1 class="stockwise-text">STOCKWISE</h1>
      <h3>Create a new password</h3>
    </div>

    <div class="right">
      <div class="signup-box">
        <h2>Reset Password</h2>

        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">
          
          <label for="email">Email</label>
          <input type="email" name="email" value="{{ request()->email }}" required>

          <label for="password">New Password</label>
          <input type="password" name="password" placeholder="Enter new password" required>

          <label for="password_confirmation">Confirm Password</label>
          <input type="password" name="password_confirmation" placeholder="Confirm new password" required>

          <button type="submit" class="login-btn">Reset Password</button>
        </form>

        <p style="margin-top: 15px;">
          Back to <a href="{{ route('login') }}">Login</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
