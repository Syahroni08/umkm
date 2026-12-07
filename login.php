<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$settings = $pdo->query("SELECT store_name FROM settings WHERE id = 1")->fetch();
$storeName = $settings['store_name'] ?? 'Manajemen UMKM';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errorMsg = 'Email dan kata sandi wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Format email tidak valid.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];

            header('Location: index.php');
            exit;
        } else {
            $errorMsg = 'Email tidak terdaftar atau kata sandi salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#14532D">
    <title>Masuk - <?= htmlspecialchars($storeName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .login-shell {
            width: 100%;
            max-width: 480px;
            min-height: 100dvh;
            margin: 0 auto;
            background-color: var(--bg-gray);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .login-hero {
            background: linear-gradient(155deg, var(--green-dark), var(--green-primary));
            color: var(--white);
            padding: 44px 22px 54px;
            border-radius: 0 0 28px 28px;
        }
        .login-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.16);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .login-hero h1 {
            font-size: 24px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 6px;
        }
        .login-hero p {
            font-size: 13px;
            color: #DCFCE7;
        }
        .login-card-wrap {
            padding: 0 16px;
            margin-top: -32px;
            flex: 1;
        }
        .login-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 22px 18px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }
        .login-card h2 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .login-sub {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 18px;
        }
        .alert-error {
            background: var(--red-soft);
            color: var(--red-main);
            border: 1px solid #FECACA;
            padding: 11px 14px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 14px;
        }
        .password-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrap input {
            padding-right: 68px;
        }
        .toggle-pass-btn {
            position: absolute;
            right: 10px;
            background: var(--bg-gray);
            border: none;
            border-radius: var(--radius-sm);
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            color: var(--green-dark);
            cursor: pointer;
        }
        .private-note {
            margin-top: 16px;
            background: var(--bg-gray);
            color: var(--text-muted);
            padding: 10px 12px;
            border-radius: var(--radius-md);
            font-size: 12px;
            text-align: center;
        }
        .login-footer {
            text-align: center;
            padding: 18px;
            font-size: 12px;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<div class="login-shell">
    <div>
        <div class="login-hero">
            <span class="login-badge">Akses Terbatas Pengelola</span>
            <h1><?= htmlspecialchars($storeName) ?></h1>
            <p>Masuk menggunakan email terdaftar untuk mengelola operasional dan keuangan usaha.</p>
        </div>

        <div class="login-card-wrap">
            <div class="login-card">
                <h2>Masuk Akun</h2>
                <p class="login-sub">Gunakan email dan kata sandi yang telah didaftarkan</p>

                <?php if ($errorMsg !== ''): ?>
                    <div class="alert-error"><?= htmlspecialchars($errorMsg) ?></div>
                <?php endif; ?>

                <form method="POST" action="login.php" class="mobile-form">
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" class="input-lg" placeholder="nama@email.com" autocomplete="email" inputmode="email" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="password-wrap">
                            <input type="password" id="password" name="password" class="input-lg" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                            <button type="button" class="toggle-pass-btn" onclick="togglePassword()">Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-xl">Masuk</button>
                </form>

                <div class="private-note">
                    Pendaftaran akun baru ditutup. Hubungi pemilik usaha untuk akses kasir.
                </div>
            </div>
        </div>
    </div>

    <div class="login-footer">
        Aplikasi Manajemen Keuangan UMKM
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const btn = document.querySelector('.toggle-pass-btn');
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Tutup';
    } else {
        input.type = 'password';
        btn.textContent = 'Lihat';
    }
}
</script>
</body>
</html>