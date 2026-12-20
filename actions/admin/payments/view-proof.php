<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID pembayaran tidak valid.');
}

$stmt = $pdo->prepare(
    "SELECT proof_path
     FROM payments
     WHERE id = :id
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$payment = $stmt->fetch();

if (!$payment || empty($payment['proof_path'])) {
    http_response_code(404);
    exit('Bukti pembayaran tidak ditemukan.');
}

$filename = basename($payment['proof_path']);

$uploadDirectory = 'C:/Coding/laragon/private_uploads/rental-mobil/payments';
$filePath = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;

if (!is_file($filePath)) {
    http_response_code(404);
    exit('File bukti pembayaran tidak ditemukan.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($filePath);

$allowedTypes = [
    'image/jpeg',
    'image/png',
];

if (!in_array($mimeType, $allowedTypes, true)) {
    http_response_code(415);
    exit('Format file tidak diizinkan.');
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($filePath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store, no-cache, must-revalidate');

readfile($filePath);
exit;
