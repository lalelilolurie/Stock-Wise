<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | StockWise</title>
  
  @vite('resources/css/dashboard.css')
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=MuseoModerno:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="logo">
      <h2 style="font-family: 'MuseoModerno', sans-serif;">STOCKWISE</h2>
    </div>

    <nav class="nav-links">
      <a href="#">HOME</a>
      <a href="#">ABOUT US</a>
      <a href="#">CONTACT US</a>
    </nav>
  </header>

  <!-- MAIN LAYOUT -->
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="user-profile">
        <div class="user-placeholder">
          <span>👤</span>
        </div>
        <span>{{ session('user_name', 'User') }}</span>
        <a href="#">
          <span>→</span>
        </a>
      </div>

      <nav>
        <a href="{{ route('staff.dashboard') }}" class="active">📊 Dashboard</a>
        <a href="#">📦 Products</a>
        <a href="#">⬆ Stock In</a>
        <a href="#">⬇ Stock Out</a>
        <a href="#">📁 Reports</a>
        <a href="#">🧾 Purchase Order</a>
        <a href="#">🚚 Supplier</a>
        <a href="#">📜 Delivery History</a>
      </nav>

      <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit" style="background:none; border:none; color:#d00; cursor:pointer;">
          🚪 Log out
        </button>
      </form>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
      <div class="dashboard">
        <!-- Top Section -->
        <div class="charts-row">
          <div class="card chart">
            <h3>Purchase Orders By Status</h3>
            <canvas id="statusChart"></canvas>
          </div>

          <div class="card chart">
            <h3>Delivery Hours Per Day</h3>
            <canvas id="deliveryChart"></canvas>
          </div>
        </div>

        <!-- Middle Section -->
        <div class="cards-row">
          <div class="card total-stocks">
            <h1>0</h1>
            <p>Qty</p>
            <span>Total Stocks</span>
          </div>

          <div class="card products">
            <div class="header">
              <h3>Products</h3>
              <input type="text" placeholder="Search...">
            </div>
            <p>No data available</p>
          </div>
        </div>

        <!-- Bottom Section -->
        <div class="charts-row">
          <div class="card chart">
            <h3>Stock In</h3>
            <canvas id="stockInChart"></canvas>
          </div>

          <div class="card chart">
            <h3>Stock Out</h3>
            <canvas id="stockOutChart"></canvas>
          </div>
        </div>
      </div>

      <footer>
        <p>Copyright © {{ date('Y') }} StockWise. All Rights Reserved.</p>
      </footer>
    </main>
  </div>

  <script src="{{ asset('dashboard-charts.js') }}"></script>

  <script>
    // Fade-out transition
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
        e.preventDefault();
        document.body.classList.add('fade-out');
        setTimeout(() => (window.location.href = href), 400);
      });
    });
  </script>
</body>
</html>
