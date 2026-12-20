<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID booking tidak valid.');
}

$stmt = $pdo->prepare(
    "SELECT
        b.*,
        v.name AS vehicle_name,
        v.price_per_day AS current_vehicle_price,
        c.name AS category_name,
        p.id AS payment_id,
        p.amount AS payment_amount,
        p.proof_path,
        p.verification_status,
        p.rejection_reason,
        p.verified_by,
        p.verified_at
    FROM bookings b
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    INNER JOIN categories c ON c.id = v.category_id
    LEFT JOIN payments p ON p.booking_id = b.id
    WHERE b.id = :id
    LIMIT 1"
);

$stmt->execute(['id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    http_response_code(404);
    exit('Data booking tidak ditemukan.');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking</title>
</head>

<body>

    <h1>Detail Booking</h1>

    <?php if ($success = get_flash('success')): ?>
        <p style="color: green;"><?= e($success) ?></p>
    <?php endif; ?>

    <?php if ($error = get_flash('error')): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endif; ?>

    <h2>Informasi Booking</h2>

    <p>Kode Booking:
        <?= e($booking['booking_code']) ?>
    </p>
    <p>Status Booking:
        <?= e($booking['status']) ?>
    </p>
    <p>Tanggal Dibuat:
        <?= e($booking['created_at']) ?>
    </p>
    <p>Batas Pembayaran:
        <?= e($booking['payment_deadline']) ?>
    </p>

    <h2>Informasi Pelanggan</h2>

    <p>Nama:
        <?= e($booking['customer_name']) ?>
    </p>
    <p>Telepon:
        <?= e($booking['customer_phone']) ?>
    </p>
    <p>Email:
        <?= e($booking['customer_email']) ?>
    </p>

    <h2>Informasi Kendaraan</h2>

    <p>Kendaraan:
        <?= e($booking['vehicle_name']) ?>
    </p>
    <p>Kategori:
        <?= e($booking['category_name']) ?>
    </p>
    <p>Harga saat booking: Rp
        <?= number_format((float) $booking['price_per_day'], 0, ',', '.') ?>
    </p>
    <p>Harga kendaraan saat ini: Rp
        <?= number_format((float) $booking['current_vehicle_price'], 0, ',', '.') ?>
    </p>

    <h2>Jadwal Rental</h2>

    <p>Mulai:
        <?= e($booking['start_at']) ?>
    </p>
    <p>Selesai:
        <?= e($booking['end_at']) ?>
    </p>
    <p>Durasi:
        <?= (int) $booking['duration_days'] ?> hari
    </p>
    <p>Total: Rp
        <?= number_format((float) $booking['total_price'], 0, ',', '.') ?>
    </p>

    <h2>Informasi Pembayaran</h2>

    <?php if ($booking['payment_id']): ?>

        <p>Nominal: Rp
            <?= number_format((float) $booking['payment_amount'], 0, ',', '.') ?>
        </p>
        <p>Status:
            <?= e($booking['verification_status']) ?>
        </p>

        <?php if (!empty($booking['rejection_reason'])): ?>
            <p>Alasan penolakan:
                <?= e($booking['rejection_reason']) ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($booking['verified_by'])): ?>
            <p>Diverifikasi oleh admin ID:
                <?= (int) $booking['verified_by'] ?>
            </p>
            <p>Waktu verifikasi:
                <?= e($booking['verified_at']) ?>
            </p>
        <?php endif; ?>

        <p>
            <a href="/views/admin/payments/show.php?id=<?= (int) $booking['payment_id'] ?>">
                Lihat Detail Pembayaran
            </a>
        </p>

    <?php else: ?>

        <p>Pelanggan belum mengunggah bukti pembayaran.</p>

    <?php endif; ?>

    <hr>

    <?php
    date_default_timezone_set('Asia/Jakarta');

    $canComplete =
        $booking['status'] === 'confirmed' &&
        new DateTimeImmutable('now') >=
        new DateTimeImmutable($booking['end_at']);
    ?>

    <?php if ($canComplete): ?>

        <hr>

        <h2>Penyelesaian Rental</h2>

        <form action="/actions/admin/bookings/complete.php" method="POST"
            onsubmit="return confirm('Yakin ingin menyelesaikan booking ini?');">
            <?= csrf_field() ?>

            <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">

            <button type="submit">
                Selesaikan Rental
            </button>
        </form>

    <?php endif; ?>

    <a href="/views/admin/bookings/index.php">
        Kembali ke Daftar Booking
    </a>

</body>

</html>