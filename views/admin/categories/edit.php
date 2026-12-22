<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'ID kategori tidak valid.');
    redirect('/views/admin/categories/index.php');
}

$stmt = $pdo->prepare(
    'SELECT id, name, description
     FROM categories
     WHERE id = :id'
);

$stmt->execute(['id' => $id]);
$category = $stmt->fetch();

if (!$category) {
    set_flash('error', 'Kategori tidak ditemukan.');
    redirect('/views/admin/categories/index.php');
}

$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Rental Mobil</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-vehicles.css">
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
                <div class="admin-avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <span>Admin</span>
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
                <p class="admin-breadcrumb">ADMIN / KATEGORI / EDIT</p>
                <h1>Edit Kategori</h1>
            </div>

            <div class="admin-topbar-date">
                <?= date('d F Y') ?>
            </div>
        </header>

        <section class="categories-page">

            <div class="categories-heading">
                <div>
                    <p class="admin-eyebrow">MANAJEMEN KATEGORI</p>
                    <h2>Edit Kategori</h2>
                    <p>Perbarui informasi kategori kendaraan.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="vehicles-alert vehicles-alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <div class="vehicle-form-card">

                <div class="vehicle-form-heading">
                    <h3>Informasi Kategori</h3>
                    <p>Sesuaikan informasi kategori yang ingin diperbarui.</p>
                </div>

                <form action="/actions/admin/categories/update.php" method="POST" class="vehicle-form">
                    <?= csrf_field() ?>

                    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">

                    <div class="vehicle-form-grid">

                        <div class="vehicle-form-group vehicle-form-full">
                            <label for="name">Nama Kategori <span>*</span></label>
                            <input type="text" id="name" name="name" maxlength="80" value="<?= e($category['name']) ?>"
                                required>
                            <small>Nama kategori maksimal 80 karakter.</small>
                        </div>

                        <div class="vehicle-form-group vehicle-form-full">
                            <label for="description">Deskripsi</label>
                            <textarea id="description" name="description" rows="4"
                                placeholder="Tuliskan deskripsi kategori..."><?= e($category['description'] ?? '') ?></textarea>
                        </div>

                    </div>

                    <div class="vehicle-form-footer">
                        <a href="/views/admin/categories/index.php" class="vehicle-cancel-button">
                            Batal
                        </a>

                        <button type="submit" class="vehicles-add-button">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>

        </section>

    </main>

</body>

</html>

