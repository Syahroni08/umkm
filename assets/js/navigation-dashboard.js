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
