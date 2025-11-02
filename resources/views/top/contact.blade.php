<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | StockWise</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/top/contact.css') }}">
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

  <!-- CONTACT SECTION -->
  <main class="contact-section">
    <div class="left-side">
      <h2>Need Help?<br><span>We’re Here for You.</span></h2>
      <p>
        Get quick answers to your questions through a one-on-one consultation.<br>
        Leave your contact details, and our team will reach out within 30 minutes during business hours.
      </p>

      <ul>
        <li>Fast and accurate support from our Stock Wise specialists</li>
        <li>Save time learning how Stock Wise works</li>
        <li>Discover how Stock Wise can streamline your company’s inventory operations</li>
        <li>Easily see if Stock Wise is the right fit for your business</li>
      </ul>

      <h3>Contact Us Today</h3>
    </div>

    <div class="right-side">
      <h2>Contact Us</h2>
      <form>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>

        <label for="phone">Phone Number</label>
        <input 
          type="tel" 
          id="phone" 
          name="phone" 
          placeholder="e.g. 09123456789" 
          pattern="[0-9]{11}" 
          maxlength="11" 
          required
        >

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="inquiry">Inquiry</label>
        <textarea id="inquiry" name="inquiry" placeholder="Write your message here..." required></textarea>

        <button type="submit">SUBMIT</button>
      </form>
    </div>
  </main>

  <footer>
    <p>Copyright © 2025 StockWise. All Rights Reserved.</p>
  </footer>

  <!-- JS -->
  <script src="{{ asset('assets/js/top/contact.js') }}"></script>
</body>
</html>
