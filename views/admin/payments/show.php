<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID pembayaran tidak valid.');
}

$stmt = $pdo->prepare(
    "SELECT
        p.id AS payment_id,
        p.amount,
        p.proof_path,
        p.verification_status,
        p.rejection_reason,
        p.created_at AS payment_created_at,
        b.booking_code,
        b.customer_name,
        b.customer_phone,
        b.customer_email,
        b.start_at,
        b.end_at,
        b.duration_days,
        b.total_price,
        b.status AS booking_status,
        v.name AS vehicle_name
    FROM payments p
    INNER JOIN bookings b ON b.id = p.booking_id
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    WHERE p.id = :id
    LIMIT 1"
);

$stmt->execute(['id' => $id]);
$payment = $stmt->fetch();

if (!$payment) {
    http_response_code(404);
    exit('Data pembayaran tidak ditemukan.');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran</title>
</head>

<body>

    <h1>Detail Pembayaran</h1>

    <?php if ($success = get_flash('success')): ?>
        <p style="color: green;"><?= e($success) ?></p>
    <?php endif; ?>

    <?php if ($error = get_flash('error')): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endif; ?>

    <h2>Informasi Booking</h2>

    <p>Kode Booking: <?= e($payment['booking_code']) ?></p>
    <p>Nama Pelanggan: <?= e($payment['customer_name']) ?></p>
    <p>No. Telepon: <?= e($payment['customer_phone']) ?></p>
    <p>Email: <?= e($payment['customer_email']) ?></p>
    <p>Kendaraan: <?= e($payment['vehicle_name']) ?></p>
    <p>Mulai Rental: <?= e($payment['start_at']) ?></p>
    <p>Selesai Rental: <?= e($payment['end_at']) ?></p>
    <p>Durasi: <?= (int) $payment['duration_days'] ?> hari</p>
    <p>Total Booking: Rp<?= number_format((float) $payment['total_price'], 0, ',', '.') ?></p>
    <p>Status Booking: <?= e($payment['booking_status']) ?></p>

    <hr>

    <h2>Informasi Pembayaran</h2>

    <p>Nominal: Rp<?= number_format((float) $payment['amount'], 0, ',', '.') ?></p>
    <p>Status Verifikasi: <?= e($payment['verification_status']) ?></p>
    <p>Waktu Upload: <?= e($payment['payment_created_at']) ?></p>

    <?php if (!empty($payment['rejection_reason'])): ?>
        <p>Alasan Penolakan: <?= e($payment['rejection_reason']) ?></p>
    <?php endif; ?>

    <h3>Bukti Transfer</h3>

    <?php if (!empty($payment['proof_path'])): ?>
        <p>
            File: <?= e(basename($payment['proof_path'])) ?>
        </p>

        <img src="/actions/admin/payments/view-proof.php?id=<?= (int) $payment['payment_id'] ?>" alt="Bukti Transfer"
            style="max-width: 500px; width: 100%; height: auto; border: 1px solid #ccc;">
    <?php else: ?>
        <p>Bukti pembayaran belum tersedia.</p>
    <?php endif; ?>

    <p>
        <?php if (
            $payment['verification_status'] === 'pending' &&
            $payment['booking_status'] === 'pending_payment'
        ): ?>

            <hr>

        <h2>Verifikasi Pembayaran</h2>

        <form action="/actions/admin/payments/accept.php" method="POST"
            onsubmit="return confirm('Yakin ingin menerima pembayaran ini?');">
            <?= csrf_field() ?>

            <input type="hidden" name="payment_id" value="<?= (int) $payment['payment_id'] ?>">

            <button type="submit">
                Terima Pembayaran
            </button>
        </form>

        <br>

        <form action="/actions/admin/payments/reject.php" method="POST"
            onsubmit="return confirm('Yakin ingin menolak pembayaran ini?');">
            <?= csrf_field() ?>

            <input type="hidden" name="payment_id" value="<?= (int) $payment['payment_id'] ?>">

            <label for="rejection_reason">
                Alasan Penolakan
            </label>

            <br>

            <textarea name="rejection_reason" id="rejection_reason" maxlength="255" required></textarea>

            <br>

            <button type="submit">
                Tolak Pembayaran
            </button>
        </form>

    <?php endif; ?>
    <a href="/views/admin/payments/index.php">Kembali ke Daftar Pembayaran</a>
    </p>

</body>

</html>