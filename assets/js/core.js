let appState = {
    products: [],
    sales: [],
    cashFlows: [],
    lowStocks: [],
    settings: {},
    cashFilter: 'all',
    reportPeriod: 'daily'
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
    initializeDashboardChartFilters();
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
        renderCashFlows();
        renderExpenseHistory();
        renderProducts();
        renderQrisProducts();
        populateSettingsForm();
    } catch (err) {
        showToast('Gagal memuat data: ' + err.message);
    }
}
