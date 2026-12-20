
<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

if (!is_post()) {
    redirect('/views/admin/categories/index.php');
}

$id = filter_var(
    $_POST['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    set_flash('error', 'ID kategori tidak valid.');
    redirect('/views/admin/categories/index.php');
}

try {
    $check = $pdo->prepare(
        'SELECT id FROM categories WHERE id = :id'
    );
    $check->execute(['id' => $id]);

    if (!$check->fetch()) {
        set_flash('error', 'Kategori tidak ditemukan.');
        redirect('/views/admin/categories/index.php');
    }

    $vehicleCheck = $pdo->prepare(
        'SELECT COUNT(*) FROM vehicles WHERE category_id = :id'
    );
    $vehicleCheck->execute(['id' => $id]);

    if ((int) $vehicleCheck->fetchColumn() > 0) {
        set_flash(
            'error',
            'Kategori tidak dapat dihapus karena masih digunakan kendaraan.'
        );
        redirect('/views/admin/categories/index.php');
    }

    $delete = $pdo->prepare(
        'DELETE FROM categories WHERE id = :id'
    );
    $delete->execute(['id' => $id]);

    set_flash('success', 'Kategori berhasil dihapus.');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash('error', 'Terjadi kesalahan saat menghapus kategori.');
}

redirect('/views/admin/categories/index.php');
