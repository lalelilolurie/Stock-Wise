<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Your Email | StockWise</title>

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
      <h1 class="stockwise-text">STOCKWISE</h1>
      <h3>Almost there!</h3>
      <div class="signup-box">
        <h2>Email Verification</h2>

        <p>
          We’ve sent a verification link to your email address.
          Please check your inbox to verify your account.
        </p>

        @if (session('message'))
          <p style="color:green;">{{ session('message') }}</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <button type="submit" class="login-btn">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="margin-top: 15px;">
          @csrf
          <button type="submit" class="login-btn" style="background:red;">Logout</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
