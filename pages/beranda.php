<section id="view-beranda" class="page-view active">
            <div class="hero-card">
                <div class="hero-top">
                    <span class="hero-label">Saldo Kas Saat Ini</span>
                    <span class="badge-live">Aktif</span>
                </div>
                <div class="hero-amount" id="statSaldoKas">Rp 0</div>
                <div class="hero-sub-row">
                    <div>
                        <small>Masuk</small>
                        <strong id="statKasMasuk">Rp 0</strong>
                    </div>
                    <div class="divider-v"></div>
                    <div>
                        <small>Keluar</small>
                        <strong id="statKasKeluar">Rp 0</strong>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Cepat -->
            <div class="quick-actions-grid">
                <button type="button" class="action-tile primary" onclick="navigateTo('qris')" aria-label="Buka halaman Pembayaran">
                    <span class="tile-icon tile-icon-payment" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm9-2h7v7h-7V3zm2 2v3h3V5h-3zM3 14h7v7H3v-7zm2 2v3h3v-3H5zm11-2h2v2h-2v-2zm-2 3h2v4h-2v-4zm4-3h3v3h-3v-3zm0 5h3v2h-3v-2z"/></svg>
                    </span>
                    <span>Pembayaran</span>
                </button>
                <button type="button" class="action-tile expense" onclick="navigateTo('pengeluaran')">
                    <span class="tile-icon">↑</span>
                    <span>Uang Keluar</span>
                </button>
            </div>

            <!-- Statistik Ringkas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Total Omzet</span>
                    <strong class="stat-value" id="statOmzet">Rp 0</strong>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Laba Kotor Produk</span>
                    <strong class="stat-value text-green" id="statLabaKotor">Rp 0</strong>
                </div>
                <div class="stat-card full">
                    <div class="stat-row-between">
                        <div>
                            <span class="stat-label">Laba Bersih Produk</span>
                            <strong class="stat-value large" id="statLabaBersih">Rp 0</strong>
                        </div>
                        <button type="button" class="btn-outline-sm" onclick="navigateTo('laporan')">Detail</button>
                    </div>
                </div>
            </div>

            <!-- Grafik Omzet -->
            <div class="section-card" id="dashboardChartCard">
                <div class="section-head">
                    <h2>Tren Omzet</h2>
                    <button type="button" class="dashboard-period-trigger" id="dashboardPeriodTrigger" aria-haspopup="dialog" aria-expanded="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2v4M17 2v4M3 9h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z"/></svg>
                        <span id="dashboardPeriodLabel">Pilih periode</span>
                        <span class="period-caret" aria-hidden="true">⌄</span>
                    </button>
                </div>
                <div class="bar-chart-container" id="dashboardChart"></div>
            </div>

            <div class="dashboard-period-backdrop hidden" id="dashboardPeriodBackdrop">
                <section class="dashboard-period-dialog" role="dialog" aria-modal="true" aria-labelledby="dashboardPeriodTitle">
                    <header class="dashboard-period-header">
                        <div class="period-heading-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M7 2v4M17 2v4M3 9h18M5 4h14a2 2 0 0 1 2 2v16H3V6a2 2 0 0 1 2-2z"/></svg>
                        </div>
                        <div class="period-heading-copy">
                            <h3 id="dashboardPeriodTitle">Pilih Periode Tanggal</h3>
                            <p>Pilih rentang waktu untuk melihat omzet</p>
                        </div>
                        <button type="button" class="period-close" id="dashboardPeriodClose" aria-label="Tutup">&times;</button>
                    </header>
                    <div class="dashboard-period-body">
                        <aside class="period-presets" aria-label="Pilihan periode cepat">
                            <button type="button" data-period-preset="today">Hari Ini</button>
                            <button type="button" data-period-preset="yesterday">Kemarin</button>
                            <button type="button" data-period-preset="last7">7 Hari Terakhir</button>
                            <button type="button" data-period-preset="last30">30 Hari Terakhir</button>
                            <button type="button" data-period-preset="month">Bulan Ini</button>
                            <button type="button" data-period-preset="previousMonth">Bulan Lalu</button>
                            <button type="button" data-period-preset="custom">Kustom</button>
                        </aside>
                        <div class="period-calendar-panel">
                            <div class="period-calendar-head">
                                <button type="button" id="dashboardCalendarPrev" aria-label="Bulan sebelumnya">‹</button>
                                <strong id="dashboardCalendarMonth"></strong>
                                <button type="button" id="dashboardCalendarNext" aria-label="Bulan berikutnya">›</button>
                            </div>
                            <div class="period-weekdays" aria-hidden="true">
                                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                            </div>
                            <div class="period-calendar-days" id="dashboardCalendarDays"></div>
                        </div>
                    </div>
                    <footer class="dashboard-period-footer">
                        <div class="period-range-summary" id="dashboardPeriodSummary"></div>
                        <div class="period-footer-actions">
                            <button type="button" class="period-cancel" id="dashboardPeriodCancel">Batal</button>
                            <button type="button" class="period-apply" id="dashboardPeriodApply">Terapkan</button>
                        </div>
                    </footer>
                </section>
            </div>

            <!-- Produk Stok Menipis -->
            <div class="section-card" id="lowStockSection">
                <div class="section-head">
                    <h2>Stok Menipis</h2>
                    <span class="badge-warn" id="lowStockCount">0</span>
                </div>
                <div class="list-stack" id="dashboardLowStockList"></div>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="section-card">
                <div class="section-head">
                    <h2>Transaksi Terbaru</h2>
                    <button type="button" class="text-link-btn" onclick="navigateTo('keuangan')">Semua</button>
                </div>
                <div class="list-stack" id="dashboardRecentList"></div>
            </div>
        </section>
