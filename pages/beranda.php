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
                <button type="button" class="action-tile primary" onclick="navigateTo('penjualan')">
                    <span class="tile-icon">+</span>
                    <span>Tambah Penjualan</span>
                </button>
                <button type="button" class="action-tile income" onclick="openCashModal('in')">
                    <span class="tile-icon">↓</span>
                    <span>Uang Masuk</span>
                </button>
                <button type="button" class="action-tile income" onclick="openDailyCapitalModal()">
                    <span class="tile-icon">Rp</span>
                    <span>Modal Harian</span>
                </button>
                <button type="button" class="action-tile expense" onclick="openCashModal('out')">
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
            <div class="section-card">
                <div class="section-head">
                    <h2>Grafik Omzet 7 Hari</h2>
                    <span class="muted-tag">Harian</span>
                </div>
                <div class="bar-chart-container" id="dashboardChart"></div>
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
