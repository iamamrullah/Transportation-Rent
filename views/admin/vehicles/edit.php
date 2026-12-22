
<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'ID kendaraan tidak valid.');
    redirect('/views/admin/vehicles/index.php');
}

$stmt = $pdo->prepare(
    'SELECT id, category_id, name, description,
            price_per_day, capacity, photo, status
     FROM vehicles
     WHERE id = :id'
);

$stmt->execute(['id' => $id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    set_flash('error', 'Kendaraan tidak ditemukan.');
    redirect('/views/admin/vehicles/index.php');
}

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
    <title>Edit Kendaraan - Rental Mobil</title>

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
                <div class="admin-breadcrumb">Manajemen / Kendaraan / Edit</div>
                <h1>Edit Kendaraan</h1>
            </div>

            <div class="admin-topbar-date">ADMIN PANEL</div>
        </header>

        <section class="vehicles-page">

            <div class="vehicles-heading">
                <div>
                    <p class="admin-eyebrow">INVENTARIS</p>
                    <h2>Perbarui Data Kendaraan</h2>
                    <p>Ubah informasi kendaraan sesuai kondisi terbaru.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="vehicles-alert vehicles-alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <div class="vehicle-form-card">

                <div class="vehicle-form-heading">
                    <h3>Informasi Kendaraan</h3>
                    <p>Perbarui data kendaraan pada formulir berikut.</p>
                </div>

                <form
                    action="/actions/admin/vehicles/update.php"
                    method="POST"
                    enctype="multipart/form-data"
                    class="vehicle-form"
                >
                    <?= csrf_field() ?>

                    <input type="hidden" name="id" value="<?= (int) $vehicle['id'] ?>">

                    <div class="vehicle-form-grid">

                        <div class="vehicle-form-group">
                            <label for="name">Nama Kendaraan <span>*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                maxlength="120"
                                value="<?= e($vehicle['name']) ?>"
                                required
                            >
                        </div>

                        <div class="vehicle-form-group">
                            <label for="category_id">Kategori <span>*</span></label>

                            <select name="category_id" id="category_id" required>
                                <?php foreach ($categories as $category): ?>
                                    <option
                                        value="<?= (int) $category['id'] ?>"
                                        <?= (int) $vehicle['category_id'] === (int) $category['id'] ? 'selected' : '' ?>
                                    >
                                        <?= e($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="vehicle-form-group">
                            <label for="price_per_day">Harga Sewa per Hari (Rp) <span>*</span></label>
                            <input
                                type="number"
                                name="price_per_day"
                                id="price_per_day"
                                min="1"
                                step="0.01"
                                value="<?= e($vehicle['price_per_day']) ?>"
                                required
                            >
                        </div>

                        <div class="vehicle-form-group">
                            <label for="capacity">Kapasitas Penumpang <span>*</span></label>
                            <input
                                type="number"
                                name="capacity"
                                id="capacity"
                                min="1"
                                max="255"
                                value="<?= (int) $vehicle['capacity'] ?>"
                                required
                            >
                        </div>

                        <div class="vehicle-form-group vehicle-form-full">
                            <label for="description">Deskripsi Kendaraan</label>
                            <textarea
                                name="description"
                                id="description"
                                rows="5"
                                placeholder="Tuliskan informasi atau spesifikasi kendaraan..."
                            ><?= e($vehicle['description']) ?></textarea>
                        </div>

                        <div class="vehicle-form-group">
                            <label for="status">Status Kendaraan <span>*</span></label>

                            <select name="status" id="status" required>
                                <option value="available" <?= $vehicle['status'] === 'available' ? 'selected' : '' ?>>
                                    Tersedia
                                </option>

                                <option value="maintenance" <?= $vehicle['status'] === 'maintenance' ? 'selected' : '' ?>>
                                    Dalam Perawatan
                                </option>

                                <option value="inactive" <?= $vehicle['status'] === 'inactive' ? 'selected' : '' ?>>
                                    Tidak Aktif
                                </option>
                            </select>
                        </div>

                        <div class="vehicle-form-group">
                            <label>Foto Saat Ini</label>

                            <?php if ($vehicle['photo']): ?>
                                <img
                                    src="/uploads/<?= e($vehicle['photo']) ?>"
                                    alt="<?= e($vehicle['name']) ?>"
                                    class="vehicle-current-photo"
                                >
                            <?php else: ?>
                                <div class="vehicle-no-current-photo">
                                    Belum ada foto kendaraan.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="vehicle-form-group vehicle-form-full">
                            <label for="photo">Ganti Foto Kendaraan (Opsional)</label>

                            <input
                                type="file"
                                name="photo"
                                id="photo"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            >

                            <small>JPG/PNG, maksimal 10 MB. Kosongkan jika tidak ingin mengganti foto.</small>
                        </div>

                    </div>

                    <div class="vehicle-form-footer">
                        <a href="/views/admin/vehicles/index.php" class="vehicle-cancel-button">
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


