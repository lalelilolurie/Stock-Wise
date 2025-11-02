<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | StockWise</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/top/about.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=MuseoModerno:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="logo">
      <img src="{{ asset('assets/images/PRIMARY-NO-BG.png') }}" alt="StockWise Logo">
    </div>
    <nav class="nav-links">
      <a href="{{ url('/') }}">HOME</a>
      <a href="{{ url('/about') }}">ABOUT US</a>
      <a href="{{ url('/contact') }}">CONTACT US</a>
    </nav>
  </header>

  <!-- Main content -->
  <main class="main">
    <section class="about">
      <h2>About Us</h2>
      <div class="about-content">
        <img src="{{ asset('assets/images/SECONDARY-NO-BG.png') }}" alt="StockWise Logo" class="about-logo">
        <p>
          At Stock Wise, we believe that efficient inventory management is the backbone of a successful business. 
          Our mission is to provide a powerful yet simple-to-use web platform that helps businesses of all sizes 
          take full control of their stock, streamline operations, and make smarter, data-driven decisions.
        </p>
        <p>
          Stock Wise is a comprehensive and reliable inventory management system designed to simplify the complexities 
          of tracking products. We created this system to help business owners, inventory managers, and their staff 
          move beyond manual spreadsheets and into a world of real-time accuracy and automation.
        </p>
      </div>
    </section>

    <section class="team">
      <h2>Meet Our Team</h2>
      <div class="team-members">
        <div class="member">
          <img src="{{ asset('assets/images/ezra.jpg') }}" alt="Ezra Molano">
          <h3>Ezra Molano</h3>
          <p>Project Manager | Full Stack Developer</p>
        </div>

        <div class="member">
          <img src="{{ asset('assets/images/marjorie.jpg') }}" alt="Marjorie Adame">
          <h3>Marjorie Adame</h3>
          <p>Frontend Developer</p>
        </div>

        <div class="member">
          <img src="{{ asset('assets/images/rio.jpg') }}" alt="Rio Burgillos">
          <h3>Rio Burgillos</h3>
          <p>UI Designer | Frontend Developer</p>
        </div>

        <div class="member">
          <img src="{{ asset('assets/images/thea.jpg') }}" alt="Thea Ladon">
          <h3>Thea Ladon</h3>
          <p>Backend Developer</p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <p>Copyright © 2025 StockWise. All Rights Reserved.</p>
  </footer>

  <!-- JS -->
  <script src="{{ asset('assets/js/top/about.js') }}"></script>
</body>
</html>
