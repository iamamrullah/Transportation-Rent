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
</head>

<body>

    <main>
        <h1>Edit Kategori</h1>

        <?php if ($error): ?>
            <p style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <form action="/actions/admin/categories/update.php" method="POST">
            <?= csrf_field() ?>

            <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">

            <div>
                <label for="name">Nama Kategori</label>
                <input type="text" id="name" name="name" maxlength="80" value="<?= e($category['name']) ?>" required>
            </div>

            <div>
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                    rows="4"><?= e($category['description'] ?? '') ?></textarea>
            </div>

            <button type="submit">Simpan Perubahan</button>

            <a href="/views/admin/categories/index.php">Batal</a>
        </form>
    </main>

</body>

</html>