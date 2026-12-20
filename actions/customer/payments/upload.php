<?php
require_once __DIR__ . '/../../../includes/init.php';

date_default_timezone_set('Asia/Jakarta');

if (!is_post()) {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

$rawBookingCode = $_POST['booking_code'] ?? '';

if (!is_string($rawBookingCode)) {
    set_flash('error', 'Format kode booking tidak valid.');
    redirect('/views/customer/catalog.php');
}

$bookingCode = strtoupper(trim($rawBookingCode));

if (!preg_match('/^[A-Z0-9]{8}$/', $bookingCode)) {
    http_response_code(400);
    exit('Kode booking tidak valid.');
}

if (
    !isset($_FILES['proof_file']) ||
    $_FILES['proof_file']['error'] !== UPLOAD_ERR_OK
) {
    set_flash('error', 'File bukti transfer gagal diunggah.');
    redirect('/views/customer/payments/create.php?code=' . urlencode($bookingCode));
}

$file = $_FILES['proof_file'];

if ($file['size'] <= 0 || $file['size'] > 10 * 1024 * 1024) {
    set_flash('error', 'Ukuran file maksimal 10 MB.');
    redirect('/views/customer/payments/create.php?code=' . urlencode($bookingCode));
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
];

if (!isset($allowedTypes[$mimeType])) {
    set_flash('error', 'Format bukti transfer harus JPG atau PNG.');
    redirect('/views/customer/payments/create.php?code=' . urlencode($bookingCode));
}

if (@getimagesize($file['tmp_name']) === false) {
    set_flash('error', 'File yang diunggah bukan gambar yang valid.');
    redirect('/views/customer/payments/create.php?code=' . urlencode($bookingCode));
}

try {
    $pdo->beginTransaction();

    $bookingStmt = $pdo->prepare(
        'SELECT id, status, total_price, payment_deadline
         FROM bookings
         WHERE booking_code = :booking_code
         LIMIT 1
         FOR UPDATE'
    );

    $bookingStmt->execute([
        'booking_code' => $bookingCode,
    ]);

    $booking = $bookingStmt->fetch();

    if (!$booking) {
        throw new RuntimeException('Booking tidak ditemukan.');
    }

    $now = new DateTimeImmutable('now');
    $deadline = new DateTimeImmutable($booking['payment_deadline']);

    if (
        $booking['status'] !== 'pending_payment' ||
        $now > $deadline
    ) {
        throw new RuntimeException('Booking sudah tidak dapat menerima pembayaran.');
    }

    $paymentStmt = $pdo->prepare(
        'SELECT id, verification_status
         FROM payments
         WHERE booking_id = :booking_id
         LIMIT 1
         FOR UPDATE'
    );

    $paymentStmt->execute([
        'booking_id' => $booking['id'],
    ]);

    $payment = $paymentStmt->fetch();

    if (
        $payment &&
        $payment['verification_status'] !== 'rejected'
    ) {
        throw new RuntimeException('Bukti pembayaran sudah diunggah atau sedang diverifikasi.');
    }

    $extension = $allowedTypes[$mimeType];
    $filename = bin2hex(random_bytes(24)) . '.' . $extension;

    $uploadDirectory = 'C:/Coding/laragon/private_uploads/rental-mobil/payments';
    $destination = $uploadDirectory . '/' . $filename;

    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        throw new RuntimeException('Folder penyimpanan bukti pembayaran tidak tersedia.');
    }

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Gagal menyimpan bukti pembayaran.');
    }

    if ($payment) {
        $updateStmt = $pdo->prepare(
            'UPDATE payments
             SET amount = :amount,
                 proof_path = :proof_path,
                 verification_status = "pending",
                 rejection_reason = NULL,
                 verified_by = NULL,
                 verified_at = NULL
             WHERE id = :id'
        );

        $updateStmt->execute([
            'amount' => $booking['total_price'],
            'proof_path' => $filename,
            'id' => $payment['id'],
        ]);
    } else {
        $insertStmt = $pdo->prepare(
            'INSERT INTO payments (
                booking_id,
                amount,
                proof_path,
                verification_status
             ) VALUES (
                :booking_id,
                :amount,
                :proof_path,
                "pending"
             )'
        );

        $insertStmt->execute([
            'booking_id' => $booking['id'],
            'amount' => $booking['total_price'],
            'proof_path' => $filename,
        ]);
    }

    $pdo->commit();

    set_flash('success', 'Bukti transfer berhasil diunggah. Menunggu verifikasi admin.');
    redirect('/views/customer/payments/create.php?code=' . urlencode($bookingCode));

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if (isset($destination) && is_file($destination)) {
        unlink($destination);
    }

    error_log($e->getMessage());

    set_flash('error', 'Bukti transfer gagal diproses. Silakan coba kembali.');
    redirect('/views/customer/payments/create.php?code=' . urlencode($bookingCode));
}
