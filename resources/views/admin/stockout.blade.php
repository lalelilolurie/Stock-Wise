<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/FAVICON.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Stock Out</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/admin/stockout.css') }}">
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
                <a href="/admin/dashboard"><img src="{{ asset('assets/images/Dashboard.png') }}" alt="Dashboard Icon"> Dashboard</a>
                <a href="/admin/products"><img src="{{ asset('assets/images/Product.png') }}" alt="Products Icon"> Products</a>
                <a href="/admin/suppliers"><img src="{{ asset('assets/images/Supplier.png') }}" alt="Supplier Icon"> Suppliers</a>
                <a href="/admin/stockin"><img src="{{ asset('assets/images/Stock In.png') }}" alt="Stock In Icon"> Stock In</a>
                <a href="/admin/stockout" class="active"><img src="{{ asset('assets/images/Stock Out.png') }}" alt="Stock Out Icon"> Stock Out</a>
                <a href="{{ route('logout') }}" class="logout"><img src="{{ asset('assets/images/Logout.png') }}" alt="Logout Icon"> Log out</a>
            </nav>
        </aside>

        <!-- === MAIN CONTENT === -->
        <main class="main">
            <div class="dashboard">
                    <!-- Stock Out Card -->
                    <div class="card chart">
                        <div class="header">
                            <h1>Stock Out</h1>
                            <select class="filter" id="stock-out-product">
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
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

            </div>

            <footer>
                <p>Copyright © 2025 StockWise. All Rights Reserved.</p>
            </footer>
        </main>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/admin/stockout.js') }}"></script>
</body>
</html>
