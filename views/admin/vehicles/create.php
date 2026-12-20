<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$stmt = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name ASC'
);

$categories = $stmt->fetchAll();

$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan - Rental Mobil</title>
</head>

<body>

    <main>
        <h1>Tambah Kendaraan</h1>

        <?php if ($error): ?>
            <p style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <?php if (empty($categories)): ?>

            <p>
                Belum ada kategori kendaraan.
                Silakan tambahkan kategori terlebih dahulu.
            </p>

            <a href="/views/admin/categories/index.php">
                Kelola Kategori
            </a>

        <?php else: ?>

            <form action="/actions/admin/vehicles/store.php" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div>
                    <label for="category_id">Kategori</label>

                    <select name="category_id" id="category_id" required>
                        <option value="">Pilih kategori</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>">
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="name">Nama Kendaraan</label>
                    <input type="text" name="name" id="name" maxlength="120" required>
                </div>

                <div>
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" rows="4"></textarea>
                </div>

                <div>
                    <label for="price_per_day">Harga Sewa per Hari (Rp)</label>
                    <input type="number" name="price_per_day" id="price_per_day" min="1" step="0.01" required>
                </div>

                <div>
                    <label for="capacity">Kapasitas Penumpang</label>
                    <input type="number" name="capacity" id="capacity" min="1" max="255" required>
                </div>

                <div>
                    <label for="status">Status Kendaraan</label>

                    <select name="status" id="status" required>
                        <option value="available">Tersedia</option>
                        <option value="maintenance">Dalam Perawatan</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>

                <div>
                    <label for="photo">Foto Kendaraan</label>
                    <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    <small>Format JPG/PNG, maksimal 10 MB.</small>
                </div>

                <button type="submit">Simpan Kendaraan</button>

                <a href="/views/admin/vehicles/index.php">Batal</a>
            </form>

        <?php endif; ?>
    </main>

</body>

</html>