<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

if (!is_post()) {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$rawName = $_POST['name'] ?? '';
$rawDescription = $_POST['description'] ?? '';
$rawPricePerDay = $_POST['price_per_day'] ?? '';
$status = $_POST['status'] ?? '';

if (
    !is_string($rawName) ||
    !is_string($rawDescription) ||
    !is_string($rawPricePerDay) ||
    !is_string($status)
) {
    set_flash('error', 'Format data kendaraan tidak valid.');
    redirect('/views/admin/vehicles/index.php');
}

$name = trim($rawName);
$description = trim($rawDescription);
$pricePerDay = trim($rawPricePerDay);
$capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);

$redirectUrl = '/views/admin/vehicles/index.php';

if (!$id || $id < 1) {
    set_flash('error', 'ID kendaraan tidak valid.');
    redirect($redirectUrl);
}

$stmt = $pdo->prepare(
    'SELECT id, photo FROM vehicles WHERE id = :id'
);
$stmt->execute(['id' => $id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    set_flash('error', 'Kendaraan tidak ditemukan.');
    redirect($redirectUrl);
}

$editUrl = '/views/admin/vehicles/edit.php?id=' . $id;

if (!$categoryId || $categoryId < 1) {
    set_flash('error', 'Kategori kendaraan tidak valid.');
    redirect($editUrl);
}

$stmt = $pdo->prepare(
    'SELECT id FROM categories WHERE id = :id'
);
$stmt->execute(['id' => $categoryId]);

if (!$stmt->fetch()) {
    set_flash('error', 'Kategori kendaraan tidak ditemukan.');
    redirect($editUrl);
}

if ($name === '' || mb_strlen($name) > 120) {
    set_flash('error', 'Nama kendaraan wajib diisi dan maksimal 120 karakter.');
    redirect($editUrl);
}

if (mb_strlen($description) > 5000) {
    set_flash('error', 'Deskripsi maksimal 5000 karakter.');
    redirect($editUrl);
}

if (
    !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $pricePerDay) ||
    (float) $pricePerDay <= 0
) {
    set_flash('error', 'Harga sewa tidak valid.');
    redirect($editUrl);
}

if ($capacity === false || $capacity < 1 || $capacity > 255) {
    set_flash('error', 'Kapasitas harus antara 1 sampai 255 orang.');
    redirect($editUrl);
}

$allowedStatuses = ['available', 'maintenance', 'inactive'];

if (!in_array($status, $allowedStatuses, true)) {
    set_flash('error', 'Status kendaraan tidak valid.');
    redirect($editUrl);
}

$newPhotoName = $vehicle['photo'];
$newUploadPath = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $photo = $_FILES['photo'];

    if ($photo['error'] !== UPLOAD_ERR_OK) {
        set_flash('error', 'Upload foto gagal.');
        redirect($editUrl);
    }

    if ($photo['size'] > 10 * 1024 * 1024) {
        set_flash('error', 'Ukuran foto maksimal 10 MB.');
        redirect($editUrl);
    }

    if (!is_uploaded_file($photo['tmp_name'])) {
        set_flash('error', 'File upload tidak valid.');
        redirect($editUrl);
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($photo['tmp_name']);

    $allowedMimeTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    if (!isset($allowedMimeTypes[$mimeType])) {
        set_flash('error', 'Foto harus berformat JPG atau PNG.');
        redirect($editUrl);
    }

    $imageInfo = getimagesize($photo['tmp_name']);

    if (
        $imageInfo === false ||
        $imageInfo['mime'] !== $mimeType
    ) {
        set_flash('error', 'Isi file bukan gambar yang valid.');
        redirect($editUrl);
    }

    $extension = $allowedMimeTypes[$mimeType];
    $newPhotoName = bin2hex(random_bytes(16)) . '.' . $extension;

    $uploadDirectory = __DIR__ . '/../../../uploads';
    $newUploadPath = $uploadDirectory . '/' . $newPhotoName;

    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        error_log('Direktori uploads tidak tersedia atau tidak writable.');

        set_flash('error', 'Direktori upload belum siap.');
        redirect($editUrl);
    }

    if (!move_uploaded_file($photo['tmp_name'], $newUploadPath)) {
        set_flash('error', 'Gagal menyimpan foto baru.');
        redirect($editUrl);
    }
}

try {
    $stmt = $pdo->prepare(
        'UPDATE vehicles
         SET category_id = :category_id,
             name = :name,
             description = :description,
             price_per_day = :price_per_day,
             capacity = :capacity,
             photo = :photo,
             status = :status
         WHERE id = :id'
    );

    $stmt->execute([
        'category_id' => $categoryId,
        'name' => $name,
        'description' => $description !== '' ? $description : null,
        'price_per_day' => $pricePerDay,
        'capacity' => $capacity,
        'photo' => $newPhotoName,
        'status' => $status,
        'id' => $id,
    ]);

    if (
        $newUploadPath &&
        $vehicle['photo'] &&
        basename($vehicle['photo']) === $vehicle['photo']
    ) {
        $oldPhotoPath = __DIR__ . '/../../../uploads/' . $vehicle['photo'];

        if (is_file($oldPhotoPath)) {
            unlink($oldPhotoPath);
        }
    }

    set_flash('success', 'Data kendaraan berhasil diperbarui.');
    redirect($redirectUrl);

} catch (PDOException $e) {
    if ($newUploadPath && is_file($newUploadPath)) {
        unlink($newUploadPath);
    }

    error_log($e->getMessage());

    set_flash('error', 'Gagal memperbarui kendaraan.');
    redirect($editUrl);
}
