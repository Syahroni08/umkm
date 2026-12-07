let appState = {
    products: [],
    sales: [],
    cashFlows: [],
    lowStocks: [],
    settings: {},
    cashFilter: 'all',
    reportPeriod: 'daily',
    qrisRawDigits: ''
};

const formatRupiah = (num) => {
    const val = Math.round(Number(num) || 0);
    return 'Rp ' + val.toLocaleString('id-ID');
};

const formatCompactK = (num) => {
    const val = Number(num) || 0;
    if (val >= 1000000) return (val / 1000000).toFixed(1).replace('.0', '') + 'jt';
    if (val >= 1000) return Math.round(val / 1000) + 'rb';
    return val.toString();
};

document.addEventListener('DOMContentLoaded', () => {
    const now = new Date();
    document.getElementById('headerDate').textContent = now.toLocaleDateString('id-ID', {
        weekday: 'long', day: 'numeric', month: 'short', year: 'numeric'
    });

    bindForms();
    loadBootstrap();
});

async function loadBootstrap() {
    try {
        const res = await fetch('api/handler.php?action=get_bootstrap');
        if (res.status === 401) {
            window.location.href = 'login.php';
            return;
        }
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        appState.products = data.products;
        appState.sales = data.sales;
        appState.cashFlows = data.cash_flows;
        appState.lowStocks = data.low_stocks;
        appState.settings = data.settings;

        renderDashboard(data);
        populateSaleProductDropdown();
        renderSalesHistory();
        renderCashFlows();
        renderProducts();
        populateSettingsForm();
    } catch (err) {
        showToast('Gagal memuat data: ' + err.message);
    }
}

/* ==================== NAVIGASI ==================== */
function navigateTo(target) {
    document.querySelectorAll('.page-view').forEach(el => el.classList.remove('active'));
    const view = document.getElementById('view-' + target);
    if (view) view.classList.add('active');

    document.querySelectorAll('.nav-item').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.target === target);
    });

    if (target === 'laporan') {
        loadFinancialReport();
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* ==================== DASHBOARD ==================== */
function renderDashboard(data) {
    const m = data.metrics;
    document.getElementById('storeTitle').textContent = data.settings.store_name;
    document.getElementById('statSaldoKas').textContent = formatRupiah(m.saldo_kas);
    document.getElementById('statKasMasuk').textContent = formatRupiah(m.kas_masuk);
    document.getElementById('statKasKeluar').textContent = formatRupiah(m.kas_keluar);
    document.getElementById('statOmzet').textContent = formatRupiah(m.total_omzet);
    document.getElementById('statLabaKotor').textContent = formatRupiah(m.laba_kotor);
    document.getElementById('statLabaBersih').textContent = formatRupiah(m.laba_bersih);

    renderBarChart('dashboardChart', data.chart_7_days.map(r => ({
        label: r.tgl.slice(5),
        value: Number(r.omzet)
    })));

    const lowList = document.getElementById('dashboardLowStockList');
    document.getElementById('lowStockCount').textContent = data.low_stocks.length;
    if (data.low_stocks.length === 0) {
        lowList.innerHTML = `<div class="field-hint">Semua stok produk dalam kondisi aman.</div>`;
    } else {
        lowList.innerHTML = data.low_stocks.map(p => `
            <div class="tx-item">
                <div class="tx-info">
                    <div class="tx-title">${escapeHtml(p.name)}</div>
                    <div class="tx-meta">Batas minimal: ${p.min_stock} unit</div>
                </div>
                <span class="stock-pill warn">Sisa ${p.stock}</span>
            </div>
        `).join('');
    }

    const recentList = document.getElementById('dashboardRecentList');
    const recent = data.cash_flows.slice(0, 5);
    if (recent.length === 0) {
        recentList.innerHTML = `<div class="field-hint">Belum ada transaksi tercatat.</div>`;
    } else {
        recentList.innerHTML = recent.map(renderCashItemHtml).join('');
    }
}

function renderBarChart(containerId, items) {
    const container = document.getElementById(containerId);
    if (!items || items.length === 0) {
        container.innerHTML = `<div class="field-hint" style="margin:auto;">Belum ada data penjualan pada periode ini.</div>`;
        return;
    }
    const maxVal = Math.max(...items.map(i => i.value), 1);
    container.innerHTML = items.map(item => {
        const pct = Math.max(Math.round((item.value / maxVal) * 100), 6);
        return `
            <div class="chart-col">
                <span class="chart-val">${formatCompactK(item.value)}</span>
                <div class="chart-bar" style="height: ${pct}%;"></div>
                <span class="chart-lbl">${escapeHtml(item.label)}</span>
            </div>
        `;
    }).join('');
}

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

/* ==================== PEMBAYARAN & UPLOAD FOTO QRIS ==================== */
async function handleQrisFileUpload(inputEl) {
    if (!inputEl.files || !inputEl.files[0]) return;

    const file = inputEl.files[0];
    const fd = new FormData();
    fd.append('action', 'upload_qris');
    fd.append('qris_file', file);

    showToast('Mengunggah foto QRIS...');

    try {
        const res = await fetch('api/handler.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        appState.settings.qris_image = data.qris_image;
        renderQrisImageBox(data.qris_image);
        showToast(data.message);
    } catch (err) {
        showToast(err.message);
    } finally {
        inputEl.value = '';
    }
}

function renderQrisImageBox(imgPath) {
    const wrapper = document.getElementById('qrisImageWrapper');
    if (!wrapper) return;

    if (imgPath) {
        const bustUrl = imgPath + '?v=' + Date.now();
        wrapper.innerHTML = `<img src="${bustUrl}" alt="QRIS Toko" id="qrisUploadedImg" class="qris-uploaded-img">`;
    } else {
        wrapper.innerHTML = `
            <div class="qris-empty-placeholder" id="qrisEmptyState">
                <span>Belum ada foto QRIS</span>
                <small>Unggah foto QRIS dari galeri HP Anda</small>
            </div>
        `;
    }
}

function qrisKey(digit) {
    if (appState.qrisRawDigits.length >= 10) return;
    if (appState.qrisRawDigits === '' && (digit === '0' || digit === '000')) return;
    appState.qrisRawDigits += digit;
    updateQrisDisplay();
}

function qrisBackspace() {
    appState.qrisRawDigits = appState.qrisRawDigits.slice(0, -1);
    updateQrisDisplay();
}

function resetQris() {
    appState.qrisRawDigits = '';
    document.getElementById('qrisNoteInput').value = '';
    updateQrisDisplay();
    cancelQrisConfirm();
}

function updateQrisDisplay() {
    const nominal = parseInt(appState.qrisRawDigits, 10) || 0;
    document.getElementById('qrisDisplayAmount').textContent = formatRupiah(nominal);
}

function proceedQrisConfirm() {
    const nominal = parseInt(appState.qrisRawDigits, 10) || 0;
    if (nominal <= 0) {
        showToast('Masukkan nominal pembayaran terlebih dahulu.');
        return;
    }

    const confirmImgBox = document.getElementById('qrisConfirmImageBox');
    if (appState.settings && appState.settings.qris_image) {
        confirmImgBox.innerHTML = `<img src="${appState.settings.qris_image}?v=${Date.now()}" alt="Scan QRIS" class="qris-uploaded-img">`;
    } else {
        confirmImgBox.innerHTML = `<div class="qris-empty-placeholder"><span>Foto QRIS belum diunggah</span><small>Silakan unggah foto QRIS terlebih dahulu</small></div>`;
    }

    document.getElementById('qrisConfirmMerchant').textContent = appState.settings.qris_merchant_name || 'MERCHANT UMKM';
    document.getElementById('qrisConfirmNominal').textContent = formatRupiah(nominal);
    document.getElementById('qrisInputStage').classList.add('hidden');
    document.getElementById('qrisConfirmStage').classList.remove('hidden');
}

function cancelQrisConfirm() {
    document.getElementById('qrisConfirmStage').classList.add('hidden');
    document.getElementById('qrisInputStage').classList.remove('hidden');
}

async function finalizeQrisPayment() {
    const nominal = parseInt(appState.qrisRawDigits, 10) || 0;
    const note = document.getElementById('qrisNoteInput').value.trim();
    const btn = document.getElementById('btnFinalizeQris');
    btn.disabled = true;

    try {
        const formData = new FormData();
        formData.append('action', 'confirm_qris');
        formData.append('amount', nominal);
        formData.append('note', note);

        const res = await fetch('api/handler.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        showToast(data.message);
        resetQris();
        await loadBootstrap();
    } catch (err) {
        showToast(err.message);
    } finally {
        btn.disabled = false;
    }
}

/* ==================== KEUANGAN ==================== */
function renderCashFlows() {
    let totalIn = 0, totalOut = 0;
    appState.cashFlows.forEach(c => {
        if (c.type === 'in') totalIn += parseFloat(c.amount);
        else totalOut += parseFloat(c.amount);
    });

    document.getElementById('finMasuk').textContent = formatRupiah(totalIn);
    document.getElementById('finKeluar').textContent = formatRupiah(totalOut);
    document.getElementById('finSaldo').textContent = formatRupiah(totalIn - totalOut);

    const filtered = appState.cashFlows.filter(c => {
        if (appState.cashFilter === 'all') return true;
        return c.type === appState.cashFilter;
    });

    const container = document.getElementById('cashHistoryList');
    if (filtered.length === 0) {
        container.innerHTML = `<div class="field-hint">Tidak ada transaksi pada filter ini.</div>`;
        return;
    }
    container.innerHTML = filtered.map(renderCashItemHtml).join('');
}

function renderCashItemHtml(c) {
    const isIn = c.type === 'in';
    const sign = isIn ? '+' : '−';
    const colorClass = isIn ? 'text-green' : 'text-red';
    return `
        <div class="tx-item">
            <div class="tx-info">
                <div class="tx-title">${escapeHtml(c.category)}</div>
                <div class="tx-meta">${escapeHtml(c.note || '-')} • ${formatDateTime(c.created_at)}</div>
            </div>
            <div class="tx-amount ${colorClass}">${sign} ${formatRupiah(c.amount)}</div>
        </div>
    `;
}

function filterCashList(type, btnEl) {
    appState.cashFilter = type;
    document.querySelectorAll('#cashFilterPills .pill').forEach(p => p.classList.remove('active'));
    btnEl.classList.add('active');
    renderCashFlows();
}

function openCashModal(defaultType = 'in') {
    document.getElementById('cashForm').reset();
    document.getElementById(defaultType === 'out' ? 'cashTypeOut' : 'cashTypeIn').checked = true;
    updateCashCategoryOptions();
    document.getElementById('cashModalBackdrop').classList.remove('hidden');
}

function updateCashCategoryOptions() {
    const isOut = document.getElementById('cashTypeOut').checked;
    const select = document.getElementById('cashCategory');
    const options = isOut
        ? ['Belanja Bahan Baku', 'Operasional & Listrik', 'Kemasan & Perlengkapan', 'Gaji / Upah', 'Pengeluaran Lainnya']
        : ['Penjualan Tunai', 'Penjualan QRIS', 'Tambah Modal', 'Pemasukan Lainnya'];

    select.innerHTML = options.map(o => `<option value="${o}">${o}</option>`).join('');
}

/* ==================== PRODUK & STOK ==================== */
function renderProducts() {
    const keyword = (document.getElementById('productSearchInput').value || '').toLowerCase();
    const container = document.getElementById('productsListContainer');

    const filtered = appState.products.filter(p => p.name.toLowerCase().includes(keyword));
    if (filtered.length === 0) {
        container.innerHTML = `<div class="section-card field-hint">Produk tidak ditemukan.</div>`;
        return;
    }

    container.innerHTML = filtered.map(p => {
        const profit = parseFloat(p.sell_price) - parseFloat(p.cost_price);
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
                        <small>Laba / Produk</small>
                        <strong class="text-green">${formatRupiah(profit)}</strong>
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

    if (id) {
        const p = appState.products.find(item => Number(item.id) === Number(id));
        if (p) {
            document.getElementById('productModalTitle').textContent = 'Edit Produk';
            document.getElementById('prodId').value = p.id;
            document.getElementById('prodName').value = p.name;
            document.getElementById('prodCost').value = p.cost_price;
            document.getElementById('prodSell').value = p.sell_price;
            document.getElementById('prodStock').value = p.stock;
            document.getElementById('prodMinStock').value = p.min_stock;
        }
    } else {
        document.getElementById('productModalTitle').textContent = 'Tambah Produk Baru';
    }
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

/* ==================== LAPORAN KEUANGAN ==================== */
function setReportPeriod(period, btnEl) {
    appState.reportPeriod = period;
    document.querySelectorAll('#reportPeriodPills .pill').forEach(p => p.classList.remove('active'));
    btnEl.classList.add('active');
    loadFinancialReport();
}

async function loadFinancialReport() {
    const start = document.getElementById('repStartDate').value;
    const end = document.getElementById('repEndDate').value;

    try {
        const url = `api/handler.php?action=get_report&period=${appState.reportPeriod}&start_date=${start}&end_date=${end}`;
        const res = await fetch(url);
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        const s = data.summary;
        document.getElementById('repOmzet').textContent = formatRupiah(s.omzet);
        document.getElementById('repLabaKotor').textContent = formatRupiah(s.laba_kotor);
        document.getElementById('repLabaBersih').textContent = formatRupiah(s.laba_bersih);
        document.getElementById('repKasMasuk').textContent = formatRupiah(s.kas_masuk);
        document.getElementById('repKasKeluar').textContent = formatRupiah(s.kas_keluar);

        renderBarChart('reportChart', data.chart.map(c => ({
            label: c.label,
            value: Number(c.omzet)
        })));
    } catch (err) {
        showToast(err.message);
    }
}

function exportReportCsv() {
    const start = document.getElementById('repStartDate').value;
    const end = document.getElementById('repEndDate').value;
    window.location.href = `api/handler.php?action=export_csv&start_date=${start}&end_date=${end}`;
}

/* ==================== PENGATURAN & SUBMIT FORM ==================== */
function populateSettingsForm() {
    const s = appState.settings;
    if (!s) return;
    document.getElementById('setStoreName').value = s.store_name || '';
    document.getElementById('setQrisName').value = s.qris_merchant_name || '';
    document.getElementById('setQrisNmid').value = s.qris_nmid || '';
    document.getElementById('qrisMerchantLabel').textContent = s.qris_merchant_name || 'MERCHANT UMKM';
    document.getElementById('qrisNmidLabel').textContent = 'NMID: ' + (s.qris_nmid || '-');
    renderQrisImageBox(s.qris_image || '');
}

function bindForms() {
    document.getElementById('saleProductSelect').addEventListener('change', recalculateSale);
    document.getElementById('saleQtyInput').addEventListener('input', recalculateSale);

    document.getElementById('saleForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'create_sale');
        await submitFormRequest(fd, () => {
            e.target.reset();
            document.getElementById('saleQtyInput').value = 1;
            recalculateSale();
        });
    });

    document.getElementById('productForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'save_product');
        await submitFormRequest(fd, () => forceCloseModals());
    });

    document.getElementById('cashForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'create_cash_flow');
        await submitFormRequest(fd, () => forceCloseModals());
    });

    document.getElementById('settingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'save_settings');
        await submitFormRequest(fd);
    });

    document.getElementById('addUserForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'add_user');
        await submitFormRequest(fd, () => e.target.reset());
    });
}

async function submitFormRequest(formData, onSuccessCallback = null) {
    try {
        const res = await fetch('api/handler.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        showToast(data.message);
        if (onSuccessCallback) onSuccessCallback();
        await loadBootstrap();
    } catch (err) {
        showToast(err.message);
    }
}

/* ==================== MODAL & UTILITIES ==================== */
function closeModals(e) {
    if (e.target.classList.contains('sheet-backdrop')) {
        forceCloseModals();
    }
}

function forceCloseModals() {
    document.getElementById('productModalBackdrop').classList.add('hidden');
    document.getElementById('cashModalBackdrop').classList.add('hidden');
}

function showToast(msg) {
    const el = document.getElementById('toastBanner');
    el.textContent = msg;
    el.classList.remove('hidden');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => el.classList.add('hidden'), 3000);
}

function formatDateTime(dtStr) {
    if (!dtStr) return '';
    const d = new Date(dtStr.replace(' ', 'T'));
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }) + ' ' +
           d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}