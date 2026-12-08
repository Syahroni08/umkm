/* ==================== PENJUALAN ==================== */
function populateSaleProductDropdown() {
    const select = document.getElementById('saleProductSelect');
    const currentVal = select.value;
    select.innerHTML = `<option value="">-- Pilih Produk --</option>` + appState.products.map(p => `
        <option value="${p.id}" data-price="${p.sell_price}" data-cost="${p.cost_price}" data-additional-cost="${p.additional_cost || 0}" data-stock="${p.stock}">
            ${escapeHtml(p.name)} (${formatRupiah(p.sell_price)} | Stok: ${p.stock})
        </option>
    `).join('');
    if (currentVal) select.value = currentVal;
    renderSaleProductPicker();
    recalculateSale();
}

function renderSaleProductPicker() {
    const list = document.getElementById('saleProductOptions');
    const search = (document.getElementById('saleProductSearch').value || '').trim().toLowerCase();
    const products = appState.products.filter((product) => product.name.toLowerCase().includes(search));
    list.innerHTML = products.length ? products.map((product) => `
        <button type="button" class="sale-product-option" role="option" aria-selected="${Number(document.getElementById('saleProductSelect').value) === Number(product.id)}" onclick="selectSaleProduct(${Number(product.id)})">
            <span>${escapeHtml(product.name)}</span>
            <small>${formatRupiah(product.sell_price)} · Stok: ${product.stock}</small>
        </button>
    `).join('') : '<div class="sale-product-empty">Produk tidak ditemukan.</div>';

    const selected = appState.products.find((product) => Number(product.id) === Number(document.getElementById('saleProductSelect').value));
    document.getElementById('saleProductSelectedName').textContent = selected
        ? `${selected.name} (${formatRupiah(selected.sell_price)} | Stok: ${selected.stock})`
        : '-- Pilih Produk --';
}

function toggleSaleProductMenu(forceOpen = null) {
    const menu = document.getElementById('saleProductMenu');
    const trigger = document.getElementById('saleProductTrigger');
    const shouldOpen = forceOpen === null ? menu.classList.contains('hidden') : forceOpen;
    menu.classList.toggle('hidden', !shouldOpen);
    trigger.setAttribute('aria-expanded', String(shouldOpen));
    if (shouldOpen) {
        renderSaleProductPicker();
        document.getElementById('saleProductSearch').focus();
    }
}

function selectSaleProduct(productId) {
    const select = document.getElementById('saleProductSelect');
    select.value = String(productId);
    document.getElementById('saleProductSearch').value = '';
    renderSaleProductPicker();
    toggleSaleProductMenu(false);
    select.dispatchEvent(new Event('change', { bubbles: true }));
}

function bindSaleProductPicker() {
    const picker = document.getElementById('saleProductPicker');
    document.getElementById('saleProductTrigger').addEventListener('click', () => toggleSaleProductMenu());
    document.getElementById('saleProductSearch').addEventListener('input', renderSaleProductPicker);
    document.addEventListener('click', (event) => {
        if (!picker.contains(event.target)) toggleSaleProductMenu(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') toggleSaleProductMenu(false);
    });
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
        document.getElementById('saleNetProfitDisplay').textContent = 'Rp 0';
        return;
    }

    const price = parseFloat(opt.dataset.price) || 0;
    const cost = parseFloat(opt.dataset.cost) || 0;
    const additionalCost = parseFloat(opt.dataset.additionalCost) || 0;
    const stock = parseInt(opt.dataset.stock, 10) || 0;

    document.getElementById('saleStockHint').textContent = `Stok tersedia: ${stock} unit`;
    document.getElementById('saleTotalDisplay').textContent = formatRupiah(price * qty);
    document.getElementById('saleProfitDisplay').textContent = formatRupiah((price - cost) * qty);
    document.getElementById('saleNetProfitDisplay').textContent = formatRupiah((price - cost - additionalCost) * qty);
}

function renderSalesHistory() {
    const container = document.getElementById('salesHistoryList');
    if (appState.sales.length === 0) {
        container.innerHTML = `<div class="field-hint">Belum ada riwayat penjualan.</div>`;
        return;
    }
    container.innerHTML = appState.sales.map(s => {
        const isProductSale = Boolean(s.product_id);
        const grossProfit = Number(s.gross_profit) || 0;
        const netProfit = grossProfit - ((Number(s.unit_additional_cost) || 0) * (Number(s.qty) || 0));
        const profitDetails = isProductSale
            ? `<small class="tx-meta">Kotor ${formatRupiah(grossProfit)} · Bersih ${formatRupiah(netProfit)}</small>`
            : '<small class="tx-meta">Laba produk tidak dihitung</small>';
        return `
            <div class="tx-item">
                <div class="tx-info">
                    <div class="tx-title">${escapeHtml(s.product_name)} (${s.qty}x)</div>
                    <div class="tx-meta">${s.invoice_code} · ${s.payment_method} · ${formatDateTime(s.created_at)}</div>
                </div>
                <div class="tx-amount">
                    <div class="text-green">${formatRupiah(s.total_amount)}</div>
                    ${profitDetails}
                </div>
            </div>
        `;
    }).join('');
}
