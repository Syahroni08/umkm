<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/config/database.php';
$settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#14532D">
    <title><?= htmlspecialchars($settings['store_name'] ?? 'Manajemen UMKM') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="mobile-shell">
    <!-- HEADER APLIKASI (Tanpa Logo) -->
    <header class="app-header">
        <div class="header-info">
            <span class="header-subtitle" id="headerDate">Hari Ini</span>
            <h1 class="header-title" id="storeTitle"><?= htmlspecialchars($settings['store_name'] ?? 'Usaha Saya') ?></h1>
        </div>
        <div class="header-actions">
            <button type="button" class="icon-pill-btn" onclick="navigateTo('laporan')">Laporan</button>
            <button type="button" class="icon-pill-btn" onclick="navigateTo('pengaturan')">Atur</button>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="app-content" id="appContent">

        <!-- ==================== 1. BERANDA (DASHBOARD) ==================== -->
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
                    <span class="stat-label">Laba Kotor</span>
                    <strong class="stat-value text-green" id="statLabaKotor">Rp 0</strong>
                </div>
                <div class="stat-card full">
                    <div class="stat-row-between">
                        <div>
                            <span class="stat-label">Laba Bersih (Setelah Pengeluaran)</span>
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

        <!-- ==================== 2. PENJUALAN ==================== -->
        <section id="view-penjualan" class="page-view">
            <div class="section-card">
                <div class="section-head">
                    <h2>Catat Penjualan Baru</h2>
                    <span class="muted-tag">1 Tangan</span>
                </div>

                <form id="saleForm" class="mobile-form">
                    <div class="form-group">
                        <label for="saleProductSelect">Pilih Produk</label>
                        <select id="saleProductSelect" name="product_id" class="input-lg" required>
                            <option value="">-- Pilih Produk --</option>
                        </select>
                        <div class="field-hint" id="saleStockHint">Stok tersedia: -</div>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Terjual</label>
                        <div class="qty-stepper">
                            <button type="button" class="stepper-btn" onclick="adjustSaleQty(-1)">−</button>
                            <input type="number" id="saleQtyInput" name="qty" value="1" min="1" inputmode="numeric" required>
                            <button type="button" class="stepper-btn" onclick="adjustSaleQty(1)">+</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <div class="segmented-control">
                            <label class="segment-item">
                                <input type="radio" name="payment_method" value="Tunai" checked>
                                <span>Tunai</span>
                            </label>
                            <label class="segment-item">
                                <input type="radio" name="payment_method" value="QRIS">
                                <span>QRIS</span>
                            </label>
                        </div>
                    </div>

                    <div class="calc-summary-box">
                        <div class="calc-row">
                            <span>Total Bayar</span>
                            <strong class="calc-total" id="saleTotalDisplay">Rp 0</strong>
                        </div>
                        <div class="calc-row sub">
                            <span>Estimasi Laba Kotor</span>
                            <strong class="text-green" id="saleProfitDisplay">Rp 0</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-xl">Simpan Penjualan</button>
                </form>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Riwayat Penjualan</h2>
                </div>
                <div class="list-stack" id="salesHistoryList"></div>
            </div>
        </section>

        <!-- ==================== 3. PEMBAYARAN QRIS ==================== -->
        <section id="view-qris" class="page-view">
            <div class="qris-stage-card" id="qrisInputStage">
                <div class="qris-merchant-bar">
                    <span class="qris-tag">QRIS PEMBAYARAN</span>
                    <strong id="qrisMerchantLabel"><?= htmlspecialchars($settings['qris_merchant_name'] ?? 'MERCHANT UMKM') ?></strong>
                    <small id="qrisNmidLabel">NMID: <?= htmlspecialchars($settings['qris_nmid'] ?? 'ID102026000000') ?></small>
                </div>

                <!-- Area Foto QRIS dari Perangkat -->
                <div class="qris-code-box" id="qrisImageWrapper">
                    <?php if (!empty($settings['qris_image'])): ?>
                        <img src="<?= htmlspecialchars($settings['qris_image']) ?>?v=<?= time() ?>" alt="QRIS Toko" id="qrisUploadedImg" class="qris-uploaded-img">
                    <?php else: ?>
                        <div class="qris-empty-placeholder" id="qrisEmptyState">
                            <span>Belum ada foto QRIS</span>
                            <small>Unggah foto QRIS dari galeri HP Anda</small>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Input File Tersembunyi + Tombol Cepat Upload dari HP -->
                <input type="file" id="quickQrisFileInput" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="handleQrisFileUpload(this)">
                <button type="button" class="btn-outline-sm" onclick="document.getElementById('quickQrisFileInput').click()">
                    Unggah / Ganti Foto QRIS
                </button>

                <!-- Nominal Besar -->
                <div class="qris-amount-display">
                    <span class="qris-nominal-label">Nominal Pembayaran</span>
                    <div class="qris-nominal-value" id="qrisDisplayAmount">Rp 0</div>
                </div>

                <div class="form-group compact" style="width: 100%;">
                    <input type="text" id="qrisNoteInput" class="input-md" placeholder="Catatan pesanan (opsional)">
                </div>

                <!-- Keypad Jempol -->
                <div class="qris-keypad">
                    <button type="button" class="key-btn" onclick="qrisKey('1')">1</button>
                    <button type="button" class="key-btn" onclick="qrisKey('2')">2</button>
                    <button type="button" class="key-btn" onclick="qrisKey('3')">3</button>
                    <button type="button" class="key-btn" onclick="qrisKey('4')">4</button>
                    <button type="button" class="key-btn" onclick="qrisKey('5')">5</button>
                    <button type="button" class="key-btn" onclick="qrisKey('6')">6</button>
                    <button type="button" class="key-btn" onclick="qrisKey('7')">7</button>
                    <button type="button" class="key-btn" onclick="qrisKey('8')">8</button>
                    <button type="button" class="key-btn" onclick="qrisKey('9')">9</button>
                    <button type="button" class="key-btn secondary" onclick="qrisKey('000')">000</button>
                    <button type="button" class="key-btn" onclick="qrisKey('0')">0</button>
                    <button type="button" class="key-btn danger" onclick="qrisBackspace()">⌫</button>
                </div>

                <div class="qris-action-row">
                    <button type="button" class="btn-secondary-xl" onclick="resetQris()">Batal</button>
                    <button type="button" class="btn-primary-xl" onclick="proceedQrisConfirm()">OK</button>
                </div>
            </div>

            <!-- Tahap Konfirmasi Pembayaran -->
            <div class="qris-confirm-card hidden" id="qrisConfirmStage">
                <div class="confirm-badge">Scan QRIS untuk Membayar</div>
                <h2 id="qrisConfirmMerchant"><?= htmlspecialchars($settings['qris_merchant_name'] ?? 'MERCHANT UMKM') ?></h2>

                <div class="qris-code-box" id="qrisConfirmImageBox"></div>

                <div class="confirm-amount-box">
                    <span>Total Tagihan</span>
                    <strong id="qrisConfirmNominal">Rp 0</strong>
                </div>

                <p class="confirm-desc">Pastikan pembayaran sudah masuk sebelum menekan tombol konfirmasi di bawah.</p>

                <div class="confirm-stack-btns">
                    <button type="button" class="btn-primary-xl" id="btnFinalizeQris" onclick="finalizeQrisPayment()">
                        ✓ Pembayaran Diterima
                    </button>
                    <button type="button" class="btn-secondary-xl" onclick="cancelQrisConfirm()">
                        Batal
                    </button>
                </div>
            </div>
        </section>

        <!-- ==================== 4. KEUANGAN ==================== -->
        <section id="view-keuangan" class="page-view">
            <div class="finance-summary-strip">
                <div class="f-strip-item in">
                    <span>Uang Masuk</span>
                    <strong id="finMasuk">Rp 0</strong>
                </div>
                <div class="f-strip-item out">
                    <span>Uang Keluar</span>
                    <strong id="finKeluar">Rp 0</strong>
                </div>
                <div class="f-strip-item bal">
                    <span>Saldo</span>
                    <strong id="finSaldo">Rp 0</strong>
                </div>
            </div>

            <div class="filter-pills" id="cashFilterPills">
                <button type="button" class="pill active" onclick="filterCashList('all', this)">Semua</button>
                <button type="button" class="pill" onclick="filterCashList('in', this)">Uang Masuk</button>
                <button type="button" class="pill" onclick="filterCashList('out', this)">Uang Keluar</button>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Riwayat Transaksi Kas</h2>
                </div>
                <div class="list-stack" id="cashHistoryList"></div>
            </div>

            <button type="button" class="fab-btn" onclick="openCashModal('in')" aria-label="Catat Transaksi Kas">+</button>
        </section>

        <!-- ==================== 5. PRODUK & STOK ==================== -->
        <section id="view-produk" class="page-view">
            <div class="product-toolbar">
                <input type="search" id="productSearchInput" class="search-input" placeholder="Cari nama produk..." oninput="renderProducts()">
                <button type="button" class="btn-primary-md" onclick="openProductModal()">+ Produk</button>
            </div>

            <div class="product-cards-stack" id="productsListContainer"></div>
        </section>

        <!-- ==================== 6. LAPORAN KEUANGAN ==================== -->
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
                    <div class="r-metric-row">
                        <span>Omzet Penjualan</span>
                        <strong id="repOmzet">Rp 0</strong>
                    </div>
                    <div class="r-metric-row">
                        <span>Laba Kotor</span>
                        <strong class="text-green" id="repLabaKotor">Rp 0</strong>
                    </div>
                    <div class="r-metric-row">
                        <span>Laba Bersih</span>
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

        <!-- ==================== 7. PENGATURAN ==================== -->
        <section id="view-pengaturan" class="page-view">
            <div class="section-card">
                <div class="section-head">
                    <h2>Foto QRIS Usaha</h2>
                    <button type="button" class="text-link-btn" onclick="navigateTo('beranda')">← Beranda</button>
                </div>
                <p class="field-hint" style="margin-bottom: 12px;">
                    Unggah gambar kode QRIS resmi toko Anda (JPG/PNG/WEBP, maks. 5MB).
                </p>
                <button type="button" class="btn-primary-md full" onclick="document.getElementById('quickQrisFileInput').click()">
                    Pilih Foto QRIS dari Perangkat
                </button>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Identitas Usaha</h2>
                </div>

                <form id="settingsForm" class="mobile-form">
                    <div class="form-group">
                        <label for="setStoreName">Nama Usaha / Toko</label>
                        <input type="text" id="setStoreName" name="store_name" class="input-lg" required>
                    </div>
                    <div class="form-group">
                        <label for="setQrisName">Nama Merchant QRIS</label>
                        <input type="text" id="setQrisName" name="qris_merchant_name" class="input-lg" required>
                    </div>
                    <div class="form-group">
                        <label for="setQrisNmid">Nomor NMID QRIS</label>
                        <input type="text" id="setQrisNmid" name="qris_nmid" class="input-lg">
                    </div>
                    <button type="submit" class="btn-primary-xl">Simpan Pengaturan</button>
                </form>
            </div>

            <!-- Tambah Email Pengguna Baru (Khusus Pemilik) -->
            <div class="section-card">
                <div class="section-head">
                    <h2>Tambah Email Akses</h2>
                </div>
                <form id="addUserForm" class="mobile-form">
                    <div class="form-group">
                        <label for="newUserName">Nama Lengkap</label>
                        <input type="text" id="newUserName" name="full_name" class="input-lg" placeholder="Contoh: Kasir Pagi" required>
                    </div>
                    <div class="form-group">
                        <label for="newUserEmail">Email Login</label>
                        <input type="email" id="newUserEmail" name="email" class="input-lg" placeholder="kasir@umkm.com" required>
                    </div>
                    <div class="form-group">
                        <label for="newUserPass">Kata Sandi</label>
                        <input type="password" id="newUserPass" name="password" class="input-lg" placeholder="Minimal 6 karakter" minlength="6" required>
                    </div>
                    <button type="submit" class="btn-primary-md full">Daftarkan Email</button>
                </form>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Akun Pengguna</h2>
                </div>
                <p class="field-hint" style="margin-bottom: 12px;">
                    Masuk sebagai: <strong><?= htmlspecialchars($_SESSION['full_name'] ?? 'Pemilik') ?></strong> (<?= htmlspecialchars($_SESSION['email'] ?? '') ?>)
                </p>
                <a href="logout.php" class="btn-secondary-xl" style="text-decoration:none; color:#DC2626; border-color:#FECACA; background:#FEE2E2;">
                    Keluar dari Akun
                </a>
            </div>
        </section>

    </main>

    <!-- BOTTOM NAVIGATION BAR (5 MENU UTAMA) -->
    <nav class="bottom-nav" aria-label="Navigasi Utama">
        <button type="button" class="nav-item active" data-target="beranda" onclick="navigateTo('beranda')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/></svg>
            <span>Beranda</span>
        </button>
        <button type="button" class="nav-item" data-target="penjualan" onclick="navigateTo('penjualan')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM3 4h2l2.4 10.4a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4L21 7H6"/></svg>
            <span>Penjualan</span>
        </button>
        <button type="button" class="nav-item nav-qris" data-target="qris" onclick="navigateTo('qris')">
            <div class="qris-nav-pill">
                <svg viewBox="0 0 24 24" class="nav-icon"><path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm9-2h7v7h-7V3zm2 2v3h3V5h-3zM3 14h7v7H3v-7zm2 2v3h3v-3H5zm11 0h2v2h-2v-2zm-2-2h2v2h-2v-2zm4 0h3v3h-3v-3zm-4 4h2v3h-2v-3zm4 1h3v2h-3v-2z"/></svg>
            </div>
            <span>QRIS</span>
        </button>
        <button type="button" class="nav-item" data-target="keuangan" onclick="navigateTo('keuangan')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M3 6h18v12H3V6zm2 2v8h14V8H5zm7 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z"/></svg>
            <span>Keuangan</span>
        </button>
        <button type="button" class="nav-item" data-target="produk" onclick="navigateTo('produk')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M12 2L3 7v10l9 5 9-5V7l-9-5zm0 2.3L18.5 8 12 11.7 5.5 8 12 4.3zM5 9.8l6 3.4v6.5l-6-3.4V9.8zm8 9.9v-6.5l6-3.4v6.5l-6 3.4z"/></svg>
            <span>Produk</span>
        </button>
    </nav>
</div>

<!-- ==================== BOTTOM SHEET: TAMBAH / EDIT PRODUK ==================== -->
<div class="sheet-backdrop hidden" id="productModalBackdrop" onclick="closeModals(event)">
    <div class="bottom-sheet" onclick="event.stopPropagation()">
        <div class="sheet-handle"></div>
        <div class="sheet-header">
            <h3 id="productModalTitle">Tambah Produk</h3>
            <button type="button" class="close-sheet-btn" onclick="forceCloseModals()">✕</button>
        </div>
        <form id="productForm" class="mobile-form">
            <input type="hidden" id="prodId" name="id">
            <div class="form-group">
                <label for="prodName">Nama Produk</label>
                <input type="text" id="prodName" name="name" class="input-lg" placeholder="Contoh: Es Cincau Gula Aren" required>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="prodCost">Harga Modal (Rp)</label>
                    <input type="number" id="prodCost" name="cost_price" class="input-lg" inputmode="numeric" min="0" required>
                </div>
                <div class="form-group">
                    <label for="prodSell">Harga Jual (Rp)</label>
                    <input type="number" id="prodSell" name="sell_price" class="input-lg" inputmode="numeric" min="0" required>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="prodStock">Stok Saat Ini</label>
                    <input type="number" id="prodStock" name="stock" class="input-lg" inputmode="numeric" min="0" required>
                </div>
                <div class="form-group">
                    <label for="prodMinStock">Batas Stok Tipis</label>
                    <input type="number" id="prodMinStock" name="min_stock" class="input-lg" inputmode="numeric" min="1" value="5" required>
                </div>
            </div>
            <button type="submit" class="btn-primary-xl">Simpan Produk</button>
        </form>
    </div>
</div>

<!-- ==================== BOTTOM SHEET: CATAT UANG MASUK / KELUAR ==================== -->
<div class="sheet-backdrop hidden" id="cashModalBackdrop" onclick="closeModals(event)">
    <div class="bottom-sheet" onclick="event.stopPropagation()">
        <div class="sheet-handle"></div>
        <div class="sheet-header">
            <h3 id="cashModalTitle">Catat Transaksi Kas</h3>
            <button type="button" class="close-sheet-btn" onclick="forceCloseModals()">✕</button>
        </div>
        <form id="cashForm" class="mobile-form">
            <div class="form-group">
                <label>Jenis Transaksi</label>
                <div class="segmented-control">
                    <label class="segment-item">
                        <input type="radio" name="type" value="in" id="cashTypeIn" checked onchange="updateCashCategoryOptions()">
                        <span>Uang Masuk</span>
                    </label>
                    <label class="segment-item">
                        <input type="radio" name="type" value="out" id="cashTypeOut" onchange="updateCashCategoryOptions()">
                        <span>Uang Keluar</span>
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label for="cashAmount">Nominal (Rp)</label>
                <input type="number" id="cashAmount" name="amount" class="input-xl-num" inputmode="numeric" min="1" placeholder="0" required>
            </div>
            <div class="form-group">
                <label for="cashCategory">Kategori</label>
                <select id="cashCategory" name="category" class="input-lg"></select>
            </div>
            <div class="form-group">
                <label for="cashNote">Keterangan</label>
                <input type="text" id="cashNote" name="note" class="input-lg" placeholder="Contoh: Beli bahan baku & es batu">
            </div>
            <button type="submit" class="btn-primary-xl">Simpan Transaksi</button>
        </form>
    </div>
</div>

<!-- TOAST NOTIFIKASI -->
<div class="toast-banner hidden" id="toastBanner"></div>

<script src="assets/app.js"></script>
</body>
</html>