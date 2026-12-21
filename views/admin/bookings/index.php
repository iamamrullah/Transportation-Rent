<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$stmt = $pdo->query(
    "SELECT
        b.id,
        b.booking_code,
        b.customer_name,
        b.customer_phone,
        b.customer_email,
        b.start_at,
        b.end_at,
        b.duration_days,
        b.total_price,
        b.status AS booking_status,
        b.payment_deadline,
        b.created_at,
        v.name AS vehicle_name,
        p.verification_status
    FROM bookings b
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    LEFT JOIN payments p ON p.booking_id = b.id
    ORDER BY b.created_at DESC"
);

$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking</title>
</head>

<body>

    <h1>Manajemen Booking</h1>

    <p>Total booking:
        <?= count($bookings) ?>
    </p>

    <?php if (empty($bookings)): ?>
        <p>Belum ada data booking.</p>
    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Periode Rental</th>
                    <th>Durasi</th>
                    <th>Total Harga</th>
                    <th>Status Booking</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($bookings as $index => $booking): ?>
                    <tr>
                        <td>
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= e($booking['booking_code']) ?>
                        </td>

                        <td>
                            <?= e($booking['customer_name']) ?><br>
                            <?= e($booking['customer_phone']) ?>
                        </td>

                        <td>
                            <?= e($booking['vehicle_name']) ?>
                        </td>

                        <td>
                            <?= e($booking['start_at']) ?><br>
                            s.d.
                            <?= e($booking['end_at']) ?>
                        </td>

                        <td>
                            <?= (int) $booking['duration_days'] ?> hari
                        </td>

                        <td>
                            Rp
                            <?= number_format((float) $booking['total_price'], 0, ',', '.') ?>
                        </td>

                        <td>
                            <?= e($booking['booking_status']) ?>
                        </td>

                        <td>
                            <?= e($booking['verification_status'] ?? 'belum_upload') ?>
                        </td>

                        <td>
                            <a href="/views/admin/bookings/show.php?id=<?= (int) $booking['id'] ?>">
                                Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</body>

</html>