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
