document.addEventListener('DOMContentLoaded', () => {
    const productSelect = document.getElementById('stock-in-product');
    const weekInput = document.getElementById('week-in');
    const filterBtn = document.getElementById('filter-in');
    const ctx = document.getElementById('stockInChart').getContext('2d');

    let stockInChart;

    // === INITIAL CHART ===
    function initChart(data = [], labels = []) {
        if (stockInChart) stockInChart.destroy(); // reset old chart

        stockInChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Stock In Quantity',
                    data: data,
                    borderWidth: 1,
                    backgroundColor: 'rgba(0, 128, 255, 0.6)',
                    borderColor: 'rgba(0, 128, 255, 1)'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: '#333',
                            font: {
                                family: 'Poppins',
                                size: 14
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#333' },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#333' },
                        grid: { color: '#ddd' }
                    }
                }
            }
        });
    }

    // === FETCH CHART DATA ===
    function fetchStockInData(productId, week) {
        if (!productId) {
            console.warn("No product selected.");
            initChart([], []);
            return;
        }

        // 🔹 make sure stockInDataUrl is available
        if (typeof stockInDataUrl === 'undefined') {
            console.error('Error: stockInDataUrl is not defined. Please define it in your Blade file.');
            return;
        }

        const params = new URLSearchParams();
        params.append('product_id', productId);
        if (week) params.append('week', week);

        fetch(`${stockInDataUrl}?${params.toString()}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(result => {
                if (result.success && Array.isArray(result.data)) {
                    const labels = result.data.map(item => item.date);
                    const values = result.data.map(item => item.total_quantity);
                    initChart(values, labels);
                } else {
                    console.warn("No data found for this selection.");
                    initChart([], []);
                }
            })
            .catch(err => {
                console.error('Error loading stock in data:', err);
                initChart([], []);
            });
    }

    // === APPLY FILTER BUTTON ===
    filterBtn.addEventListener('click', () => {
        const selectedProduct = productSelect.value;
        const selectedWeek = weekInput.value;
        fetchStockInData(selectedProduct, selectedWeek);
    });

    // === INITIAL EMPTY CHART ===
    initChart([], []);
});
