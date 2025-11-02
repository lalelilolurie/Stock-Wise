<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin | Dashboard</title>

  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('assets/css/admin/dashboard.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=MuseoModerno:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <!-- ===== TOPBAR ===== -->
  <header class="topbar">
    <div class="logo">
      <img src="{{ asset('assets/images/PRIMARY-NO-BG.png') }}" alt="StockWise Logo">
    </div>
    <nav class="nav-links">
        <a href="{{ route('home') }}">HOME</a>
        <a href="{{ route('about') }}">ABOUT US</a>
        <a href="{{ route('contact') }}">CONTACT US</a>
    </nav>
  </header>

  <!-- ===== MAIN LAYOUT ===== -->
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <nav>
        <a href="/admin/dashboard" class="active"><img src="{{  asset('assets/images/Dashboard.png') }}" alt="Dashboard Icon"> Dashboard</a>
        <a href="/admin/products"><img src="{{  asset('assets/images/Product.png') }}" alt="Products Icon"> Products</a>
        <a href="/admin/suppliers"><img src="{{  asset('assets/images/Supplier.png') }}" alt="Supplier Icon"> Suppliers</a>
        <a href="{{ route('logout') }}" class="logout"><img src="{{  asset('assets/images/Logout.png') }}" alt="Logout Icon"> Log out</a>
      </nav>
    </aside>

    <!-- === MAIN CONTENT === -->
    <main class="main">
      <div class="dashboard">
        <!-- Top Cards: Total Stocks, Products, Suppliers -->
        <div class="cards-row top-cards">
          <div class="card total-stocks">
              <h1 id="total-stock">{{ $totalStocks }}</h1>
              <p>Qty</p>
              <span>Total Stocks</span>
          </div>
          <div class="card products">
              <div class="header">
                  <h3>Products ({{ $products->count() }})</h3>
                  <div class="search-container product">
                      <input type="text" id="product-search" placeholder="Search Product">
                      <img src="{{  asset('assets/images/Search.png') }}" alt="Search">
                  </div>
              </div>
              <ul id="product-list">
                  @foreach($products as $product)
                      <li>{{ $product->productname }}</li>
                  @endforeach
              </ul>
          </div>

          <div class="card supplier">
              <div class="header">
                  <h3>Suppliers ({{ $suppliers->count() }})</h3>
                  <div class="search-container supplier">
                      <input type="text" id="supplier-search" placeholder="Search Supplier">
                      <img src="{{ asset('assets/images/Search.png') }}" alt="Search">
                  </div>
              </div>
              <ul id="supplier-list">
                  @foreach($suppliers as $supplier)
                      <li>{{ $supplier->suppliername }}</li>
                  @endforeach
              </ul>
          </div>
        </div>

        <!-- Stock In & Stock Out Cards (Horizontal) -->
        <div class="cards-stock-row">
          <!-- Stock In Card -->
          <div class="card stock-in">
            <div class="header">
              <h3>Stock In</h3>
              <select class="filter" id="stock-in-select">
                  <option value="">Select Product</option>
                  @foreach($products as $product)
                      <option value="{{ $product->id }}">{{ $product->productname }}</option>
                  @endforeach
              </select>
            </div>
            <div class="chart-container">
              <div class="chart-header">
                <label for="week-in">Select Week:</label>
                <input type="week" id="week-in">
                <button id="filter-in">Apply</button>
              </div>
              <canvas id="stockInChart"></canvas>
            </div>
          </div>

          <!-- Stock Out Card -->
          <div class="card stock-out">
            <div class="header">
              <h3>Stock Out</h3>
              <select class="filter" id="stock-out-select">
                  <option value="">Select Product</option>
                  @foreach($products as $product)
                      <option value="{{ $product->id }}">{{ $product->productname }}</option>
                  @endforeach
              </select>
            </div>
            <div class="chart-container">
              <div class="chart-header">
                <label for="week-out">Select Week:</label>
                <input type="week" id="week-out">
                <button id="filter-out">Apply</button>
              </div>
              <canvas id="stockOutChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Other Charts -->
        <div class="charts-row">
          <!-- Add other charts here if needed -->
        </div>

      </div>

      <footer>
        <p>Copyright © 2025 StockWise. All Rights Reserved.</p>
      </footer>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="{{ asset('assets/js/admin/dashboard.js') }}"></script>
</body>
</html>
