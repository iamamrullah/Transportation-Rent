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
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kendaraan - Rental Mobil</title>
</head>

<body>

    <main>
        <h1>Edit Kendaraan</h1>

        <?php if ($error): ?>
            <p style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <form action="/actions/admin/vehicles/update.php" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <input type="hidden" name="id" value="<?= (int) $vehicle['id'] ?>">

            <div>
                <label for="category_id">Kategori</label>

                <select name="category_id" id="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (int) $vehicle['category_id'] === (int) $category['id']
                               ? 'selected'
                               : '' ?>
                            >
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="name">Nama Kendaraan</label>
                <input type="text" name="name" id="name" maxlength="120" value="<?= e($vehicle['name']) ?>" required>
            </div>

            <div>
                <label for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="4"><?= e($vehicle['description']) ?></textarea>
            </div>

            <div>
                <label for="price_per_day">Harga Sewa per Hari (Rp)</label>
                <input type="number" name="price_per_day" id="price_per_day" min="1" step="0.01"
                    value="<?= e($vehicle['price_per_day']) ?>" required>
            </div>

            <div>
                <label for="capacity">Kapasitas Penumpang</label>
                <input type="number" name="capacity" id="capacity" min="1" max="255"
                    value="<?= (int) $vehicle['capacity'] ?>" required>
            </div>

            <div>
                <label for="status">Status Kendaraan</label>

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

            <div>
                <label>Foto Saat Ini</label><br>

                <?php if ($vehicle['photo']): ?>
                    <img src="/uploads/<?= e($vehicle['photo']) ?>" alt="<?= e($vehicle['name']) ?>" width="150">
                <?php else: ?>
                    <p>Belum ada foto.</p>
                <?php endif; ?>
            </div>

            <div>
                <label for="photo">Ganti Foto (Opsional)</label>
                <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                <small>JPG/PNG, maksimal 10 MB. Kosongkan jika tidak ingin mengganti.</small>
            </div>

            <button type="submit">Simpan Perubahan</button>

            <a href="/views/admin/vehicles/index.php">Batal</a>
        </form>
    </main>

</body>

</html>