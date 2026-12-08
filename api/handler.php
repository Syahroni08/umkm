<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'error', 'message' => 'Sesi berakhir. Silakan masuk kembali.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$action = $_REQUEST['action'] ?? '';

if ($action === 'export_csv') {
    exportReportCsv($pdo);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

try {
    switch ($action) {
        case 'get_bootstrap':
            echo json_encode(getBootstrapData($pdo));
            break;

        case 'get_dashboard_chart':
            echo json_encode(getDashboardChart($pdo));
            break;

        case 'save_product':
            echo json_encode(saveProduct($pdo));
            break;

        case 'delete_product':
            echo json_encode(deleteProduct($pdo));
            break;

        case 'create_sale':
            echo json_encode(createSale($pdo));
            break;

        case 'confirm_payment':
            echo json_encode(confirmPayment($pdo));
            break;

        case 'upload_qris':
            echo json_encode(uploadQrisImage($pdo));
            break;

        case 'create_cash_flow':
            echo json_encode(createCashFlow($pdo));
            break;

        case 'get_report':
            echo json_encode(getFinancialReport($pdo));
            break;

        case 'save_settings':
            echo json_encode(saveSettings($pdo));
            break;

        case 'add_user':
            echo json_encode(addNewUser($pdo));
            break;

        default:
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenal']);
    }
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

function getDashboardChart(PDO $pdo): array
{
    $start = $_GET['start_date'] ?? '';
    $end = $_GET['end_date'] ?? '';
    $startDate = DateTime::createFromFormat('!Y-m-d', $start);
    $endDate = DateTime::createFromFormat('!Y-m-d', $end);
    if (!$startDate || $startDate->format('Y-m-d') !== $start || !$endDate || $endDate->format('Y-m-d') !== $end) {
        throw new InvalidArgumentException('Rentang tanggal grafik tidak valid.');
    }
    $accountStmt = $pdo->prepare('SELECT created_at::date AS account_created_at FROM users WHERE id = ?');
    $accountStmt->execute([(int)$_SESSION['user_id']]);
    $accountCreatedAt = $accountStmt->fetchColumn();
    if (!$accountCreatedAt) {
        throw new InvalidArgumentException('Tanggal pembuatan akun tidak ditemukan.');
    }
    $today = new DateTimeImmutable('today');
    if ($start < $accountCreatedAt || $end > $today->format('Y-m-d')) {
        throw new InvalidArgumentException('Grafik hanya tersedia sejak tanggal akun dibuat sampai hari ini.');
    }
    if ($startDate > $endDate || $startDate->diff($endDate)->days > 3650) {
        throw new InvalidArgumentException('Rentang grafik maksimal 10 tahun.');
    }

    $stmt = $pdo->prepare("
        SELECT TO_CHAR(days.day, 'DD/MM') AS label,
               COALESCE(SUM(s.total_amount), 0) AS value
        FROM generate_series(CAST(? AS DATE), CAST(? AS DATE), INTERVAL '1 day') AS days(day)
        LEFT JOIN sales s
          ON s.created_at >= days.day
         AND s.created_at < days.day + INTERVAL '1 day'
        GROUP BY days.day
        ORDER BY days.day
    ");
    $stmt->execute([$start, $end]);
    $rows = array_map(static function (array $row): array {
        return ['label' => $row['label'], 'value' => (float)$row['value']];
    }, $stmt->fetchAll());

    return ['status' => 'success', 'chart' => $rows];
}

function getBootstrapData(PDO $pdo): array
{
    $settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();
    $accountStmt = $pdo->prepare('SELECT created_at::date AS account_created_at FROM users WHERE id = ?');
    $accountStmt->execute([(int)$_SESSION['user_id']]);
    $accountCreatedAt = $accountStmt->fetchColumn();

    $salesSummary = $pdo->query("
        SELECT 
            COALESCE(SUM(total_amount), 0) AS total_omzet,
            COALESCE(SUM(CASE WHEN product_id IS NOT NULL THEN gross_profit ELSE 0 END), 0) AS laba_kotor,
            COALESCE(SUM(CASE WHEN product_id IS NOT NULL THEN gross_profit - (unit_additional_cost * qty) ELSE 0 END), 0) AS laba_bersih
        FROM sales
    ")->fetch();

    $cashSummary = $pdo->query("
        SELECT 
            COALESCE(SUM(CASE WHEN type = 'in' THEN amount ELSE 0 END), 0) AS kas_masuk,
            COALESCE(SUM(CASE WHEN type = 'out' THEN amount ELSE 0 END), 0) AS kas_keluar
        FROM cash_flows
    ")->fetch();

    $totalOmzet = (float)$salesSummary['total_omzet'];
    $labaKotor  = (float)$salesSummary['laba_kotor'];
    $labaBersih = (float)$salesSummary['laba_bersih'];
    $kasMasuk   = (float)$cashSummary['kas_masuk'];
    $kasKeluar  = (float)$cashSummary['kas_keluar'];
    $saldoKas   = $kasMasuk - $kasKeluar;

    $chartStmt = $pdo->query("
        SELECT 
            TO_CHAR(DATE(created_at), 'YYYY-MM-DD') AS tgl,
            COALESCE(SUM(total_amount), 0) AS omzet,
            COALESCE(SUM(CASE WHEN product_id IS NOT NULL THEN gross_profit ELSE 0 END), 0) AS profit
        FROM sales
        WHERE created_at >= CURRENT_DATE - INTERVAL '6 days'
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at) ASC
    ");
    $chartRows = $chartStmt->fetchAll();

    $products = $pdo->query("SELECT * FROM products ORDER BY name ASC")->fetchAll();

    $lowStockStmt = $pdo->query("
        SELECT * FROM products 
        WHERE stock <= min_stock 
        ORDER BY stock ASC
    ");
    $lowStocks = $lowStockStmt->fetchAll();

    $sales = $pdo->query("SELECT * FROM sales ORDER BY created_at DESC, id DESC LIMIT 30")->fetchAll();

    $cashFlows = $pdo->query("SELECT * FROM cash_flows ORDER BY created_at DESC, id DESC LIMIT 40")->fetchAll();

    return [
        'status' => 'success',
        'settings' => $settings,
        'account_created_at' => $accountCreatedAt ?: date('Y-m-d'),
        'metrics' => [
            'total_omzet' => $totalOmzet,
            'laba_kotor'  => $labaKotor,
            'laba_bersih' => $labaBersih,
            'saldo_kas'   => $saldoKas,
            'kas_masuk'   => $kasMasuk,
            'kas_keluar'  => $kasKeluar
        ],
        'chart_7_days' => $chartRows,
        'products'     => $products,
        'low_stocks'   => $lowStocks,
        'sales'        => $sales,
        'cash_flows'   => $cashFlows
    ];
}

function saveProduct(PDO $pdo): array
{
    $id        = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
    $name      = trim($_POST['name'] ?? '');
    $costPrice = (float)($_POST['cost_price'] ?? 0);
    $additionalCost = (float)($_POST['additional_cost'] ?? 0);
    $sellPrice = (float)($_POST['sell_price'] ?? 0);
    $stock     = (int)($_POST['stock'] ?? 0);
    $minStock  = (int)($_POST['min_stock'] ?? 5);

    if ($name === '') {
        throw new Exception('Nama produk wajib diisi.');
    }
    if ($sellPrice < 0 || $costPrice < 0 || $additionalCost < 0 || $stock < 0) {
        throw new Exception('Harga dan stok tidak boleh bernilai negatif.');
    }

    if ($id) {
        $stmt = $pdo->prepare("
            UPDATE products 
            SET name = ?, cost_price = ?, additional_cost = ?, sell_price = ?, stock = ?, min_stock = ?, updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$name, $costPrice, $additionalCost, $sellPrice, $stock, $minStock, $id]);
        $msg = 'Produk berhasil diperbarui.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO products (name, cost_price, additional_cost, sell_price, stock, min_stock)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $costPrice, $additionalCost, $sellPrice, $stock, $minStock]);
        $msg = 'Produk baru berhasil ditambahkan.';
    }

    return ['status' => 'success', 'message' => $msg];
}

function deleteProduct(PDO $pdo): array
{
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        throw new Exception('ID produk tidak valid.');
    }
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return ['status' => 'success', 'message' => 'Produk berhasil dihapus.'];
}

function createSale(PDO $pdo): array
{
    $productId     = (int)($_POST['product_id'] ?? 0);
    $qty           = (int)($_POST['qty'] ?? 0);
    $paymentMethod = $_POST['payment_method'] ?? 'Tunai';

    if ($productId <= 0 || $qty <= 0) {
        throw new Exception('Pilih produk dan masukkan jumlah minimal 1.');
    }
    if (!in_array($paymentMethod, ['Tunai', 'QRIS'], true)) {
        $paymentMethod = 'Tunai';
    }

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        throw new Exception('Produk tidak ditemukan.');
    }
    if ((int)$product['stock'] < $qty) {
        throw new Exception("Stok tidak mencukupi. Sisa stok {$product['name']}: {$product['stock']}.");
    }

    $unitCost    = (float)$product['cost_price'];
    $unitAdditionalCost = (float)$product['additional_cost'];
    $unitPrice   = (float)$product['sell_price'];
    $totalAmount = $unitPrice * $qty;
    $grossProfit = ($unitPrice - $unitCost) * $qty;
    $invoiceCode = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

    $insertSale = $pdo->prepare("
        INSERT INTO sales (invoice_code, product_id, product_name, qty, unit_cost, unit_additional_cost, unit_price, total_amount, gross_profit, payment_method)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $insertSale->execute([
        $invoiceCode,
        $productId,
        $product['name'],
        $qty,
        $unitCost,
        $unitAdditionalCost,
        $unitPrice,
        $totalAmount,
        $grossProfit,
        $paymentMethod
    ]);

    $updateStock = $pdo->prepare("UPDATE products SET stock = stock - ?, updated_at = NOW() WHERE id = ? AND stock >= ? RETURNING stock");
    $updateStock->execute([$qty, $productId, $qty]);
    $remainingStock = $updateStock->fetchColumn();
    if ($remainingStock === false) {
        throw new Exception('Stok produk berubah atau tidak mencukupi. Silakan muat ulang data lalu coba lagi.');
    }

    $insertCash = $pdo->prepare("
        INSERT INTO cash_flows (type, category, amount, note, reference_code)
        VALUES ('in', ?, ?, ?, ?)
    ");
    $insertCash->execute([
        'Penjualan ' . $paymentMethod,
        $totalAmount,
        "Penjualan {$product['name']} ({$qty}x)",
        $invoiceCode
    ]);

    $pdo->commit();

    return [
        'status' => 'success',
        'message' => "Penjualan {$invoiceCode} berhasil dicatat!",
        'invoice_code' => $invoiceCode,
        'remaining_stock' => (int)$remainingStock
    ];
}

function confirmPayment(PDO $pdo): array
{
    $items = json_decode($_POST['items'] ?? '[]', true);
    $note = trim($_POST['note'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? '';
    if (!in_array($paymentMethod, ['Tunai', 'QRIS'], true)) {
        throw new Exception('Metode pembayaran tidak valid.');
    }
    if (!is_array($items) || count($items) === 0) {
        throw new Exception('Keranjang kosong. Pilih produk terlebih dahulu.');
    }

    $quantities = [];
    foreach ($items as $item) {
        $productId = (int)($item['product_id'] ?? 0);
        $qty = (int)($item['qty'] ?? 0);
        if ($productId <= 0 || $qty <= 0) {
            throw new Exception('Data produk atau jumlah pembelian tidak valid.');
        }
        $quantities[$productId] = ($quantities[$productId] ?? 0) + $qty;
    }
    ksort($quantities);

    $pdo->beginTransaction();
    $products = [];
    $lockProduct = $pdo->prepare('SELECT * FROM products WHERE id = ? FOR UPDATE');
    foreach ($quantities as $productId => $qty) {
        $lockProduct->execute([$productId]);
        $product = $lockProduct->fetch();
        if (!$product) {
            throw new Exception('Salah satu produk tidak ditemukan. Muat ulang halaman lalu coba lagi.');
        }
        if ((int)$product['stock'] < $qty) {
            throw new Exception("Stok {$product['name']} tidak mencukupi. Sisa stok: {$product['stock']}.");
        }
        $products[$productId] = $product;
    }

    $invoicePrefix = $paymentMethod === 'QRIS' ? 'QRIS-' : 'CASH-';
    $invoiceCode = $invoicePrefix . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
    $totalAmount = 0;
    $saleStmt = $pdo->prepare("
        INSERT INTO sales (invoice_code, product_id, product_name, qty, unit_cost, unit_additional_cost, unit_price, total_amount, gross_profit, payment_method)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ?, updated_at = NOW() WHERE id = ? AND stock >= ? RETURNING stock');
    $lineNumber = 0;
    $itemDescriptions = [];

    foreach ($quantities as $productId => $qty) {
        $product = $products[$productId];
        $unitCost = (float)$product['cost_price'];
        $unitAdditionalCost = (float)$product['additional_cost'];
        $unitPrice = (float)$product['sell_price'];
        $lineTotal = $unitPrice * $qty;
        $grossProfit = ($unitPrice - $unitCost) * $qty;
        $lineNumber++;
        $lineInvoice = $invoiceCode . '-' . str_pad((string)$lineNumber, 2, '0', STR_PAD_LEFT);

        $saleStmt->execute([$lineInvoice, $productId, $product['name'], $qty, $unitCost, $unitAdditionalCost, $unitPrice, $lineTotal, $grossProfit, $paymentMethod]);
        $stockStmt->execute([$qty, $productId, $qty]);
        if ($stockStmt->fetchColumn() === false) {
            throw new Exception("Stok {$product['name']} berubah. Muat ulang halaman lalu coba lagi.");
        }

        $totalAmount += $lineTotal;
        $itemDescriptions[] = $product['name'] . ' (' . $qty . 'x)';
    }

    $cashNote = $paymentMethod . ': ' . implode(', ', $itemDescriptions);
    if ($note !== '') $cashNote .= ' — ' . $note;
    $insertCash = $pdo->prepare("
        INSERT INTO cash_flows (type, category, amount, note, reference_code)
        VALUES ('in', ?, ?, ?, ?)
    ");
    $insertCash->execute(['Penjualan ' . $paymentMethod, $totalAmount, mb_substr($cashNote, 0, 255), $invoiceCode]);
    $pdo->commit();

    return [
        'status' => 'success',
        'message' => $paymentMethod === 'Tunai'
            ? 'Pembayaran tunai dicatat dan stok produk diperbarui.'
            : 'Pembayaran QRIS diterima, penjualan dicatat, dan stok produk diperbarui.',
        'invoice_code' => $invoiceCode,
        'total_amount' => $totalAmount
    ];
}

function uploadQrisImage(PDO $pdo): array
{
    if (!isset($_FILES['qris_file']) || $_FILES['qris_file']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Pilih file foto QRIS terlebih dahulu.');
    }

    $file = $_FILES['qris_file'];
    $maxSize = 5 * 1024 * 1024;
    if ($file['size'] >$maxSize) {
        throw new Exception('Ukuran foto maksimal 5 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  =$finfo->file($file['tmp_name']);$allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedMimes[$mime])) {
        throw new Exception('Format gambar harus JPG, PNG, atau WEBP.');
    }

    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $oldImage =$pdo->query("SELECT qris_image FROM settings WHERE id = 1")->fetchColumn();
    if ($oldImage && file_exists(__DIR__ . '/../' .$oldImage)) {
        @unlink(__DIR__ . '/../' . $oldImage);
    }

    $fileName   = 'qris_' . time() . '.' . $allowedMimes[$mime];$targetPath = $uploadDir .$fileName;
    $dbPath     = 'uploads/' .$fileName;

    if (!move_uploaded_file($file['tmp_name'],$targetPath)) {
        throw new Exception('Gagal menyimpan foto QRIS ke server.');
    }

    $stmt =$pdo->prepare("UPDATE settings SET qris_image = ? WHERE id = 1");
    $stmt->execute([$dbPath]);

    return [
        'status'     => 'success',
        'message'    => 'Foto QRIS berhasil diunggah!',
        'qris_image' => $dbPath
    ];
}

function createCashFlow(PDO $pdo): array
{
    $type     =$_POST['type'] ?? '';
    $category = trim($_POST['category'] ?? '');
    $amount   = (float)($_POST['amount'] ?? 0);
    $note     = trim($_POST['note'] ?? '');

    if (!in_array($type, ['in', 'out'], true)) {
        throw new Exception('Jenis transaksi kas tidak valid.');
    }
    if ($amount <= 0) {
        throw new Exception('Nominal transaksi harus lebih dari Rp 0.');
    }
    if ($category === '') {
        $category =$type === 'in' ? 'Pemasukan Lainnya' : 'Pengeluaran Operasional';
    }

    $refCode = ($type === 'in' ? 'IN-' : 'OUT-') . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

    $stmt =$pdo->prepare("
        INSERT INTO cash_flows (type, category, amount, note, reference_code)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$type,$category, $amount, $note, $refCode]);

    return [
        'status' => 'success',
        'message' => $type === 'in' ? 'Uang masuk berhasil dicatat.' : 'Uang keluar berhasil dicatat.'
    ];
}

function getFinancialReport(PDO $pdo): array
{
    $period    =$_GET['period'] ?? 'daily';
    $startDate =$_GET['start_date'] ?? date('Y-m-01');
    $endDate   =$_GET['end_date'] ?? date('Y-m-d');

    $startDt =$startDate . ' 00:00:00';
    $endDt   =$endDate . ' 23:59:59';

    $sStmt =$pdo->prepare("
        SELECT 
            COALESCE(SUM(total_amount), 0) AS omzet,
            COALESCE(SUM(CASE WHEN product_id IS NOT NULL THEN gross_profit ELSE 0 END), 0) AS laba_kotor,
            COALESCE(SUM(CASE WHEN product_id IS NOT NULL THEN gross_profit - (unit_additional_cost * qty) ELSE 0 END), 0) AS laba_bersih,
            COUNT(*) AS total_trx
        FROM sales
        WHERE created_at BETWEEN ? AND ?
    ");
    $sStmt->execute([$startDt,$endDt]);
    $sData =$sStmt->fetch();

    $cStmt =$pdo->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN type = 'in' THEN amount ELSE 0 END), 0) AS kas_masuk,
            COALESCE(SUM(CASE WHEN type = 'out' THEN amount ELSE 0 END), 0) AS kas_keluar
        FROM cash_flows
        WHERE created_at BETWEEN ? AND ?
    ");
    $cStmt->execute([$startDt,$endDt]);
    $cData =$cStmt->fetch();

    $omzet      = (float)$sData['omzet'];$labaKotor  = (float)$sData['laba_kotor'];$labaBersih = (float)$sData['laba_bersih'];$kasMasuk   = (float)$cData['kas_masuk'];$kasKeluar  = (float)$cData['kas_keluar'];

    if ($period === 'weekly') {$groupExpr = "TO_CHAR(created_at, 'IYYY-\"W\"IW')";
    } elseif ($period === 'monthly') {$groupExpr = "TO_CHAR(created_at, 'YYYY-MM')";
    } else {
        $groupExpr = "TO_CHAR(created_at, 'DD/MM')";
    }

    $gStmt =$pdo->prepare("
        SELECT 
            {$groupExpr} AS label,
            COALESCE(SUM(total_amount), 0) AS omzet,
            COALESCE(SUM(CASE WHEN product_id IS NOT NULL THEN gross_profit ELSE 0 END), 0) AS laba_kotor
        FROM sales
        WHERE created_at BETWEEN ? AND ?
        GROUP BY label
        ORDER BY MIN(created_at) ASC
    ");
    $gStmt->execute([$startDt,$endDt]);
    $chart =$gStmt->fetchAll();

    return [
        'status' => 'success',
        'summary' => [
            'omzet'       => $omzet,
            'laba_kotor'  => $labaKotor,
            'laba_bersih' => $labaBersih,
            'kas_masuk'   => $kasMasuk,
            'kas_keluar'  => $kasKeluar,
            'total_trx'   => (int)$sData['total_trx']
        ],
        'chart' => $chart
    ];
}

function saveSettings(PDO $pdo): array
{
    $storeName = trim($_POST['store_name'] ?? '');
    $qrisName  = trim($_POST['qris_merchant_name'] ?? '');
    $qrisNmid  = trim($_POST['qris_nmid'] ?? '');

    if ($storeName === '' ||$qrisName === '') {
        throw new Exception('Nama usaha dan nama merchant QRIS wajib diisi.');
    }

    $stmt =$pdo->prepare("
        UPDATE settings 
        SET store_name = ?, qris_merchant_name = ?, qris_nmid = ?
        WHERE id = 1
    ");
    $stmt->execute([$storeName, strtoupper($qrisName),$qrisNmid]);

    return ['status' => 'success', 'message' => 'Pengaturan usaha berhasil disimpan.'];
}

function addNewUser(PDO $pdo): array
{
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password =$_POST['password'] ?? '';
    $role     = trim($_POST['role'] ?? 'Kasir');

    if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Nama lengkap dan alamat email valid wajib diisi.');
    }
    if (strlen($password) < 6) {
        throw new Exception('Kata sandi minimal 6 karakter.');
    }
    if (!in_array($role, ['Pemilik', 'Kasir'], true)) {$role = 'Kasir';
    }

    $check =$pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->execute([$email]);
    if ($check->fetch()) {
        throw new Exception('Email tersebut sudah terdaftar.');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt =$pdo->prepare("
        INSERT INTO users (email, password, full_name, role)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$email,$hash, $fullName,$role]);

    return ['status' => 'success', 'message' => "Akun {$email} berhasil ditambahkan."];
}

function exportReportCsv(PDO $pdo): void
{
    $startDate =$_GET['start_date'] ?? date('Y-m-01');
    $endDate   =$_GET['end_date'] ?? date('Y-m-d');
    $startDt   =$startDate . ' 00:00:00';
    $endDt     =$endDate . ' 23:59:59';

    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename=Laporan_Keuangan_UMKM_{$startDate}_sd_{$endDate}.csv");

    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

    fputcsv($out, ['LAPORAN KEUANGAN & ARUS KAS UMKM']);
    fputcsv($out, ['Periode', "$startDate s/d$endDate"]);
    fputcsv($out, []);
    fputcsv($out, ['Tanggal & Waktu', 'Kode Referensi', 'Jenis', 'Kategori', 'Keterangan', 'Nominal (Rp)']);

    $stmt =$pdo->prepare("
        SELECT created_at, reference_code, type, category, note, amount
        FROM cash_flows
        WHERE created_at BETWEEN ? AND ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$startDt,$endDt]);

    while ($row =$stmt->fetch()) {
        fputcsv($out, [
            $row['created_at'],$row['reference_code'],
            $row['type'] === 'in' ? 'Uang Masuk' : 'Uang Keluar',$row['category'],
            $row['note'],$row['amount']
        ]);
    }

    fclose($out);
}
