/* ==================== PENJUALAN ==================== */
function populateSaleProductDropdown() {
    const select = document.getElementById('saleProductSelect');
    const currentVal = select.value;
    select.innerHTML = `<option value="">-- Pilih Produk --</option>` + appState.products.map(p => `
        <option value="${p.id}" data-price="${p.sell_price}" data-cost="${p.cost_price}" data-stock="${p.stock}">
            ${escapeHtml(p.name)} (${formatRupiah(p.sell_price)} | Stok: ${p.stock})
        </option>
    `).join('');
    if (currentVal) select.value = currentVal;
    recalculateSale();
}

function adjustSaleQty(delta) {
    const input = document.getElementById('saleQtyInput');
    const next = Math.max(1, (parseInt(input.value, 10) || 1) + delta);
    input.value = next;
    recalculateSale();
}

function recalculateSale() {
    const select = document.getElementById('saleProductSelect');
    const opt = select.options[select.selectedIndex];
    const qty = Math.max(1, parseInt(document.getElementById('saleQtyInput').value, 10) || 1);

    if (!opt || !opt.value) {
        document.getElementById('saleStockHint').textContent = 'Stok tersedia: -';
        document.getElementById('saleTotalDisplay').textContent = 'Rp 0';
        document.getElementById('saleProfitDisplay').textContent = 'Rp 0';
        return;
    }

    const price = parseFloat(opt.dataset.price) || 0;
    const cost = parseFloat(opt.dataset.cost) || 0;
    const stock = parseInt(opt.dataset.stock, 10) || 0;

    document.getElementById('saleStockHint').textContent = `Stok tersedia: ${stock} unit`;
    document.getElementById('saleTotalDisplay').textContent = formatRupiah(price * qty);
    document.getElementById('saleProfitDisplay').textContent = formatRupiah((price - cost) * qty);
}

function renderSalesHistory() {
    const container = document.getElementById('salesHistoryList');
    if (appState.sales.length === 0) {
        container.innerHTML = `<div class="field-hint">Belum ada riwayat penjualan.</div>`;
        return;
    }
    container.innerHTML = appState.sales.map(s => `
        <div class="tx-item">
            <div class="tx-info">
                <div class="tx-title">${escapeHtml(s.product_name)} (${s.qty}x)</div>
                <div class="tx-meta">${s.invoice_code} • ${s.payment_method} • ${formatDateTime(s.created_at)}</div>
            </div>
            <div class="tx-amount">
                <div class="text-green">${formatRupiah(s.total_amount)}</div>
                <small class="tx-meta">Laba ${formatRupiah(s.gross_profit)}</small>
            </div>
        </div>
    `).join('');
}
