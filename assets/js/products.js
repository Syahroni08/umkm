/* ==================== PRODUK & STOK ==================== */
function updateProductProfitPreview() {
    const cost = Number(document.getElementById('prodCost').value) || 0;
    const additionalCost = Number(document.getElementById('prodAdditionalCost').value) || 0;
    const sellPrice = Number(document.getElementById('prodSell').value) || 0;
    const grossProfit = sellPrice - cost;
    const netProfit = grossProfit - additionalCost;

    document.getElementById('prodGrossProfitPreview').textContent = formatRupiah(grossProfit);
    document.getElementById('prodNetProfitPreview').textContent = formatRupiah(netProfit);
    document.getElementById('prodProfitWarning').classList.toggle(
        'hidden',
        !(sellPrice > 0 && cost + additionalCost >= sellPrice)
    );
}

function renderProducts() {
    const keyword = (document.getElementById('productSearchInput').value || '').toLowerCase();
    const container = document.getElementById('productsListContainer');

    const filtered = appState.products.filter(p => p.name.toLowerCase().includes(keyword));
    if (filtered.length === 0) {
        container.innerHTML = `<div class="section-card field-hint">Produk tidak ditemukan.</div>`;
        return;
    }

    container.innerHTML = filtered.map(p => {
        const grossProfit = parseFloat(p.sell_price) - parseFloat(p.cost_price);
        const netProfit = grossProfit - parseFloat(p.additional_cost || 0);
        const isLow = parseInt(p.stock, 10) <= parseInt(p.min_stock, 10);
        return `
            <div class="product-card ${isLow ? 'low-stock' : ''}">
                <div class="prod-card-top">
                    <div class="prod-name">${escapeHtml(p.name)}</div>
                    <span class="stock-pill ${isLow ? 'warn' : ''}">
                        ${isLow ? '⚠ Stok Menipis: ' : 'Stok: '}${p.stock}
                    </span>
                </div>
                <div class="prod-price-grid">
                    <div>
                        <small>Harga Modal</small>
                        <strong>${formatRupiah(p.cost_price)}</strong>
                    </div>
                    <div>
                        <small>Harga Jual</small>
                        <strong>${formatRupiah(p.sell_price)}</strong>
                    </div>
                    <div>
                        <small>Laba Kotor / Unit</small>
                        <strong class="text-green">${formatRupiah(grossProfit)}</strong>
                    </div>
                    <div>
                        <small>Laba Bersih / Unit</small>
                        <strong>${formatRupiah(netProfit)}</strong>
                    </div>
                </div>
                <div class="prod-card-actions">
                    <button type="button" class="btn-card-edit" onclick="openProductModal(${p.id})">Edit Produk</button>
                    <button type="button" class="btn-card-del" onclick="deleteProduct(${p.id}, '${escapeHtml(p.name)}')">Hapus</button>
                </div>
            </div>
        `;
    }).join('');
}

function openProductModal(id = null) {
    const form = document.getElementById('productForm');
    form.reset();
    document.getElementById('prodId').value = '';
    document.getElementById('productModalTitle').textContent = 'Tambah Produk Baru';

    if (id) {
        const p = appState.products.find(item => Number(item.id) === Number(id));
        if (p) {
            document.getElementById('productModalTitle').textContent = 'Edit Produk';
            document.getElementById('prodId').value = p.id;
            document.getElementById('prodName').value = p.name;
            document.getElementById('prodCost').value = p.cost_price;
            document.getElementById('prodAdditionalCost').value = p.additional_cost || 0;
            document.getElementById('prodSell').value = p.sell_price;
            document.getElementById('prodStock').value = p.stock;
            document.getElementById('prodMinStock').value = p.min_stock;
        }
    }
    updateProductProfitPreview();
    document.getElementById('productModalBackdrop').classList.remove('hidden');
}

async function deleteProduct(id, name) {
    if (!confirm(`Hapus produk "${name}"?`)) return;
    try {
        const fd = new FormData();
        fd.append('action', 'delete_product');
        fd.append('id', id);

        const res = await fetch('api/handler.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        showToast(data.message);
        await loadBootstrap();
    } catch (err) {
        showToast(err.message);
    }
}
