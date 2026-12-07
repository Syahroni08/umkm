<section id="view-laporan" class="page-view">
            <div class="section-card">
                <div class="section-head">
                    <h2>Laporan Keuangan</h2>
                    <button type="button" class="text-link-btn" onclick="navigateTo('beranda')">← Beranda</button>
                </div>

                <div class="report-filter-box">
                    <div class="date-row">
                        <div class="form-group compact">
                            <label for="repStartDate">Dari Tanggal</label>
                            <input type="date" id="repStartDate" class="input-sm" value="<?= date('Y-m-01') ?>">
                        </div>
                        <div class="form-group compact">
                            <label for="repEndDate">Sampai Tanggal</label>
                            <input type="date" id="repEndDate" class="input-sm" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="filter-pills" id="reportPeriodPills">
                        <button type="button" class="pill active" data-period="daily" onclick="setReportPeriod('daily', this)">Harian</button>
                        <button type="button" class="pill" data-period="weekly" onclick="setReportPeriod('weekly', this)">Mingguan</button>
                        <button type="button" class="pill" data-period="monthly" onclick="setReportPeriod('monthly', this)">Bulanan</button>
                    </div>

                    <button type="button" class="btn-primary-md full" onclick="loadFinancialReport()">Terapkan Filter</button>
                </div>

                <div class="report-metrics-list">
                    <p class="field-hint">Laba dihitung dari produk terdaftar. Transaksi QRIS cepat tanpa produk tidak dihitung ke laba produk.</p>
                    <div class="r-metric-row">
                        <span>Omzet Penjualan</span>
                        <strong id="repOmzet">Rp 0</strong>
                    </div>
                    <div class="r-metric-row">
                        <span>Laba Kotor Produk</span>
                        <strong class="text-green" id="repLabaKotor">Rp 0</strong>
                    </div>
                    <div class="r-metric-row">
                        <span>Laba Bersih Produk</span>
                        <strong id="repLabaBersih">Rp 0</strong>
                    </div>
                    <div class="r-metric-row">
                        <span>Kas Masuk</span>
                        <strong class="text-green" id="repKasMasuk">Rp 0</strong>
                    </div>
                    <div class="r-metric-row">
                        <span>Kas Keluar</span>
                        <strong class="text-red" id="repKasKeluar">Rp 0</strong>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Grafik Performa Omzet</h2>
                </div>
                <div class="bar-chart-container" id="reportChart"></div>
            </div>

            <div class="export-actions-row">
                <button type="button" class="btn-secondary-xl" onclick="exportReportCsv()">Export CSV</button>
                <button type="button" class="btn-primary-xl" onclick="window.print()">Export PDF</button>
            </div>
        </section>
