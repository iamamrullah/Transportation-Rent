<?php

require_once __DIR__ . '/../includes/init.php';

date_default_timezone_set('Asia/Jakarta');

$rawCode = $_GET['code'] ?? '';
$bookingCode = is_string($rawCode) ? strtoupper(trim($rawCode)) : '';

if (
    $bookingCode === '' ||
    !preg_match('/^[A-Z0-9]{8}$/', $bookingCode)
) {
    set_flash('error', 'Masukkan kode booking yang valid (8 karakter).');
    redirect('/customer/check-status.php');
}

$stmt = $pdo->prepare(
    'SELECT
        b.id,
        b.booking_code,
        b.customer_name,
        b.customer_phone,
        b.customer_email,
        b.start_at,
        b.end_at,
        b.duration_days,
        b.price_per_day,
        b.total_price,
        b.status,
        b.payment_deadline,
        v.name AS vehicle_name
     FROM bookings b
     INNER JOIN vehicles v ON v.id = b.vehicle_id
     WHERE b.booking_code = :booking_code
     LIMIT 1'
);

$stmt->execute([
    'booking_code' => $bookingCode,
]);

$booking = $stmt->fetch();

if (!$booking) {
    set_flash('error', 'Booking dengan kode tersebut tidak ditemukan.');
    redirect('/customer/check-status.php');
}

$paymentStmt = $pdo->prepare(
    'SELECT id, proof_path, verification_status, rejection_reason
     FROM payments
     WHERE booking_id = :booking_id
     LIMIT 1'
);

$paymentStmt->execute([
    'booking_id' => $booking['id'],
]);

$payment = $paymentStmt->fetch();

$now = new DateTimeImmutable('now');
$deadline = new DateTimeImmutable($booking['payment_deadline']);

$canUpload = (
    $booking['status'] === 'pending_payment' &&
    $now <= $deadline &&
    (
        !$payment ||
        $payment['verification_status'] === 'rejected'
    )
);

$bookingLabels = [
    'pending_payment' => 'Menunggu Pembayaran',
    'confirmed' => 'Dikonfirmasi',
    'completed' => 'Selesai',
    'expired' => 'Kedaluwarsa',
];
$paymentLabels = [
    'pending' => 'Menunggu Verifikasi',
    'accepted' => 'Diterima',
    'rejected' => 'Ditolak',
];

$bookingLabel = $bookingLabels[$booking['status']] ?? $booking['status'];

if (
    $booking['status'] === 'pending_payment' &&
    $now > $deadline &&
    (!$payment || $payment['verification_status'] === 'rejected')
) {
    $bookingLabel = 'Kedaluwarsa';
}

$page_title = 'Detail Booking & Pembayaran - Carento';

$content = __DIR__ . '/../views/layouts/customer/payment-content.php';

require __DIR__ . '/../views/layouts/customer.php';
