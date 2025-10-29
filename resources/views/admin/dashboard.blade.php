<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('FAVICON.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard</title>

    {{-- Vite CSS --}}
    @vite('resources/css/admin-dashboard.css')

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=MuseoModerno:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

    <!-- ===== TOPBAR ===== -->
    <header class="topbar">
        <div class="logo">
            <h2 style="font-family: 'MuseoModerno', sans-serif;">STOCKWISE</h2>
        </div>
        <nav class="nav-links">
            <a href="#">HOME</a>
            <a href="#">ABOUT US</a>
            <a href="#">CONTACT US</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit" style="background:none; border:none; color:#d00; cursor:pointer;">
                🚪 Log out
            </button>
        </form>
    </header>

    <!-- === MAIN CONTENT === -->
    <main class="main">
        <section class="dashboard">
            <div class="dashboard-summary">
                <div class="card red">
                    <h3>Today's Adjustments</h3>
                    <p class="value">24</p>
                </div>
                <div class="card blue">
                    <h3>Export Stocks</h3>
                    <p class="value">8</p>
                </div>
                <div class="card yellow">
                    <h3>Pending Reviews</h3>
                    <p class="value">3</p>
                </div>
                <button class="new-adjustment-btn" id="newAdjustmentBtn">+ New Adjustment</button>
            </div>

            <div class="stock-history">
                <h2>Stock Adjustment History</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Adjustment Type</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Value</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="history-body">
                        <tr>
                            <td colspan="8" style="text-align:center;">No records found</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- === Modal === -->
    <div class="modal-overlay hidden" id="modalOverlay"></div>
    <div class="modal hidden" id="adjustmentModal">
        <h2>Stock Adjustment</h2>
        <form id="adjustmentForm">
            <label for="productSelect">Product</label>
            <select id="productSelect" required>
                <option value="">Select a product...</option>
                <option value="Product A" data-stock="100" data-price="50">Product A</option>
                <option value="Product B" data-stock="200" data-price="75">Product B</option>
                <option value="Product C" data-stock="150" data-price="100">Product C</option>
            </select>

            <label for="adjustmentType">Adjustment Type</label>
            <select id="adjustmentType" required>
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
            <input type="text" id="totalValue" readonly value="₱0.00">

            <label for="reason">Reason / Notes</label>
            <textarea id="reason" placeholder="Enter reason for adjustment..."></textarea>

            <div class="impact-summary">
                <p>Current Stock: <span id="currentStock">--</span></p>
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
        <p>Copyright © {{ date('Y') }} StockWise. All Rights Reserved.</p>
    </footer>

    {{-- Vite JS --}}
    @vite('resources/js/admin-dashboard.js')

</body>
</html>
