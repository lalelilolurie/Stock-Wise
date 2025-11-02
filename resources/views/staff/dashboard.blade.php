<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff | Dashboard</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/staff/dashboard.css') }}">
</head>
<body>
  <!-- ===== TOPBAR ===== -->
  <header class="topbar">
    <div class="logo"><img src="{{ asset('assets/images/PRIMARY-NO-BG.png') }}" alt="StockWise Logo"></div>
    <nav class="nav-links">
      <a href="{{ route('home') }}">HOME</a>
      <a href="{{ route('about') }}">ABOUT US</a>
      <a href="{{ route('contact') }}">CONTACT US</a>
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="logout">
      @csrf
      <button type="submit">
        <img src="{{ asset('assets/images/PinkLogout.png') }}" alt="Logout Icon"> Log out
      </button>
    </form>
  </header>

  <!-- MAIN -->
  <main class="main">
    <section class="dashboard">
      <div class="dashboard-summary">
        <div class="card red"><h3>Today's Adjustments</h3><p class="value" id="todaysAdjustments">0</p></div>
        <div class="card blue"><h3>Export Stocks</h3><p class="value" id="exportStocks">0</p></div>
        <button class="new-adjustment-btn" id="newAdjustmentBtn"><img src="{{ asset('assets/images/Add.png') }}" alt="Add"> New Adjustment</button>
      </div>

      <div class="stock-history">
        <h2>Stock Adjustment History</h2>
        <table>
          <thead>
            <tr>
              <th>Date</th><th>Product</th><th>Adjustment Type</th><th>Quantity</th>
              <th>Unit Price</th><th>Total Value</th><th>Reason</th><th>Status</th>
            </tr>
          </thead>
          <tbody id="history-body">
            <tr><td colspan="8" style="text-align:center;">No records found</td></tr>
        </tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- MODAL -->
  <div class="modal-overlay hidden" id="modalOverlay"></div>
  <div class="modal hidden" id="adjustmentModal">
    <h2>Stock Adjustment</h2>
    <form id="adjustmentForm">
      <label for="productSelect">Product</label>
      <select id="productSelect" required>
        <option value="" disabled selected>Select a product</option>
        @foreach($products as $product)
          <option value="{{ $product->id }}">{{ $product->productname }}</option>
        @endforeach
      </select>

      <label for="adjustmentType">Adjustment Type</label>
      <select id="adjustmentType" required>
        <option value="" disabled selected>Select adjustment type</option>
        <option value="Export/Sale">Export</option>
        <option value="Damage">Damage</option>
        <option value="Loss">Loss</option>
        <option value="Return">Return</option>
        <option value="Manual Adjustment">Manual Adjustment</option>
      </select>

      <div class="inputs-row">
        <label>Quantity</label>
        <input type="number" id="quantity" min="0" value="0" required>
        <label>Unit Price</label>
        <input type="number" id="unitPrice" min="0" value="0" required>
      </div>

      <label>Total Value</label>
      <input type="text" id="valueImpact" readonly value="₱0.00">

      <label for="reason">Reason / Notes</label>
      <textarea id="reason"></textarea>

      <div class="impact-summary">
        <p>Current Stock: <span id="currentStock" data-stock="0">--</span></p>
        <p>After Adjustment: <span id="afterStock">--</span></p>
        <p>Value Impact: <span id="valueImpact">₱-0.00</span></p>
      </div>

      <div class="modal-actions">
        <button type="button" id="cancelBtn">Cancel</button>
        <button type="submit" id="processBtn">Process Adjustment</button>
      </div>
    </form>
  </div>

  <footer>
    <p>Copyright © 2025 StockWise. All Rights Reserved.</p>
  </footer>

  <!-- JS -->
  <script src="{{ asset('assets/js/staff/dashboard.js') }}"></script>
</body>
</html>
