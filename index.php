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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/tablet.css">
    <link rel="stylesheet" href="assets/laptop.css">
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
        <?php require __DIR__ . '/pages/beranda.php'; ?>

        <!-- ==================== 2. UANG KELUAR ==================== -->
        <?php require __DIR__ . '/pages/penjualan.php'; ?>

        <!-- ==================== 3. PEMBAYARAN ==================== -->
        <?php require __DIR__ . '/pages/qris.php'; ?>

        <!-- ==================== 4. KEUANGAN ==================== -->
        <?php require __DIR__ . '/pages/keuangan.php'; ?>

        <!-- ==================== 5. PRODUK & STOK ==================== -->
        <?php require __DIR__ . '/pages/produk.php'; ?>

        <!-- ==================== 6. LAPORAN KEUANGAN ==================== -->
        <?php require __DIR__ . '/pages/laporan.php'; ?>

        <!-- ==================== 7. PENGATURAN ==================== -->
        <?php require __DIR__ . '/pages/pengaturan.php'; ?>

    </main>

    <?php require __DIR__ . '/components/navigation.php'; ?>
</div>

<?php require __DIR__ . '/components/modals.php'; ?>

<!-- TOAST NOTIFIKASI -->
<div class="toast-banner hidden" id="toastBanner"></div>

<script src="assets/js/core.js"></script>
<script src="assets/js/navigation-dashboard.js"></script>
<script src="assets/js/qris.js"></script>
<script src="assets/js/finance.js"></script>
<script src="assets/js/products.js"></script>
<script src="assets/js/reports.js"></script>
<script src="assets/js/settings.js"></script>
<script src="assets/js/ui.js"></script>
</body>
</html>
