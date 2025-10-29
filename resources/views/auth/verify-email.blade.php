<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify Your Email | StockWise</title>
  <link rel="stylesheet" href="{{ asset('authentication.css') }}">
</head>
<body>
  <div class="container">
    <div class="left">
      <h1 class="stockwise-text">STOCKWISE</h1>
      <h3>Almost there!</h3>
    </div>

    <div class="right">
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
