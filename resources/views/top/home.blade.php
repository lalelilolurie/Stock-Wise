<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | StockWise</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/top/home.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=MuseoModerno:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="logo">
      <img src="{{ asset('assets/images/PRIMARY-NO-BG.png') }}" alt="StockWise Logo">
    </div>

    <nav class="nav-links">
      <a href="{{ url('/about') }}" class="nav-btn">ABOUT US</a>
      <a href="{{ url('/contact') }}" class="nav-btn">CONTACT US</a>
      <a href="{{ url('/login') }}" class="login-btn">LOGIN</a>
    </nav>
  </header>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="overlay">
      <img src="{{ asset('assets/images/HOME_IMG.png') }}" alt="Hero Image" class="hero-img">
      <div class="hero-content">
        <h1>Stay in Control of Your<br>Inventory, Anytime,<br>Anywhere</h1>
        <p>Stock Wise helps you track products, manage stock in & out, and generate reports with ease so you can focus on growing your business.</p>
        <a href="{{ url('/register') }}" class="signup-btn">Sign Up — It’s Free</a>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p>Copyright © 2025 StockWise. All rights reserved.</p>
  </footer>

  <!-- JS -->
  <script src="{{ asset('assets/js/top/home.js') }}"></script>
</body>
</html>
