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

$rawName = $_POST['name'] ?? '';
$rawDescription = $_POST['description'] ?? '';

if (!is_string($rawName) || !is_string($rawDescription)) {
    set_flash('error', 'Format data kategori tidak valid.');
    redirect('/views/admin/categories/index.php');
}

$name = trim($rawName);
$description = trim($rawDescription);

if (!$id || $id < 1) {
    set_flash('error', 'ID kategori tidak valid.');
    redirect('/views/admin/categories/index.php');
}

if ($name === '' || strlen($name) > 80) {
    set_flash('error', 'Nama kategori wajib diisi dan maksimal 80 karakter.');
    redirect('/views/admin/categories/edit.php?id=' . $id);
}

if (strlen($description) > 5000) {
    set_flash('error', 'Deskripsi terlalu panjang.');
    redirect('/views/admin/categories/edit.php?id=' . $id);
}

try {
    $stmt = $pdo->prepare(
        'UPDATE categories
         SET name = :name,
             description = :description
         WHERE id = :id'
    );

    $stmt->execute([
        'name' => $name,
        'description' => $description !== '' ? $description : null,
        'id' => $id,
    ]);

    set_flash('success', 'Kategori berhasil diperbarui.');
    redirect('/views/admin/categories/index.php');

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        set_flash('error', 'Nama kategori sudah digunakan.');
        redirect('/views/admin/categories/edit.php?id=' . $id);
    }

    error_log($e->getMessage());

    set_flash('error', 'Terjadi kesalahan saat memperbarui kategori.');
    redirect('/views/admin/categories/edit.php?id=' . $id);
}
