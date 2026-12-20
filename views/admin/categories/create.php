
<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - Rental Mobil</title>
</head>
<body>

    <main>
        <h1>Tambah Kategori</h1>

        <?php if ($error): ?>
            <p style="color: red;"><?= e($error) ?></p>
        <?php endif; ?>

        <form action="/actions/admin/categories/store.php" method="POST">
            <?= csrf_field() ?>

            <div>
                <label for="name">Nama Kategori</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="80"
                    required
                >
            </div>

            <div>
                <label for="description">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                ></textarea>
            </div>

            <button type="submit">Simpan Kategori</button>

            <a href="/views/admin/categories/index.php">
                Batal
            </a>
        </form>
    </main>

</body>
</html>
