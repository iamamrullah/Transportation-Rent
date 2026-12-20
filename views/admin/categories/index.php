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
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - Rental Mobil</title>
</head>

<body>

    <main>
        <h1>Manajemen Kategori</h1>

        <p>
            Selamat datang,
            <?= e($_SESSION['admin']['name']) ?>
        </p>

        <a href="/views/admin/categories/create.php">
            Tambah Kategori
        </a>

        <a href="/views/admin/dashboard.php">
            Kembali ke Dashboard
        </a>

        <?php if ($success): ?>
            <p style="color: green;">
                <?= e($success) ?>
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <?php if (empty($categories)): ?>

            <p>Belum ada kategori yang terdaftar.</p>

        <?php else: ?>

            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Kendaraan</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categories as $index => $category): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td><?= e($category['name']) ?></td>

                            <td>
                                <?= e($category['description'] ?? '-') ?>
                            </td>

                            <td><?= (int) $category['vehicle_count'] ?></td>

                            <td><?= e($category['created_at']) ?></td>

                            <td>
                                <a href="/views/admin/categories/edit.php?id=<?= (int) $category['id'] ?>">
                                    Edit
                                </a>

                                <form action="/actions/admin/categories/delete.php" method="POST" style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    <?= csrf_field() ?>

                                    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">

                                    <button type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </main>

</body>

</html>