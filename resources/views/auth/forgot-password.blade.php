<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password | StockWise</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
  <script src="{{ asset('assets/js/app.js') }}"></script>
</head>
<body>
    <div class="container">
        <div class="left">
            <div class="welcome-text">
                <h3>WELCOME BACK TO</h3>
                <h1 class="stockwise-text">STOCKWISE</h1>
            </div>
            <img src="{{ asset('assets/images/Authentication.png') }}" alt="Authentication Image" class="auth-image">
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
                    <label for="email">Enter your email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter your registered email" required>
                    <button type="submit" class="login-btn">Send Password Reset Link</button>
                </form>

                <p class="signup-text">
                    Remembered your password? <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
