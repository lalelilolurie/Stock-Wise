document.addEventListener("DOMContentLoaded", function () {
    const stockInSelect = document.getElementById("stock-in-select");
    const stockOutSelect = document.getElementById("stock-out-select");

    let stockInChart = new Chart(document.getElementById("stockInChart").getContext("2d"), {
        type: 'bar',
        data: { labels: [], datasets: [{ label: 'Stock In', data: [], backgroundColor: 'rgba(54, 162, 235, 0.6)' }] },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    let stockOutChart = new Chart(document.getElementById("stockOutChart").getContext("2d"), {
        type: 'bar',
        data: { labels: [], datasets: [{ label: 'Stock Out', data: [], backgroundColor: 'rgba(255, 99, 132, 0.6)' }] },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    function fetchStockData(productId, chart, type) {
        if (!productId) return;

        fetch(`/admin/dashboard/stock-data?product_id=${productId}`)
        .then(res => res.json())
        .then(data => {
            chart.data.labels = data[type].map((_, i) => `Entry ${i + 1}`);
            chart.data.datasets[0].data = data[type];
            chart.update();
        });
    }

    stockInSelect.addEventListener("change", function () {
        fetchStockData(this.value, stockInChart, 'stockIn');
    });

    stockOutSelect.addEventListener("change", function () {
        fetchStockData(this.value, stockOutChart, 'stockOut');
    });

// Stock In filter
document.getElementById("filter-in").addEventListener("click", function () {
    const productId = document.getElementById("stock-in-select").value;
    const week = document.getElementById("week-in").value;

    if (!productId || !week) return alert("Select product and week!");

    fetch(`/admin/dashboard/stock-data?product_id=${productId}&week=${week}`)
        .then(res => res.json())
        .then(data => {
            stockInChart.data.labels = data.stockIn.map((_, i) => `Entry ${i + 1}`);
            stockInChart.data.datasets[0].data = data.stockIn;
            stockInChart.update();
        });
});

// Stock Out filter
document.getElementById("filter-out").addEventListener("click", function () {
    const productId = document.getElementById("stock-out-select").value;
    const week = document.getElementById("week-out").value;

    if (!productId || !week) return alert("Select product and week!");

    fetch(`/admin/dashboard/stock-data?product_id=${productId}&week=${week}`)
        .then(res => res.json())
        .then(data => {
            stockOutChart.data.labels = data.stockOut.map((_, i) => `Entry ${i + 1}`);
            stockOutChart.data.datasets[0].data = data.stockOut;
            stockOutChart.update();
        });
});

});

document.addEventListener("DOMContentLoaded", function () {
    // Product search
    const productSearch = document.getElementById("product-search");
    const productList = document.getElementById("product-list").getElementsByTagName("li");

    productSearch.addEventListener("input", function () {
        const filter = this.value.toLowerCase();
        Array.from(productList).forEach(li => {
            li.style.display = li.textContent.toLowerCase().includes(filter) ? "list-item" : "none";
        });
    });

    // Supplier search
    const supplierSearch = document.getElementById("supplier-search");
    const supplierList = document.getElementById("supplier-list").getElementsByTagName("li");

    supplierSearch.addEventListener("input", function () {
        const filter = this.value.toLowerCase();
        Array.from(supplierList).forEach(li => {
            li.style.display = li.textContent.toLowerCase().includes(filter) ? "list-item" : "none";
        });
    });
});
