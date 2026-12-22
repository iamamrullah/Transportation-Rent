<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

if (!is_post()) {
    redirect('/views/admin/categories/index.php');
}

$rawName = $_POST['name'] ?? '';
$rawDescription = $_POST['description'] ?? '';

if (!is_string($rawName) || !is_string($rawDescription)) {
    set_flash('error', 'Format data kategori tidak valid.');
    redirect('/views/admin/categories/create.php');
}

$name = trim($rawName);
$description = trim($rawDescription);

if ($name === '' || strlen($name) > 80) {
    set_flash('error', 'Nama kategori wajib diisi dan maksimal 80 karakter.');
    redirect('/views/admin/categories/create.php');
}

if (strlen($description) > 5000) {
    set_flash('error', 'Deskripsi terlalu panjang.');
    redirect('/views/admin/categories/create.php');
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO categories (name, description)
         VALUES (:name, :description)'
    );

    $stmt->execute([
        'name' => $name,
        'description' => $description !== '' ? $description : null,
    ]);

    set_flash('success', 'Kategori berhasil ditambahkan.');
    redirect('/views/admin/categories/index.php');

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        set_flash('error', 'Nama kategori sudah digunakan.');
        redirect('/views/admin/categories/create.php');
    }

    error_log($e->getMessage());

    set_flash('error', 'Terjadi kesalahan saat menyimpan kategori.');
    redirect('/views/admin/categories/create.php');
}
