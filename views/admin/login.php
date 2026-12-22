<?php
require_once __DIR__ . '/../../includes/init.php';

if (is_admin()) {
    redirect('/views/admin/dashboard.php');
}

$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - RENTCAR</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin-login.css">
</head>

<body class="admin-login-page">

    <main class="admin-login-wrapper">

        <section class="admin-login-brand">
            <a href="/views/customer/catalog.php" class="admin-login-logo">
                RENT<span>CAR.</span>
            </a>

            <div class="admin-login-brand-content">
                <p class="admin-login-eyebrow">ADMINISTRATION / 01</p>

                <h1>Manage<br>With<br>Confidence.</h1>

                <p>
                    Kelola operasional rental kendaraan dalam
                    satu sistem yang terintegrasi.
                </p>
            </div>

            <div class="admin-login-brand-footer">
                <span>RENTCAR MANAGEMENT SYSTEM</span>
                <span>EST. 2026</span>
            </div>
        </section>

        <section class="admin-login-content">

            <div class="admin-login-form-wrapper">

                <div class="admin-login-heading">
                    <p class="section-label">ADMIN PORTAL</p>
                    <h2>Welcome Back.</h2>
                    <p>Silakan masuk menggunakan akun administrator Anda.</p>
                </div>

                <?php if ($error): ?>
                    <div class="admin-login-alert" role="alert">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form action="/actions/admin/login.php" method="POST" class="admin-login-form">
                    <?= csrf_field() ?>

                    <div class="admin-login-field">
                        <label for="email">EMAIL ADDRESS</label>
                        <input type="email" id="email" name="email" maxlength="150" placeholder="admin@example.com"
                            autocomplete="username" required>
                    </div>

                    <div class="admin-login-field">
                        <label for="password">PASSWORD</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="admin-login-submit">
                        SIGN IN
                        <span>→</span>
                    </button>
                </form>

                <div class="admin-login-bottom">
                    <a href="/views/customer/catalog.php">
                        ← Kembali ke halaman utama
                    </a>
                </div>

            </div>

            <footer class="admin-login-copyright">
                © <?= date('Y') ?> RENTCAR. ALL RIGHTS RESERVED.
            </footer>

        </section>

    </main>

</body>

</html>
