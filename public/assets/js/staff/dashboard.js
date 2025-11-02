document.addEventListener('DOMContentLoaded', () => {
    const historyBody = document.getElementById('history-body');
    const newBtn = document.getElementById('newAdjustmentBtn');
    const modal = document.getElementById('adjustmentModal');
    const overlay = document.getElementById('modalOverlay');
    const cancelBtn = document.getElementById('cancelBtn');
    const form = document.getElementById('adjustmentForm');

    const productSelect = document.getElementById('productSelect');
    const adjustmentTypeSelect = document.getElementById('adjustmentType');
    const quantityInput = document.getElementById('quantity');
    const unitPriceInput = document.getElementById('unitPrice');
    const currentStockSpan = document.getElementById('currentStock');
    const afterStockSpan = document.getElementById('afterStock');
    const valueImpactSpan = document.getElementById('valueImpact');
    const reasonInput = document.getElementById('reason');

    const todaysAdjustments = document.getElementById('todaysAdjustments');
    const exportStocks = document.getElementById('exportStocks');

    // ===== Hardcoded prices for products =====
    const hardcodedPrices = {
        'Universal Skin Tint SPF 30': 550,
        'Colourtint': 350,
        'Matte Two Way Cake': 200,
        'SkinWhite Classic Whitening Lotion SPF20': 95,
        'Brightening Facial Cream': 150,
        'Intense Color Liquid Eyeshadow': 200,
        'Unitone Neuro Cream 50 ml': 200
    };

    // ===== Modal open/close =====
    newBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        overlay.classList.remove('hidden');
    });

    cancelBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', closeModal);

    function closeModal() {
        modal.classList.add('hidden');
        overlay.classList.add('hidden');
        form.reset();
        currentStockSpan.textContent = '--';
        afterStockSpan.textContent = '--';
        valueImpactSpan.textContent = '₱-0.00';
        unitPriceInput.readOnly = false;
    }

    // ===== Update totals =====
    function updateTotals() {
        const qty = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(unitPriceInput.value) || 0;
        const totalValue = qty * price;

        valueImpactSpan.textContent = `₱${totalValue.toFixed(2)}`;

        const current = parseFloat(currentStockSpan.dataset.stock) || 0;
        const after = (adjustmentTypeSelect.value === 'Return' || adjustmentTypeSelect.value === 'Manual Adjustment')
            ? current + qty
            : current - qty;

        afterStockSpan.textContent = after;
    }

    quantityInput.addEventListener('input', updateTotals);
    adjustmentTypeSelect.addEventListener('change', updateTotals);
    unitPriceInput.addEventListener('input', updateTotals);

    // ===== Set unit price and current stock when product selected =====
    productSelect.addEventListener('change', () => {
        const productId = productSelect.value;
        const productName = productSelect.options[productSelect.selectedIndex].text;

        // Hardcoded price
        unitPriceInput.value = hardcodedPrices[productName] ?? 150;
        unitPriceInput.readOnly = true;

        if (!productId) return;

        // Get current stock
        fetch(`/staff/product-stock?product_id=${productId}`)
            .then(res => res.json())
            .then(data => {
                currentStockSpan.textContent = data.currentStock ?? 0;
                currentStockSpan.dataset.stock = data.currentStock ?? 0;
                updateTotals();
            });
    });

    // ===== Submit adjustment =====
    form.addEventListener('submit', e => {
        e.preventDefault();
        const data = {
            product_id: productSelect.value,
            adjustment_type: adjustmentTypeSelect.value,
            quantity: parseFloat(quantityInput.value),
            unit_price: parseFloat(unitPriceInput.value),
            reason: reasonInput.value
        };

        fetch('/staff/adjustment', {
            method: 'POST',
            headers: {
                'Content-Type':'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(resp => {
            alert(resp.message);
            closeModal();
            loadHistory();
            loadSummary();
        })
        .catch(err => console.error(err));
    });

    // ===== Load Stock Adjustment History =====
    function loadHistory() {
        fetch('/staff/history')
            .then(res => res.json())
            .then(data => {
                historyBody.innerHTML = '';
                if (!data || data.length === 0) {
                    historyBody.innerHTML = `<tr><td colspan="8" style="text-align:center;">No records found</td></tr>`;
                    return;
                }
                data.forEach(item => {
                    historyBody.innerHTML += `
                        <tr>
                            <td>${item.date}</td>
                            <td>${item.product ?? item.product_id}</td>
                            <td>${item.type ?? item.adjustment_type}</td>
                            <td>${item.quantity}</td>
                            <td>₱${parseFloat(item.unit_price).toFixed(2)}</td>
                            <td>₱${(item.quantity * item.unit_price).toFixed(2)}</td>
                            <td>${item.reason ?? '-'}</td>
                            <td>${item.status ?? 'Completed'}</td>
                        </tr>
                    `;
                });
            });
    }

    // ===== Load summary cards =====
    function loadSummary() {
        fetch('/staff/history')
            .then(res => res.json())
            .then(data => {
                const today = new Date().toISOString().split('T')[0];
                let adjustments = 0, exports = 0;
                data.forEach(item => {
                    if (item.date === today) adjustments++;
                    if ((item.type ?? item.adjustment_type) === 'Export/Sale') exports += parseFloat(item.quantity);
                });
                todaysAdjustments.textContent = adjustments;
                exportStocks.textContent = exports;
            });
    }

    loadHistory();
    loadSummary();
});
