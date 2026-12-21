<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$stmt = $pdo->query(
    "SELECT
        p.id,
        p.amount,
        p.proof_path,
        p.verification_status,
        p.created_at,
        b.booking_code,
        b.customer_name,
        b.customer_phone,
        v.name AS vehicle_name
    FROM payments p
    INNER JOIN bookings b ON b.id = p.booking_id
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    ORDER BY
        CASE
            WHEN p.verification_status = 'pending' THEN 0
            WHEN p.verification_status = 'rejected' THEN 1
            ELSE 2
        END,
        p.created_at DESC"
);

$payments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembayaran</title>
</head>

<body>

    <h1>Daftar Pembayaran</h1>

    <p>
        Total pembayaran:
        <?= count($payments) ?>
    </p>

    <?php if (empty($payments)): ?>
        <p>Belum ada pembayaran.</p>
    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Booking</th>
                    <th>Nama Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Nominal</th>
                    <th>Tanggal Upload</th>
                    <th>Status Verifikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($payments as $index => $payment): ?>
                    <tr>
                        <td>
                            <?= $index + 1 ?>
                        </td>
                        <td>
                            <?= e($payment['booking_code']) ?>
                        </td>
                        <td>
                            <?= e($payment['customer_name']) ?>
                        </td>
                        <td>
                            <?= e($payment['vehicle_name']) ?>
                        </td>
                        <td>
                            Rp
                            <?= number_format((float) $payment['amount'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <?= e($payment['created_at']) ?>
                        </td>
                        <td>
                            <?= e($payment['verification_status']) ?>
                        </td>
                        <td>
                            <a href="/views/admin/payments/show.php?id=<?= (int) $payment['id'] ?>">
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