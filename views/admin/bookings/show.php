<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$admin = $_SESSION['admin'];
date_default_timezone_set('Asia/Jakarta');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID booking tidak valid.');
}

$stmt = $pdo->prepare("
    SELECT
        b.*,
        v.name AS vehicle_name,
        v.photo AS vehicle_photo,
        v.capacity AS vehicle_capacity,
        v.price_per_day AS vehicle_current_price,
        p.id AS payment_id,
        p.amount AS payment_amount,
        p.proof_path,
        p.verification_status AS payment_status,
        p.rejection_reason,
        p.verified_at
    FROM bookings b
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    LEFT JOIN payments p ON p.booking_id = b.id
    WHERE b.id = :id
    LIMIT 1
");
$stmt->execute(['id' => $id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    http_response_code(404);
    exit('Booking tidak ditemukan.');
}

$success = get_flash('success');
$error = get_flash('error');

$now = new DateTimeImmutable('now');
$rentalEnd = new DateTimeImmutable($booking['end_at']);

$canComplete =
    $booking['status'] === 'confirmed' &&
    $now >= $rentalEnd;

function detailBookingDate($date)
{
    return date('d F Y, H:i', strtotime($date));
}

function detailBookingPrice($price)
{
    return 'Rp ' . number_format((float) $price, 0, ',', '.');
}

function detailBookingStatus($status)
{
    return match ($status) {
        'pending_payment' => 'Menunggu Pembayaran',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        default => ucfirst($status),
    };
}

function detailPaymentStatus($status)
{
    return match ($status) {
        'pending' => 'Menunggu Verifikasi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
        default => 'Belum Upload',
    };
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - Rental Mobil</title>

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
            <a href="/views/admin/dashboard.php">Dashboard</a>
            <a href="/views/admin/vehicles/index.php">Kendaraan</a>
            <a href="/views/admin/categories/index.php">Kategori</a>
            <a href="/views/admin/bookings/index.php" class="active">Booking</a>
            <a href="/views/admin/payments/index.php">Pembayaran</a>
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
                <div class="admin-breadcrumb">RENTCAR / TRANSACTIONS / BOOKINGS / DETAIL</div>
                <h1>Detail Booking</h1>
            </div>
            <div class="admin-topbar-date">
                <?= date('l, d F Y') ?>
            </div>
        </header>

        <section class="bookings-page">

            <div class="bookings-heading">
                <div>
                    <p class="admin-eyebrow">BOOKING INFORMATION</p>
                    <h2>
                        <?= e($booking['booking_code']) ?>
                    </h2>
                    <p>Informasi lengkap transaksi penyewaan kendaraan.</p>
                </div>

                <a href="/views/admin/bookings/index.php" class="booking-detail-link">
                    ← Kembali ke Booking
                </a>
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

            <div class="booking-detail-layout">

                <section class="booking-detail-card">
                    <div class="booking-detail-card-heading">
                        <div>
                            <p class="admin-eyebrow">TRANSACTION</p>
                            <h3>Informasi Booking</h3>
                        </div>
                        <span class="booking-status booking-status-<?= e($booking['status']) ?>">
                            <?= e(detailBookingStatus($booking['status'])) ?>
                        </span>
                    </div>

                    <div class="booking-detail-grid">
                        <div>
                            <span>KODE BOOKING</span>
                            <strong>
                                <?= e($booking['booking_code']) ?>
                            </strong>
                        </div>
                        <div>
                            <span>TANGGAL PEMESANAN</span>
                            <strong>
                                <?= e(detailBookingDate($booking['created_at'])) ?>
                            </strong>
                        </div>
                        <div>
                            <span>MULAI RENTAL</span>
                            <strong>
                                <?= e(detailBookingDate($booking['start_at'])) ?>
                            </strong>
                        </div>
                        <div>
                            <span>SELESAI RENTAL</span>
                            <strong>
                                <?= e(detailBookingDate($booking['end_at'])) ?>
                            </strong>
                        </div>
                        <div>
                            <span>DURASI</span>
                            <strong>
                                <?= (int) $booking['duration_days'] ?> hari
                            </strong>
                        </div>
                        <div>
                            <span>BATAS PEMBAYARAN</span>
                            <strong>
                                <?= e(detailBookingDate($booking['payment_deadline'])) ?>
                            </strong>
                        </div>
                    </div>
                </section>

                <section class="booking-detail-card">
                    <div class="booking-detail-card-heading">
                        <div>
                            <p class="admin-eyebrow">CUSTOMER</p>
                            <h3>Informasi Pelanggan</h3>
                        </div>
                    </div>

                    <div class="booking-detail-grid">
                        <div>
                            <span>NAMA PELANGGAN</span>
                            <strong>
                                <?= e($booking['customer_name']) ?>
                            </strong>
                        </div>
                        <div>
                            <span>NOMOR TELEPON</span>
                            <strong>
                                <?= e($booking['customer_phone']) ?>
                            </strong>
                        </div>
                        <div class="booking-detail-full">
                            <span>EMAIL</span>
                            <strong>
                                <?= e($booking['customer_email']) ?>
                            </strong>
                        </div>
                    </div>
                </section>

                <section class="booking-detail-card">
                    <div class="booking-detail-card-heading">
                        <div>
                            <p class="admin-eyebrow">VEHICLE</p>
                            <h3>Informasi Kendaraan</h3>
                        </div>
                    </div>

                    <div class="booking-detail-grid">
                        <div>
                            <span>NAMA KENDARAAN</span>
                            <strong>
                                <?= e($booking['vehicle_name']) ?>
                            </strong>
                        </div>
                        <div>
                            <span>KAPASITAS</span>
                            <strong>
                                <?= (int) $booking['vehicle_capacity'] ?> penumpang
                            </strong>
                        </div>
                        <div>
                            <span>HARGA PER HARI SAAT BOOKING</span>
                            <strong>
                                <?= e(detailBookingPrice($booking['price_per_day'])) ?>
                            </strong>
                        </div>
                    </div>
                </section>

                <section class="booking-detail-card">
                    <div class="booking-detail-card-heading">
                        <div>
                            <p class="admin-eyebrow">PAYMENT</p>
                            <h3>Informasi Pembayaran</h3>
                        </div>
                        <span class="booking-payment booking-payment-<?= e($booking['payment_status'] ?? 'unpaid') ?>">
                            <?= e(detailPaymentStatus($booking['payment_status'])) ?>
                        </span>
                    </div>

                    <div class="booking-detail-grid">
                        <div>
                            <span>STATUS PEMBAYARAN</span>
                            <strong>
                                <?= e(detailPaymentStatus($booking['payment_status'])) ?>
                            </strong>
                        </div>
                        <div>
                            <span>JUMLAH PEMBAYARAN</span>
                            <strong>
                                <?= $booking['payment_amount'] !== null
                                    ? e(detailBookingPrice($booking['payment_amount']))
                                    : 'Belum tersedia' ?>
                            </strong>
                        </div>

                        <?php if ($booking['verified_at']): ?>
                            <div>
                                <span>WAKTU VERIFIKASI</span>
                                <strong>
                                    <?= e(detailBookingDate($booking['verified_at'])) ?>
                                </strong>
                            </div>
                        <?php endif; ?>

                        <?php if ($booking['rejection_reason']): ?>
                            <div class="booking-detail-full">
                                <span>ALASAN PENOLAKAN</span>
                                <strong>
                                    <?= e($booking['rejection_reason']) ?>
                                </strong>
                            </div>
                        <?php endif; ?>

                        <?php if ($booking['proof_path']): ?>
                            <div class="booking-detail-full">
                                <a href="/actions/admin/payments/view-proof.php?id=<?= (int) $booking['payment_id'] ?>"
                                    target="_blank" rel="noopener" class="booking-detail-link">
                                    Lihat Bukti Pembayaran →
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="booking-detail-card booking-detail-total">
                    <div>
                        <p class="admin-eyebrow">TOTAL TRANSACTION</p>
                        <span>Total Harga Rental</span>
                    </div>
                    <strong>
                        <?= e(detailBookingPrice($booking['total_price'])) ?>
                    </strong>
                </section>

                <?php if ($canComplete): ?>
                    <section class="booking-detail-action">
                        <div>
                            <h3>Rental Telah Berakhir</h3>
                            <p>Periode rental sudah selesai. Tandai booking ini sebagai selesai.</p>
                        </div>

                        <form action="/actions/admin/bookings/complete.php" method="POST"
                            onsubmit="return confirm('Tandai booking ini sebagai selesai?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                            <button type="submit">Tandai Selesai →</button>
                        </form>
                    </section>
                <?php endif; ?>

            </div>
        </section>
    </main>

</body>

</html>