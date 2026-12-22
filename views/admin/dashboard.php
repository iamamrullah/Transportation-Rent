<?php
require_once __DIR__ . '/../../includes/init.php';
require_admin();

$admin = $_SESSION['admin'];

$vehicleStats = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'available') AS available,
        SUM(status = 'maintenance') AS maintenance
    FROM vehicles
")->fetch();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rental Mobil</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-dashboard.css">
</head>

<body class="admin-dashboard-page">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <a href="/views/admin/dashboard.php">RENTCAR<span>.</span></a>
            <p>MANAGEMENT SYSTEM</p>
        </div>

        <p class="admin-sidebar-label">MENU UTAMA</p>

        <nav class="admin-nav">
    <a href="/views/admin/dashboard.php" class="active">Dashboard</a>
    <a href="/views/admin/vehicles/index.php" >Kendaraan</a>
    <a href="/views/admin/categories/index.php" >Kategori</a>
    <a href="/views/admin/bookings/index.php" >Booking</a>
    <a href="/views/admin/payments/index.php" >Pembayaran</a>
</nav>

        <div class="admin-sidebar-bottom">
            <div class="admin-profile">
                <div class="admin-avatar">
                    <?= strtoupper(substr($admin['name'], 0, 1)) ?>
                </div>
                <div>
                    <strong><?= e($admin['name']) ?></strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="/actions/admin/logout.php" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout">
                    Logout â†’
                </button>
            </form>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <span class="admin-breadcrumb">RENTCAR / OVERVIEW</span>
                <h1>Dashboard</h1>
            </div>

            <div class="admin-topbar-date">
                <?= date('d F Y') ?>
            </div>
        </header>

        <section class="admin-welcome">
            <div>
                <span class="admin-eyebrow">OVERVIEW</span>
                <h2>Selamat datang, <?= e($admin['name']) ?>.</h2>
                <p>Berikut ringkasan pengelolaan kendaraan rental mobil.</p>
            </div>
        </section>

        <section class="admin-stats-grid">

            <article class="admin-stat-card">
                <span>Total Kendaraan</span>
                <strong><?= (int) $vehicleStats['total'] ?></strong>
                <small><?= (int) $vehicleStats['available'] ?> kendaraan tersedia</small>
            </article>

            <article class="admin-stat-card">
                <span>Kendaraan Maintenance</span>
                <strong><?= (int) $vehicleStats['maintenance'] ?></strong>
                <small>Dari <?= (int) $vehicleStats['total'] ?> kendaraan</small>
            </article>

        </section>

        <footer class="admin-footer">
            RENTCAR ADMINISTRATION PANEL Â© <?= date('Y') ?>
        </footer>

    </main>

</body>

</html>
