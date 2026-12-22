<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$admin = $_SESSION['admin'];

$stmt = $pdo->query("
    SELECT
        p.id AS payment_id,
        p.amount,
        p.proof_path,
        p.verification_status,
        p.rejection_reason,
        p.verified_at,
        p.created_at AS payment_created_at,
        b.id AS booking_id,
        b.booking_code,
        b.customer_name,
        b.customer_phone,
        b.total_price,
        b.status AS booking_status,
        v.name AS vehicle_name
    FROM payments p
    INNER JOIN bookings b ON b.id = p.booking_id
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    ORDER BY p.created_at DESC
");

$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPayments = count($payments);
$pendingPayments = 0;
$acceptedPayments = 0;
$rejectedPayments = 0;

foreach ($payments as $payment) {
    if ($payment['verification_status'] === 'pending') {
        $pendingPayments++;
    } elseif ($payment['verification_status'] === 'accepted') {
        $acceptedPayments++;
    } elseif ($payment['verification_status'] === 'rejected') {
        $rejectedPayments++;
    }
}

function paymentIndexStatusLabel($status)
{
    return match ($status) {
        'pending' => 'Menunggu Verifikasi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
        default => ucfirst($status),
    };
}

function paymentIndexBookingLabel($status)
{
    return match ($status) {
        'pending_payment' => 'Menunggu Pembayaran',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        default => ucfirst($status),
    };
}

function paymentIndexDate($date)
{
    return date('d M Y', strtotime($date));
}

function paymentIndexPrice($price)
{
    return 'Rp ' . number_format((float) $price, 0, ',', '.');
}

$success = get_flash('success');
$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembayaran - Rental Mobil</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-payments.css">
</head>

<body class="admin-dashboard-page">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <a href="/views/admin/dashboard.php">RENTCAR<span>.</span></a>
            <p>MANAGEMENT SYSTEM</p>
        </div>

        <p class="admin-sidebar-label">MAIN MENU</p>

        <nav class="admin-nav">
            <a href="/views/admin/dashboard.php">Dashboard</a>
            <a href="/views/admin/vehicles/index.php">Kendaraan</a>
            <a href="/views/admin/categories/index.php">Kategori</a>
            <a href="/views/admin/bookings/index.php">Booking</a>
            <a href="/views/admin/payments/index.php" class="active">Pembayaran</a>
        </nav>

        <div class="admin-sidebar-bottom">
            <div class="admin-profile">
                <div class="admin-avatar">
                    <?= strtoupper(substr($admin['name'] ?? 'A', 0, 1)) ?>
                </div>
                <div>
                    <strong>
                        <?= e($admin['name'] ?? 'Administrator') ?>
                    </strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="/actions/admin/logout.php" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout">Logout →</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <div class="admin-breadcrumb">RENTCAR / TRANSACTIONS / PAYMENTS</div>
                <h1>Daftar Pembayaran</h1>
            </div>

            <div class="admin-topbar-date">
                <?= date('l, d F Y') ?>
            </div>
        </header>

        <section class="payments-page">

            <div class="payments-heading">
                <div>
                    <p class="admin-eyebrow">PAYMENT MANAGEMENT</p>
                    <h2>Seluruh Data Pembayaran</h2>
                    <p>Pantau dan verifikasi pembayaran transaksi penyewaan.</p>
                </div>
            </div>

            <?php if ($success): ?>
                <div class="payments-alert payments-alert-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="payments-alert payments-alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <div class="payments-summary">
                <div>
                    <span>TOTAL PEMBAYARAN</span>
                    <strong>
                        <?= $totalPayments ?>
                    </strong>
                </div>
                <div>
                    <span>MENUNGGU VERIFIKASI</span>
                    <strong>
                        <?= $pendingPayments ?>
                    </strong>
                </div>
                <div>
                    <span>DITERIMA</span>
                    <strong>
                        <?= $acceptedPayments ?>
                    </strong>
                </div>
                <div>
                    <span>DITOLAK</span>
                    <strong>
                        <?= $rejectedPayments ?>
                    </strong>
                </div>
            </div>

            <section class="payments-table-card">
                <div class="payments-table-heading">
                    <div>
                        <h3>Semua Data Pembayaran</h3>
                        <p>
                            <?= $totalPayments ?> pembayaran tercatat dalam sistem.
                        </p>
                    </div>
                </div>

                <?php if (empty($payments)): ?>
                    <div class="payments-empty">
                        <h3>Belum Ada Pembayaran</h3>
                        <p>Data pembayaran akan muncul setelah pelanggan mengunggah bukti pembayaran.</p>
                    </div>
                <?php else: ?>
                    <div class="payments-table-wrapper">
                        <table class="payments-table">
                            <thead>
                                <tr>
                                    <th>PEMBAYARAN</th>
                                    <th>BOOKING</th>
                                    <th>PELANGGAN</th>
                                    <th>KENDARAAN</th>
                                    <th>JUMLAH</th>
                                    <th>TANGGAL</th>
                                    <th>STATUS</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td>
                                            <div class="payment-identity">
                                                <strong>#
                                                    <?= (int) $payment['payment_id'] ?>
                                                </strong>
                                                <span>
                                                    <?= $payment['proof_path'] ? 'Bukti tersedia' : 'Belum ada bukti' ?>
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="payment-booking">
                                                <strong>
                                                    <?= e($payment['booking_code']) ?>
                                                </strong>
                                                <span>
                                                    <?= e(paymentIndexBookingLabel($payment['booking_status'])) ?>
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="payment-customer">
                                                <strong>
                                                    <?= e($payment['customer_name']) ?>
                                                </strong>
                                                <span>
                                                    <?= e($payment['customer_phone']) ?>
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <?= e($payment['vehicle_name']) ?>
                                        </td>

                                        <td class="payment-price">
                                            <?= e(paymentIndexPrice($payment['amount'])) ?>
                                        </td>

                                        <td>
                                            <?= e(paymentIndexDate($payment['payment_created_at'])) ?>
                                        </td>

                                        <td>
                                            <span
                                                class="payment-status payment-status-<?= e($payment['verification_status']) ?>">
                                                <?= e(paymentIndexStatusLabel($payment['verification_status'])) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a href="/views/admin/payments/show.php?id=<?= (int) $payment['payment_id'] ?>"
                                                class="payment-detail-link">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

        </section>
    </main>

</body>

</html>