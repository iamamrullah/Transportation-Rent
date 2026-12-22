<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$stmt = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name ASC'
);

$categories = $stmt->fetchAll();

$error = get_flash('error');
$admin = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan - Rental Mobil</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-vehicles.css">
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
    <a href="/views/admin/vehicles/index.php" class="active">Kendaraan</a>
    <a href="/views/admin/categories/index.php" >Kategori</a>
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
                <div class="admin-breadcrumb">Manajemen / Kendaraan / Tambah</div>
                <h1>Tambah Kendaraan</h1>
            </div>

            <div class="admin-topbar-date">ADMIN PANEL</div>
        </header>

        <section class="vehicles-page">

            <div class="vehicles-heading">
                <div>
                    <p class="admin-eyebrow">INVENTARIS</p>
                    <h2>Data Kendaraan Baru</h2>
                    <p>Lengkapi informasi kendaraan untuk menambahkannya ke sistem rental.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="vehicles-alert vehicles-alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <?php if (empty($categories)): ?>

                <div class="vehicle-form-card">
                    <div class="vehicle-form-empty">
                        <h3>Kategori Belum Tersedia</h3>
                        <p>Tambahkan kategori kendaraan terlebih dahulu sebelum mendaftarkan kendaraan baru.</p>

                        <a href="/views/admin/categories/index.php" class="vehicles-add-button">
                            Kelola Kategori
                        </a>
                    </div>
                </div>

            <?php else: ?>

                <div class="vehicle-form-card">

                    <div class="vehicle-form-heading">
                        <h3>Informasi Kendaraan</h3>
                        <p>Isi seluruh informasi yang diperlukan pada formulir berikut.</p>
                    </div>

                    <form action="/actions/admin/vehicles/store.php" method="POST" enctype="multipart/form-data"
                        class="vehicle-form">
                        <?= csrf_field() ?>

                        <div class="vehicle-form-grid">

                            <div class="vehicle-form-group">
                                <label for="name">Nama Kendaraan <span>*</span></label>
                                <input type="text" name="name" id="name" maxlength="120" placeholder="Contoh: Toyota Avanza"
                                    required>
                            </div>

                            <div class="vehicle-form-group">
                                <label for="category_id">Kategori <span>*</span></label>

                                <select name="category_id" id="category_id" required>
                                    <option value="">Pilih kategori</option>

                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= (int) $category['id'] ?>">
                                            <?= e($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="vehicle-form-group">
                                <label for="price_per_day">Harga Sewa per Hari (Rp) <span>*</span></label>
                                <input type="number" name="price_per_day" id="price_per_day" min="1" step="0.01"
                                    placeholder="Contoh: 350000" required>
                            </div>

                            <div class="vehicle-form-group">
                                <label for="capacity">Kapasitas Penumpang <span>*</span></label>
                                <input type="number" name="capacity" id="capacity" min="1" max="255" placeholder="Contoh: 7"
                                    required>
                            </div>

                            <div class="vehicle-form-group vehicle-form-full">
                                <label for="description">Deskripsi Kendaraan</label>
                                <textarea name="description" id="description" rows="5"
                                    placeholder="Tuliskan informasi atau spesifikasi kendaraan..."></textarea>
                            </div>

                            <div class="vehicle-form-group">
                                <label for="status">Status Kendaraan <span>*</span></label>

                                <select name="status" id="status" required>
                                    <option value="available">Tersedia</option>
                                    <option value="maintenance">Dalam Perawatan</option>
                                    <option value="inactive">Tidak Aktif</option>
                                </select>
                            </div>

                            <div class="vehicle-form-group">
                                <label for="photo">Foto Kendaraan</label>

                                <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                <small>Format JPG/PNG, maksimal 10 MB.</small>
                            </div>

                        </div>

                        <div class="vehicle-form-footer">
                            <a href="/views/admin/vehicles/index.php" class="vehicle-cancel-button">
                                Batal
                            </a>

                            <button type="submit" class="vehicles-add-button">
                                Simpan Kendaraan
                            </button>
                        </div>

                    </form>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>

