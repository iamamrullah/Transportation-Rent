<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$admin = $_SESSION['admin'];

// Ambil seluruh data booking beserta kendaraan dan pembayaran.
$stmt = $pdo->query("
    SELECT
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
        b.created_at,
        v.name AS vehicle_name,
        p.verification_status AS payment_status
    FROM bookings b
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    LEFT JOIN payments p ON p.booking_id = b.id
    ORDER BY b.created_at DESC
");

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalBookings = count($bookings);
$pendingBookings = 0;
$confirmedBookings = 0;
$completedBookings = 0;

foreach ($bookings as $booking) {
    if ($booking['booking_status'] === 'pending_payment') {
        $pendingBookings++;
    } elseif ($booking['booking_status'] === 'confirmed') {
        $confirmedBookings++;
    } elseif ($booking['booking_status'] === 'completed') {
        $completedBookings++;
    }
}

function bookingStatusLabel($status)
{
    return match ($status) {
        'pending_payment' => 'Menunggu Pembayaran',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        default => ucfirst($status),
    };
}

function paymentStatusLabel($status)
{
    return match ($status) {
        'pending' => 'Menunggu Verifikasi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
        default => 'Belum Upload',
    };
}

function formatBookingDate($date)
{
    return date('d M Y', strtotime($date));
}

function formatBookingPrice($price)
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
    <title>Daftar Booking - Rental Mobil</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-bookings.css">
</head>

<body class="admin-dashboard-page">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <a href="/views/admin/dashboard.php">RENTCAR<span>.</span></a>
            <p>MANAGEMENT SYSTEM</p>
        </div>

        <p class="admin-sidebar-label">MAIN MENU</p>

        <nav class="admin-nav">
    <a href="/views/admin/dashboard.php" >Dashboard</a>
    <a href="/views/admin/vehicles/index.php" >Kendaraan</a>
    <a href="/views/admin/categories/index.php" >Kategori</a>
    <a href="/views/admin/bookings/index.php" class="active">Booking</a>
    <a href="/views/admin/payments/index.php" >Pembayaran</a>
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
                <button type="submit" class="admin-logout">Logout â†’</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <div class="admin-breadcrumb">RENTCAR / TRANSACTIONS / BOOKINGS</div>
                <h1>Daftar Booking</h1>
            </div>

            <div class="admin-topbar-date">
                <?= date('l, d F Y') ?>
            </div>
        </header>

        <section class="bookings-page">

            <div class="bookings-heading">
                <div>
                    <p class="admin-eyebrow">TRANSACTION MANAGEMENT</p>
                    <h2>Seluruh Data Booking</h2>
                    <p>Pantau dan kelola transaksi penyewaan kendaraan.</p>
                </div>
            </div>

            <?php if ($success): ?>
                <div class="bookings-alert bookings-alert-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bookings-alert bookings-alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <div class="bookings-summary">
                <div>
                    <span>TOTAL BOOKING</span>
                    <strong>
                        <?= $totalBookings ?>
                    </strong>
                </div>
                <div>
                    <span>MENUNGGU PEMBAYARAN</span>
                    <strong>
                        <?= $pendingBookings ?>
                    </strong>
                </div>
                <div>
                    <span>DIKONFIRMASI</span>
                    <strong>
                        <?= $confirmedBookings ?>
                    </strong>
                </div>
                <div>
                    <span>SELESAI</span>
                    <strong>
                        <?= $completedBookings ?>
                    </strong>
                </div>
            </div>

            <section class="bookings-table-card">
                <div class="bookings-table-heading">
                    <div>
                        <h3>Semua Data Booking</h3>
                        <p>
                            <?= $totalBookings ?> transaksi tercatat dalam sistem.
                        </p>
                    </div>
                </div>

                <?php if (empty($bookings)): ?>
                    <div class="bookings-empty">
                        <h3>Belum Ada Booking</h3>
                        <p>Data booking akan muncul ketika pelanggan melakukan pemesanan.</p>
                    </div>
                <?php else: ?>
                    <div class="bookings-table-wrapper">
                        <table class="bookings-table">
                            <thead>
                                <tr>
                                    <th>BOOKING</th>
                                    <th>PELANGGAN</th>
                                    <th>KENDARAAN</th>
                                    <th>PERIODE RENTAL</th>
                                    <th>TOTAL HARGA</th>
                                    <th>STATUS BOOKING</th>
                                    <th>PEMBAYARAN</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td>
                                            <div class="booking-identity">
                                                <strong>
                                                    <?= e($booking['booking_code']) ?>
                                                </strong>
                                                <span>#
                                                    <?= (int) $booking['id'] ?>
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="booking-customer">
                                                <strong>
                                                    <?= e($booking['customer_name']) ?>
                                                </strong>
                                                <span>
                                                    <?= e($booking['customer_phone']) ?>
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <?= e($booking['vehicle_name']) ?>
                                        </td>

                                        <td>
                                            <div class="booking-period">
                                                <strong>
                                                    <?= formatBookingDate($booking['start_at']) ?>
                                                </strong>
                                                <span>s.d.
                                                    <?= formatBookingDate($booking['end_at']) ?>
                                                </span>
                                                <small>
                                                    <?= (int) $booking['duration_days'] ?> hari
                                                </small>
                                            </div>
                                        </td>

                                        <td class="booking-price">
                                            <?= formatBookingPrice($booking['total_price']) ?>
                                        </td>

                                        <td>
                                            <span class="booking-status booking-status-<?= e($booking['booking_status']) ?>">
                                                <?= e(bookingStatusLabel($booking['booking_status'])) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span
                                                class="booking-payment booking-payment-<?= e($booking['payment_status'] ?? 'unpaid') ?>">
                                                <?= e(paymentStatusLabel($booking['payment_status'])) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a href="/views/admin/bookings/show.php?id=<?= (int) $booking['id'] ?>"
                                                class="booking-detail-link">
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
