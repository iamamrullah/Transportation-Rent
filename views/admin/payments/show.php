<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$admin = $_SESSION['admin'];
date_default_timezone_set('Asia/Jakarta');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID pembayaran tidak valid.');
}

$stmt = $pdo->prepare("
    SELECT
        p.*,
        b.booking_code,
        b.customer_name,
        b.customer_phone,
        b.customer_email,
        b.start_at,
        b.end_at,
        b.duration_days,
        b.total_price,
        b.status AS booking_status,
        v.name AS vehicle_name,
        v.capacity AS vehicle_capacity,
        v.price_per_day,
        a.name AS verifier_name
    FROM payments p
    INNER JOIN bookings b ON b.id = p.booking_id
    INNER JOIN vehicles v ON v.id = b.vehicle_id
    LEFT JOIN admins a ON a.id = p.verified_by
    WHERE p.id = :id
    LIMIT 1
");

$stmt->execute(['id' => $id]);
$payment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$payment) {
    http_response_code(404);
    exit('Pembayaran tidak ditemukan.');
}

$success = get_flash('success');
$error = get_flash('error');

$canVerify =
    $payment['verification_status'] === 'pending' &&
    $payment['booking_status'] === 'pending_payment';

function detailPaymentDate($date)
{
    return date('d F Y, H:i', strtotime($date));
}

function detailPaymentPrice($price)
{
    return 'Rp ' . number_format((float) $price, 0, ',', '.');
}

function detailPaymentStatusLabel($status)
{
    return match ($status) {
        'pending' => 'Menunggu Verifikasi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
        default => ucfirst($status),
    };
}

function detailPaymentBookingStatus($status)
{
    return match ($status) {
        'pending_payment' => 'Menunggu Pembayaran',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        default => ucfirst($status),
    };
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - Rental Mobil</title>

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
                <div class="admin-breadcrumb">
                    RENTCAR / TRANSACTIONS / PAYMENTS / DETAIL
                </div>
                <h1>Detail Pembayaran</h1>
            </div>

            <div class="admin-topbar-date">
                <?= date('l, d F Y') ?>
            </div>
        </header>

        <section class="payments-page">

            <div class="payments-heading">
                <div>
                    <p class="admin-eyebrow">PAYMENT INFORMATION</p>
                    <h2>PAY-
                        <?= (int) $payment['id'] ?>
                    </h2>
                    <p>Informasi lengkap transaksi pembayaran pelanggan.</p>
                </div>

                <a href="/views/admin/payments/index.php" class="payment-detail-link">
                    ← Kembali
                </a>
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

            <div class="payment-detail-layout">

                <section class="payment-detail-card">
                    <div class="payment-detail-card-heading">
                        <div>
                            <p class="admin-eyebrow">CUSTOMER INFORMATION</p>
                            <h3>Informasi Pelanggan</h3>
                        </div>
                    </div>

                    <div class="payment-detail-grid">
                        <div>
                            <span>NAMA PELANGGAN</span>
                            <strong>
                                <?= e($payment['customer_name']) ?>
                            </strong>
                        </div>

                        <div>
                            <span>NOMOR TELEPON</span>
                            <strong>
                                <?= e($payment['customer_phone']) ?>
                            </strong>
                        </div>

                        <div class="payment-detail-full">
                            <span>EMAIL PELANGGAN</span>
                            <strong>
                                <?= e($payment['customer_email'] ?: '-') ?>
                            </strong>
                        </div>
                    </div>
                </section>

                <section class="payment-detail-card">
                    <div class="payment-detail-card-heading">
                        <div>
                            <p class="admin-eyebrow">BOOKING INFORMATION</p>
                            <h3>Informasi Booking</h3>
                        </div>
                        <span class="booking-status booking-status-<?= e($payment['booking_status']) ?>">
                            <?= e(detailPaymentBookingStatus($payment['booking_status'])) ?>
                        </span>
                    </div>

                    <div class="payment-detail-grid">
                        <div>
                            <span>KODE BOOKING</span>
                            <strong>
                                <?= e($payment['booking_code']) ?>
                            </strong>
                        </div>

                        <div>
                            <span>NAMA KENDARAAN</span>
                            <strong>
                                <?= e($payment['vehicle_name']) ?>
                            </strong>
                        </div>

                        <div>
                            <span>KAPASITAS KENDARAAN</span>
                            <strong>
                                <?= (int) $payment['vehicle_capacity'] ?> Orang
                            </strong>
                        </div>

                        <div>
                            <span>DURASI RENTAL</span>
                            <strong>
                                <?= (int) $payment['duration_days'] ?> Hari
                            </strong>
                        </div>

                        <div>
                            <span>MULAI RENTAL</span>
                            <strong>
                                <?= e(detailPaymentDate($payment['start_at'])) ?>
                            </strong>
                        </div>

                        <div>
                            <span>AKHIR RENTAL</span>
                            <strong>
                                <?= e(detailPaymentDate($payment['end_at'])) ?>
                            </strong>
                        </div>
                    </div>
                </section>

                <section class="payment-detail-card">
                    <div class="payment-detail-card-heading">
                        <div>
                            <p class="admin-eyebrow">PAYMENT DETAILS</p>
                            <h3>Informasi Pembayaran</h3>
                        </div>

                        <span class="payment-status payment-status-<?= e($payment['verification_status']) ?>">
                            <?= e(detailPaymentStatusLabel($payment['verification_status'])) ?>
                        </span>
                    </div>

                    <div class="payment-detail-grid">
                        <div>
                            <span>ID PEMBAYARAN</span>
                            <strong>PAY-
                                <?= (int) $payment['id'] ?>
                            </strong>
                        </div>

                        <div>
                            <span>TANGGAL PEMBAYARAN</span>
                            <strong>
                                <?= e(detailPaymentDate($payment['created_at'])) ?>
                            </strong>
                        </div>

                        <div>
                            <span>JUMLAH PEMBAYARAN</span>
                            <strong>
                                <?= e(detailPaymentPrice($payment['amount'])) ?>
                            </strong>
                        </div>

                        <div>
                            <span>STATUS VERIFIKASI</span>
                            <strong>
                                <?= e(detailPaymentStatusLabel($payment['verification_status'])) ?>
                            </strong>
                        </div>

                        <?php if ($payment['verified_at']): ?>
                            <div>
                                <span>WAKTU VERIFIKASI</span>
                                <strong>
                                    <?= e(detailPaymentDate($payment['verified_at'])) ?>
                                </strong>
                            </div>
                        <?php endif; ?>

                        <?php if ($payment['verifier_name']): ?>
                            <div>
                                <span>DIVERIFIKASI OLEH</span>
                                <strong>
                                    <?= e($payment['verifier_name']) ?>
                                </strong>
                            </div>
                        <?php endif; ?>

                        <?php if ($payment['rejection_reason']): ?>
                            <div class="payment-detail-full">
                                <span>ALASAN PENOLAKAN</span>
                                <strong>
                                    <?= e($payment['rejection_reason']) ?>
                                </strong>
                            </div>
                        <?php endif; ?>

                        <div class="payment-detail-full">
                            <span>BUKTI PEMBAYARAN</span>

                            <?php if ($payment['proof_path']): ?>
                                <a href="/actions/admin/payments/view-proof.php?id=<?= (int) $payment['id'] ?>"
                                    target="_blank" rel="noopener" class="payment-detail-link">
                                    Lihat Bukti Pembayaran →
                                </a>
                            <?php else: ?>
                                <strong>Belum ada bukti pembayaran.</strong>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <section class="payment-detail-total">
                    <div>
                        <p class="admin-eyebrow">TOTAL TRANSACTION</p>
                        <span>Total Pembayaran</span>
                    </div>

                    <strong>
                        <?= e(detailPaymentPrice($payment['amount'])) ?>
                    </strong>
                </section>

                <?php if ($canVerify): ?>
                    <section class="payment-detail-action">
                        <div>
                            <h3>Verifikasi Pembayaran</h3>
                            <p>
                                Periksa bukti pembayaran sebelum menerima atau menolak transaksi ini.
                            </p>
                        </div>

                        <div class="payment-detail-actions">

                            <form action="/actions/admin/payments/accept.php" method="POST"
                                onsubmit="return confirm('Terima pembayaran ini?')">

                                <?= csrf_field() ?>

                                <input type="hidden" name="payment_id" value="<?= (int) $payment['id'] ?>">

                                <button type="submit" class="payment-accept-button">
                                    Terima Pembayaran →
                                </button>
                            </form>

                            <form action="/actions/admin/payments/reject.php" method="POST" class="payment-reject-form">

                                <?= csrf_field() ?>

                                <input type="hidden" name="payment_id" value="<?= (int) $payment['id'] ?>">

                                <label for="rejection_reason">
                                    Alasan Penolakan
                                </label>

                                <textarea id="rejection_reason" name="rejection_reason" maxlength="255" required
                                    placeholder="Tuliskan alasan penolakan pembayaran..."></textarea>

                                <button type="submit" class="payment-reject-button">
                                    Tolak Pembayaran →
                                </button>
                            </form>

                        </div>
                    </section>
                <?php endif; ?>

            </div>
        </section>
    </main>

</body>

</html>