<?php
require_once __DIR__ . '/../../../includes/init.php';

$bookingCode = trim($_GET['code'] ?? '');

if (
    $bookingCode === '' ||
    !preg_match('/^[A-Z0-9]{8}$/', $bookingCode)
) {
    http_response_code(400);
    exit('Kode booking tidak valid.');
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
    http_response_code(404);
    exit('Booking tidak ditemukan.');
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

date_default_timezone_set('Asia/Jakarta');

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
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Booking</title>
</head>

<body>

    <main>
        <h1>Pembayaran Booking</h1>

        <?php if ($success = get_flash('success')): ?>
            <p style="color: green;">
                <?= e($success) ?>
            </p>
        <?php endif; ?>

        <?php if ($error = get_flash('error')): ?>
            <p style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <h2>Detail Booking</h2>

        <p>
            Kode Booking:
            <strong><?= e($booking['booking_code']) ?></strong>
        </p>

        <p>
            Nama Pelanggan:
            <?= e($booking['customer_name']) ?>
        </p>

        <p>
            Kendaraan:
            <?= e($booking['vehicle_name']) ?>
        </p>

        <p>
            Mulai Sewa:
            <?= e($booking['start_at']) ?>
        </p>

        <p>
            Selesai Sewa:
            <?= e($booking['end_at']) ?>
        </p>

        <p>
            Durasi:
            <?= e($booking['duration_days']) ?> hari
        </p>

        <p>
            Harga per Hari:
            Rp<?= number_format((float) $booking['price_per_day'], 0, ',', '.') ?>
        </p>

        <h2>Total Pembayaran</h2>

        <p>
            <strong>
                Rp<?= number_format((float) $booking['total_price'], 0, ',', '.') ?>
            </strong>
        </p>

        <p>
            Batas Pembayaran:
            <?= e($booking['payment_deadline']) ?>
        </p>

        <p>
            Status Booking:
            <?= e($booking['status']) ?>
        </p>

        <?php if ($payment): ?>
            <h2>Status Pembayaran</h2>

            <p>
                <?= e($payment['verification_status']) ?>
            </p>

            <?php if ($payment['rejection_reason']): ?>
                <p>
                    Alasan penolakan:
                    <?= e($payment['rejection_reason']) ?>
                </p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($canUpload): ?>
            <h2>Upload Bukti Transfer</h2>

            <form action="/actions/customer/payments/upload.php" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <input type="hidden" name="booking_code" value="<?= e($booking['booking_code']) ?>">
                <input type="file" name="proof_file" accept=".jpg,.jpeg,.png" required>

                <p>Format JPG/PNG, maksimal 10 MB.</p>

                <button type="submit">Upload Bukti Transfer</button>
            </form>

        <?php elseif ($booking['status'] === 'confirmed'): ?>
            <p>Pembayaran telah dikonfirmasi.</p>
        <?php elseif ($now > $deadline): ?>
            <p>Batas pembayaran telah berakhir.</p>
        <?php elseif ($booking['status'] !== 'pending_payment'): ?>
            <p>Booking tidak dapat menerima pembayaran.</p>
        <?php elseif ($payment && $payment['verification_status'] === 'pending'): ?>
            <p>Bukti pembayaran sedang menunggu verifikasi admin.</p>
        <?php endif; ?>

    </main>

</body>

</html>