<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

if (!is_post()) {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}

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
    redirect('/views/admin/vehicles/create.php');
}

$name = trim($rawName);
$description = trim($rawDescription);
$pricePerDay = trim($rawPricePerDay);
$capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

if (!$categoryId || $categoryId < 1) {
    set_flash('error', 'Kategori kendaraan tidak valid.');
    redirect('/views/admin/vehicles/create.php');
}

if ($name === '' || mb_strlen($name) > 120) {
    set_flash('error', 'Nama kendaraan wajib diisi dan maksimal 120 karakter.');
    redirect('/views/admin/vehicles/create.php');
}

if (mb_strlen($description) > 5000) {
    set_flash('error', 'Deskripsi maksimal 5000 karakter.');
    redirect('/views/admin/vehicles/create.php');
}

if (
    !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $pricePerDay) ||
    (float) $pricePerDay <= 0
) {
    set_flash('error', 'Harga sewa tidak valid.');
    redirect('/views/admin/vehicles/create.php');
}

if ($capacity === false || $capacity < 1 || $capacity > 255) {
    set_flash('error', 'Kapasitas harus antara 1 sampai 255 orang.');
    redirect('/views/admin/vehicles/create.php');
}

$allowedStatuses = ['available', 'maintenance', 'inactive'];

if (!in_array($status, $allowedStatuses, true)) {
    set_flash('error', 'Status kendaraan tidak valid.');
    redirect('/views/admin/vehicles/create.php');
}

$stmt = $pdo->prepare(
    'SELECT id FROM categories WHERE id = :id'
);
$stmt->execute(['id' => $categoryId]);

if (!$stmt->fetch()) {
    set_flash('error', 'Kategori kendaraan tidak ditemukan.');
    redirect('/views/admin/vehicles/create.php');
}

$photoName = null;
$uploadPath = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $photo = $_FILES['photo'];

    if ($photo['error'] !== UPLOAD_ERR_OK) {
        set_flash('error', 'Upload foto gagal. Silakan coba kembali.');
        redirect('/views/admin/vehicles/create.php');
    }

    $maxSize = 10 * 1024 * 1024;

    if ($photo['size'] > $maxSize) {
        set_flash('error', 'Ukuran foto maksimal 10 MB.');
        redirect('/views/admin/vehicles/create.php');
    }

    if (!is_uploaded_file($photo['tmp_name'])) {
        set_flash('error', 'File upload tidak valid.');
        redirect('/views/admin/vehicles/create.php');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($photo['tmp_name']);

    $allowedMimeTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    if (!isset($allowedMimeTypes[$mimeType])) {
        set_flash('error', 'Foto harus berformat JPG atau PNG.');
        redirect('/views/admin/vehicles/create.php');
    }

    $imageInfo = getimagesize($photo['tmp_name']);

    if (
        $imageInfo === false ||
        $imageInfo['mime'] !== $mimeType
    ) {
        set_flash('error', 'Isi file bukan gambar yang valid.');
        redirect('/views/admin/vehicles/create.php');
    }

    $extension = $allowedMimeTypes[$mimeType];
    $photoName = bin2hex(random_bytes(16)) . '.' . $extension;

    $uploadDirectory = __DIR__ . '/../../../uploads';
    $uploadPath = $uploadDirectory . '/' . $photoName;

    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        error_log('Direktori uploads tidak tersedia atau tidak writable.');

        set_flash('error', 'Direktori upload belum siap.');
        redirect('/views/admin/vehicles/create.php');
    }

    if (!move_uploaded_file($photo['tmp_name'], $uploadPath)) {
        set_flash('error', 'Gagal menyimpan foto kendaraan.');
        redirect('/views/admin/vehicles/create.php');
    }
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO vehicles (
            category_id,
            name,
            description,
            price_per_day,
            capacity,
            photo,
            status
        ) VALUES (
            :category_id,
            :name,
            :description,
            :price_per_day,
            :capacity,
            :photo,
            :status
        )'
    );

    $stmt->execute([
        'category_id' => $categoryId,
        'name' => $name,
        'description' => $description !== '' ? $description : null,
        'price_per_day' => $pricePerDay,
        'capacity' => $capacity,
        'photo' => $photoName,
        'status' => $status,
    ]);

    set_flash('success', 'Kendaraan berhasil ditambahkan.');
    redirect('/views/admin/vehicles/index.php');

} catch (PDOException $e) {
    if ($uploadPath && is_file($uploadPath)) {
        unlink($uploadPath);
    }

    error_log($e->getMessage());

    set_flash('error', 'Gagal menyimpan kendaraan. Silakan coba kembali.');
    redirect('/views/admin/vehicles/create.php');
}
