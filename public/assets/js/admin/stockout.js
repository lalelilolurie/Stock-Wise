document.addEventListener('DOMContentLoaded', () => {
    const productSelect = document.getElementById('stock-out-product');
    const weekInput = document.getElementById('week-out');
    const filterBtn = document.getElementById('filter-out');
    const ctx = document.getElementById('stockOutChart').getContext('2d');

    let stockOutChart;

    // === Initialize Chart ===
    function initChart(labels = [], data = []) {
        if (stockOutChart) {
            stockOutChart.destroy();
        }

        stockOutChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Stock Out Quantity',
                    data: data,
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    // === Fetch Stock Out Data ===
    async function fetchStockOutData() {
        const productId = productSelect.value;
        const week = weekInput.value;

        if (!productId || !week) {
            alert('Please select both product and week.');
            return;
        }

        try {
            const response = await fetch(`/admin/stockout/fetch?product_id=${productId}&week=${week}`);
            const result = await response.json();

            if (result.error) {
                alert(result.error);
                return;
            }

            initChart(result.labels, result.data);
        } catch (error) {
            console.error('Error fetching stock out data:', error);
            alert('Failed to load data.');
        }
    }

    // === Event Listeners ===
    filterBtn.addEventListener('click', fetchStockOutData);

    // Optional: auto load when product changes
    productSelect.addEventListener('change', fetchStockOutData);
});
