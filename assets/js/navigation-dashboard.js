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
let dashboardChartMinDate = '';
let dashboardRangeStart = '';
let dashboardRangeEnd = '';
let dashboardDraftStart = '';
let dashboardDraftEnd = '';
let dashboardCalendarDate = new Date();

function renderDashboard(data) {
    const m = data.metrics;
    document.getElementById('storeTitle').textContent = data.settings.store_name;
    document.getElementById('statSaldoKas').textContent = formatRupiah(m.saldo_kas);
    document.getElementById('statKasMasuk').textContent = formatRupiah(m.kas_masuk);
    document.getElementById('statKasKeluar').textContent = formatRupiah(m.kas_keluar);
    document.getElementById('statOmzet').textContent = formatRupiah(m.total_omzet);
    document.getElementById('statLabaKotor').textContent = formatRupiah(m.laba_kotor);
    document.getElementById('statLabaBersih').textContent = formatRupiah(m.laba_bersih);

    configureDashboardChartBounds(data.account_created_at);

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

function initializeDashboardChartFilters() {
    const backdrop = document.getElementById('dashboardPeriodBackdrop');
    const trigger = document.getElementById('dashboardPeriodTrigger');
    if (!backdrop || !trigger || backdrop.dataset.ready) return;
    backdrop.dataset.ready = '1';
    trigger.addEventListener('click', openDashboardPeriodPicker);
    document.getElementById('dashboardPeriodClose').addEventListener('click', closeDashboardPeriodPicker);
    document.getElementById('dashboardPeriodCancel').addEventListener('click', closeDashboardPeriodPicker);
    document.getElementById('dashboardPeriodApply').addEventListener('click', applyDashboardPeriod);
    document.getElementById('dashboardCalendarPrev').addEventListener('click', () => moveDashboardCalendar(-1));
    document.getElementById('dashboardCalendarNext').addEventListener('click', () => moveDashboardCalendar(1));
    backdrop.addEventListener('click', event => {
        if (event.target === backdrop) closeDashboardPeriodPicker();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !backdrop.classList.contains('hidden')) closeDashboardPeriodPicker();
    });
    backdrop.querySelectorAll('[data-period-preset]').forEach(button => {
        button.addEventListener('click', () => selectDashboardPreset(button.dataset.periodPreset, button));
    });
    document.getElementById('dashboardCalendarDays').addEventListener('click', event => {
        const dayButton = event.target.closest('[data-calendar-date]');
        if (!dayButton || dayButton.disabled) return;
        const selectedDate = dayButton.dataset.calendarDate;
        if (!dashboardDraftStart || dashboardDraftEnd) {
            dashboardDraftStart = selectedDate;
            dashboardDraftEnd = '';
        } else if (selectedDate < dashboardDraftStart) {
            dashboardDraftStart = selectedDate;
            dashboardDraftEnd = '';
        } else {
            dashboardDraftEnd = selectedDate;
        }
        backdrop.querySelectorAll('[data-period-preset]').forEach(button => button.classList.remove('active'));
        backdrop.querySelector('[data-period-preset="custom"]').classList.add('active');
        renderDashboardCalendar();
    });
}

function localDateString(date) {
    const offset = date.getTimezoneOffset() * 60000;
    return new Date(date.getTime() - offset).toISOString().slice(0, 10);
}

function configureDashboardChartBounds(accountCreatedAt) {
    const today = localDateString(new Date());
    dashboardChartMinDate = /^\d{4}-\d{2}-\d{2}$/.test(accountCreatedAt || '') ? accountCreatedAt : today;
    const currentMonthFirst = `${today.slice(0, 7)}-01`;
    dashboardRangeStart = currentMonthFirst < dashboardChartMinDate ? dashboardChartMinDate : currentMonthFirst;
    dashboardRangeEnd = today;
    dashboardCalendarDate = new Date(`${today}T00:00:00`);
    updateDashboardPeriodLabel();
    loadDashboardChart();
}

function openDashboardPeriodPicker() {
    dashboardDraftStart = dashboardRangeStart;
    dashboardDraftEnd = dashboardRangeEnd;
    dashboardCalendarDate = new Date(`${(dashboardDraftEnd || dashboardDraftStart)}T00:00:00`);
    const backdrop = document.getElementById('dashboardPeriodBackdrop');
    backdrop.classList.remove('hidden');
    document.body.classList.add('period-picker-open');
    document.getElementById('dashboardPeriodTrigger').setAttribute('aria-expanded', 'true');
    updateDashboardPresetAvailability();
    renderDashboardCalendar();
}

function closeDashboardPeriodPicker() {
    document.getElementById('dashboardPeriodBackdrop').classList.add('hidden');
    document.body.classList.remove('period-picker-open');
    document.getElementById('dashboardPeriodTrigger').setAttribute('aria-expanded', 'false');
}

function applyDashboardPeriod() {
    if (!dashboardDraftStart) return;
    dashboardRangeStart = dashboardDraftStart;
    dashboardRangeEnd = dashboardDraftEnd || dashboardDraftStart;
    updateDashboardPeriodLabel();
    closeDashboardPeriodPicker();
    loadDashboardChart();
}

function selectDashboardPreset(preset, button) {
    const today = localDateString(new Date());
    const current = new Date(`${today}T00:00:00`);
    let start = today;
    let end = today;
    if (preset === 'yesterday') {
        start = shiftDashboardDate(today, -1);
        end = start;
    } else if (preset === 'last7' || preset === 'last30') {
        start = shiftDashboardDate(today, preset === 'last7' ? -6 : -29);
        if (start < dashboardChartMinDate) start = dashboardChartMinDate;
    } else if (preset === 'month') {
        start = `${today.slice(0, 7)}-01`;
        if (start < dashboardChartMinDate) start = dashboardChartMinDate;
    } else if (preset === 'previousMonth') {
        const prevMonth = new Date(current.getFullYear(), current.getMonth() - 1, 1);
        start = localDateString(prevMonth);
        const lastDay = new Date(prevMonth.getFullYear(), prevMonth.getMonth() + 1, 0);
        end = localDateString(lastDay);
        if (end < dashboardChartMinDate) return;
        if (start < dashboardChartMinDate) start = dashboardChartMinDate;
    } else if (preset === 'custom') {
        document.querySelectorAll('[data-period-preset]').forEach(item => item.classList.toggle('active', item === button));
        renderDashboardCalendar();
        return;
    }
    if (start < dashboardChartMinDate) return;
    dashboardDraftStart = start;
    dashboardDraftEnd = end;
    dashboardCalendarDate = new Date(`${end}T00:00:00`);
    document.querySelectorAll('[data-period-preset]').forEach(item => item.classList.toggle('active', item === button));
    renderDashboardCalendar();
}

function updateDashboardPresetAvailability() {
    const today = localDateString(new Date());
    const yesterday = shiftDashboardDate(today, -1);
    const currentDate = new Date(`${today}T00:00:00`);
    const previousMonthEnd = localDateString(new Date(currentDate.getFullYear(), currentDate.getMonth(), 0));
    const previousMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() - 1, 1);
    const shortDate = iso => new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
    const shortMonth = date => date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
    document.querySelector('[data-period-preset="today"]').textContent = `Hari Ini (${shortDate(today)})`;
    document.querySelector('[data-period-preset="yesterday"]').textContent = `Kemarin (${shortDate(yesterday)})`;
    document.querySelector('[data-period-preset="month"]').textContent = `Bulan Ini (${shortMonth(currentDate)})`;
    document.querySelector('[data-period-preset="previousMonth"]').textContent = `Bulan Lalu (${shortMonth(previousMonth)})`;
    document.querySelector('[data-period-preset="yesterday"]').disabled = yesterday < dashboardChartMinDate;
    document.querySelector('[data-period-preset="previousMonth"]').disabled = previousMonthEnd < dashboardChartMinDate;
}

function shiftDashboardDate(isoDate, amount) {
    const date = new Date(`${isoDate}T00:00:00`);
    date.setDate(date.getDate() + amount);
    return localDateString(date);
}

function moveDashboardCalendar(amount) {
    dashboardCalendarDate = new Date(dashboardCalendarDate.getFullYear(), dashboardCalendarDate.getMonth() + amount, 1);
    renderDashboardCalendar();
}

function renderDashboardCalendar() {
    const monthTitle = document.getElementById('dashboardCalendarMonth');
    const daysGrid = document.getElementById('dashboardCalendarDays');
    if (!monthTitle || !daysGrid) return;
    const year = dashboardCalendarDate.getFullYear();
    const month = dashboardCalendarDate.getMonth();
    monthTitle.textContent = dashboardCalendarDate.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
    const firstDay = new Date(year, month, 1);
    const mondayOffset = (firstDay.getDay() + 6) % 7;
    const gridStart = new Date(year, month, 1 - mondayOffset);
    const today = localDateString(new Date());
    const minMonth = dashboardChartMinDate.slice(0, 7);
    const maxMonth = today.slice(0, 7);
    const currentMonth = `${year}-${String(month + 1).padStart(2, '0')}`;
    document.getElementById('dashboardCalendarPrev').disabled = currentMonth <= minMonth;
    document.getElementById('dashboardCalendarNext').disabled = currentMonth >= maxMonth;
    const dayItems = [];
    for (let i = 0; i < 42; i++) {
        const date = new Date(gridStart);
        date.setDate(gridStart.getDate() + i);
        const iso = localDateString(date);
        const isCurrentMonth = date.getMonth() === month;
        const disabled = iso < dashboardChartMinDate || iso > today || !isCurrentMonth;
        const inRange = dashboardDraftStart && dashboardDraftEnd && iso >= dashboardDraftStart && iso <= dashboardDraftEnd;
        const selected = iso === dashboardDraftStart || iso === dashboardDraftEnd;
        const classes = [
            'period-day',
            isCurrentMonth ? '' : 'outside-month',
            inRange ? 'in-range' : '',
            selected ? 'selected' : '',
            iso === today ? 'today' : ''
        ].filter(Boolean).join(' ');
        dayItems.push(`<button type="button" class="${classes}" data-calendar-date="${iso}"${disabled ? ' disabled' : ''} aria-label="${date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}">${String(date.getDate()).padStart(2, '0')}</button>`);
    }
    daysGrid.innerHTML = dayItems.join('');
    const summary = document.getElementById('dashboardPeriodSummary');
    if (!dashboardDraftStart) {
        summary.textContent = 'Pilih tanggal mulai';
    } else if (!dashboardDraftEnd) {
        summary.textContent = `${formatDashboardDate(dashboardDraftStart)} — pilih tanggal akhir`;
    } else {
        const totalDays = Math.round((new Date(`${dashboardDraftEnd}T00:00:00`) - new Date(`${dashboardDraftStart}T00:00:00`)) / 86400000) + 1;
        summary.textContent = `${formatDashboardDate(dashboardDraftStart)} — ${formatDashboardDate(dashboardDraftEnd)} (${totalDays} hari)`;
    }
}

function formatDashboardDate(isoDate) {
    return new Date(`${isoDate}T00:00:00`).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

function updateDashboardPeriodLabel() {
    const label = document.getElementById('dashboardPeriodLabel');
    if (!label || !dashboardRangeStart || !dashboardRangeEnd) return;
    const first = formatDashboardDate(dashboardRangeStart);
    const last = formatDashboardDate(dashboardRangeEnd);
    label.textContent = dashboardRangeStart === dashboardRangeEnd ? first : `${first} — ${last}`;
}

async function loadDashboardChart() {
    const start = dashboardRangeStart;
    const end = dashboardRangeEnd;
    if (!start || !end || start > end) return;
    try {
        const query = new URLSearchParams({ action: 'get_dashboard_chart', start_date: start, end_date: end });
        const response = await fetch(`api/handler.php?${query}`);
        if (!response.ok) throw new Error('Grafik omzet gagal dimuat.');
        const data = await response.json();
        if (data.status !== 'success') throw new Error(data.message || 'Grafik omzet gagal dimuat.');
        renderBarChart('dashboardChart', data.chart.map(row => ({ label: row.label, value: Number(row.value) })));
    } catch (error) {
        console.error(error);
    }
}

function renderBarChart(containerId, items) {
    const container = document.getElementById(containerId);
    container.style.minWidth = '';
    if (!items || items.length === 0) {
        container.innerHTML = `<div class="field-hint" style="margin:auto;">Belum ada data penjualan pada periode ini.</div>`;
        return;
    }
    const maxVal = Math.max(...items.map(i => i.value), 1);
    const trackWidth = items.length > 12 ? `${items.length * 58}px` : '100%';
    container.innerHTML = `<div class="chart-track" style="width:${trackWidth}">${items.map(item => {
        const pct = Math.max(Math.round((item.value / maxVal) * 100), 6);
        return `
            <div class="chart-col" title="${escapeHtml(item.label)}: ${formatRupiah(item.value)}">
                <span class="chart-val">${formatCompactK(item.value)}</span>
                <div class="chart-bar${item === items[items.length - 1] ? ' is-current' : ''}" style="height: ${pct}%;"></div>
                <span class="chart-lbl">${escapeHtml(item.label)}</span>
            </div>
        `;
    }).join('')}</div>`;
}
