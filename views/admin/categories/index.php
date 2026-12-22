<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$stmt = $pdo->query(
    'SELECT
        c.id,
        c.name,
        c.description,
        c.created_at,
        COUNT(v.id) AS vehicle_count
     FROM categories c
     LEFT JOIN vehicles v ON v.category_id = c.id
     GROUP BY c.id, c.name, c.description, c.created_at
     ORDER BY c.id DESC'
);

$categories = $stmt->fetchAll();

$success = get_flash('success');
$error = get_flash('error');
$admin = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - Rental Mobil</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-categories.css">
</head>

<body class="admin-dashboard-page">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <a href="/views/admin/dashboard.php">RENTCAR<span>.</span></a>
            <p>MANAGEMENT SYSTEM</p>
        </div>

        <div class="admin-sidebar-label">MENU UTAMA</div>

        <nav class="admin-nav">
    <a href="/views/admin/dashboard.php" >Dashboard</a>
    <a href="/views/admin/vehicles/index.php" >Kendaraan</a>
    <a href="/views/admin/categories/index.php" class="active">Kategori</a>
    <a href="/views/admin/bookings/index.php" >Booking</a>
    <a href="/views/admin/payments/index.php" >Pembayaran</a>
</nav>

        <div class="admin-sidebar-bottom">
            <div class="admin-profile">
                <div class="admin-avatar">
                    <?= e(strtoupper(substr($admin['name'], 0, 1))) ?>
                </div>

                <div>
                    <strong><?= e($admin['name']) ?></strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="/actions/admin/logout.php" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <div class="admin-breadcrumb">Manajemen / Kategori</div>
                <h1>Manajemen Kategori</h1>
            </div>

            <div class="admin-topbar-date">ADMIN PANEL</div>
        </header>

        <section class="categories-page">

            <div class="categories-heading">
                <div>
                    <p class="admin-eyebrow">KATEGORISASI</p>
                    <h2>Daftar Kategori</h2>
                    <p>Kelola kategori untuk mengelompokkan kendaraan rental.</p>
                </div>

                <a href="create.php" class="categories-add-button">Tambah Kategori</a>
            </div>

            <?php if ($success): ?>
                <div class="vehicles-alert vehicles-alert-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="vehicles-alert vehicles-alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <div class="categories-summary">

                <div>
                    <span>TOTAL KATEGORI</span>
                    <strong><?= count($categories) ?></strong>
                </div>

                <div>
                    <span>TOTAL KENDARAAN TERDAFTAR</span>
                    <strong>
                        <?= array_sum(array_map(
                            fn($category) => (int) $category['vehicle_count'],
                            $categories
                        )) ?>
                    </strong>
                </div>

            </div>

            <div class="categories-table-card">

                <div class="categories-table-heading">
                    <div>
                        <h3>Seluruh Kategori</h3>
                        <p><?= count($categories) ?> kategori terdaftar</p>
                    </div>
                </div>

                <?php if (empty($categories)): ?>

                    <div class="vehicles-empty">
                        <h3>Belum Ada Kategori</h3>
                        <p>Tambahkan kategori pertama untuk mengelompokkan kendaraan.</p>
                    </div>

                <?php else: ?>

                    <div class="categories-table-wrapper">
                        <table class="categories-table">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA KATEGORI</th>
                                    <th>DESKRIPSI</th>
                                    <th>JUMLAH KENDARAAN</th>
                                    <th>TANGGAL DIBUAT</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($categories as $index => $category): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>

                                        <td>
                                            <strong class="category-name">
                                                <?= e($category['name']) ?>
                                            </strong>
                                        </td>

                                        <td class="category-description">
                                            <?= e($category['description'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <span class="category-count">
                                                <?= (int) $category['vehicle_count'] ?> kendaraan
                                            </span>
                                        </td>

                                        <td>
                                            <?= e(date('d/m/Y', strtotime($category['created_at']))) ?>
                                        </td>

                                        <td>
                                            <div class="category-actions">
                                                <a href="/views/admin/categories/edit.php?id=<?= (int) $category['id'] ?>"
                                                    class="vehicle-edit-button">
                                                    Edit
                                                </a>

                                                <form action="/actions/admin/categories/delete.php" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    <?= csrf_field() ?>

                                                    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">

                                                    <button type="submit" class="vehicle-delete-button">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

</body>

</html>

