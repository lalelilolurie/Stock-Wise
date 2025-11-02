<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products | StockWise</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('assets/css/admin/products.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=MuseoModerno:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

  <!-- TOPBAR -->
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

  <!-- MAIN LAYOUT -->
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <nav>
        <a href="/admin/dashboard"><img src="{{  asset('assets/images/Dashboard.png') }}" alt="Dashboard Icon"> Dashboard</a>
        <a href="/admin/products" class="active"><img src="{{  asset('assets/images/Product.png') }}" alt="Products Icon"> Products</a>
        <a href="/admin/suppliers"><img src="{{  asset('assets/images/Supplier.png') }}" alt="Supplier Icon"> Suppliers</a>
        <a href="{{ route('logout') }}" class="logout"><img src="{{  asset('assets/images/Logout.png') }}" alt="Logout Icon"> Log out</a>
      </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
      <div class="main-content">
        <h1>Products</h1>

        <div class="product-section">
          <div class="product-header">
            <h2><img src="{{ asset('assets/images/List.png') }}" alt="List"> List of Products</h2>
            <button class="add-product-btn">
              <img src="{{ asset('assets/images/Add.png') }}" alt="Add"> ADD PRODUCT
            </button>
          </div>

          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>PRODUCT NAME</th>
                <th>STOCK</th>
                <th>DESCRIPTION</th>
                <th>SUPPLIER</th>
                <th>DATE</th>
                <th>ACTION</th>
              </tr>
            </thead>
            <tbody></tbody> <!-- JS will populate this -->
          </table>
        </div>
      </div>

      <footer>
        <p>Copyright © 2025 StockWise. All Rights Reserved.</p>
      </footer>
    </main>
  </div>

  {{-- JS --}}
  <script src="{{ asset('assets/js/admin/products.js') }}"></script>
</body>
</html>
