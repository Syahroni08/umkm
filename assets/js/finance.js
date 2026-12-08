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

function renderExpenseHistory() {
    const container = document.getElementById('expenseHistoryList');
    if (!container) return;
    const expenses = appState.cashFlows.filter((item) => item.type === 'out');
    if (expenses.length === 0) {
        container.innerHTML = '<div class="field-hint">Belum ada uang keluar tercatat.</div>';
        return;
    }
    container.innerHTML = expenses.map((item) => `
        <div class="tx-item">
            <div class="tx-info">
                <div class="tx-title">${escapeHtml(item.category)}</div>
                <div class="tx-meta">${escapeHtml(item.note || '-')} · ${formatDateTime(item.created_at)}</div>
            </div>
            <div class="tx-amount text-red">− ${formatRupiah(item.amount)}</div>
        </div>
    `).join('');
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
    document.getElementById('cashModalTitle').textContent = 'Catat Transaksi Kas';
    document.getElementById(defaultType === 'out' ? 'cashTypeOut' : 'cashTypeIn').checked = true;
    updateCashCategoryOptions();
    document.getElementById('cashModalBackdrop').classList.remove('hidden');
}

function openDailyCapitalModal() {
    openCashModal('in');
    document.getElementById('cashModalTitle').textContent = 'Catat Modal Harian';
    document.getElementById('cashCategory').value = 'Modal Harian';
    document.getElementById('cashNote').value = 'Saldo awal kas harian';
}

function updateCashCategoryOptions() {
    const isOut = document.getElementById('cashTypeOut').checked;
    const select = document.getElementById('cashCategory');
    const options = isOut
        ? ['Belanja Bahan Baku', 'Operasional & Listrik', 'Kemasan & Perlengkapan', 'Gaji / Upah', 'Pengeluaran Lainnya']
        : ['Penjualan Tunai', 'Penjualan QRIS', 'Modal Harian', 'Tambah Modal', 'Pemasukan Lainnya'];

    select.innerHTML = options.map(o => `<option value="${o}">${o}</option>`).join('');
}
