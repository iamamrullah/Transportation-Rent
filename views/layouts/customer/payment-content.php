<?php
$rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
$date = fn ($value) => date('d/m/Y H:i', strtotime($value));
?>
<section class="status-page">

    <div class="status-card">

        <span class="section-label">BOOKING STATUS</span>
        <h1>Detail Booking &amp; Pembayaran</h1>

        <?php foreach (['success', 'error'] as $type): ?>
            <?php if ($message = get_flash($type)): ?>
                <div class="flash flash-<?= $type ?>" role="alert"><?= e($message) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>

        <dl class="status-list">
            <dt>Kode Booking</dt><dd><strong><?= e($booking['booking_code']) ?></strong></dd>
            <dt>Nama Pelanggan</dt><dd><?= e($booking['customer_name']) ?></dd>
            <dt>Kendaraan</dt><dd><?= e($booking['vehicle_name']) ?></dd>
            <dt>Mulai Sewa</dt><dd><?= e($date($booking['start_at'])) ?></dd>
            <dt>Selesai Sewa</dt><dd><?= e($date($booking['end_at'])) ?></dd>
            <dt>Durasi</dt><dd><?= (int) $booking['duration_days'] ?> hari</dd>
            <dt>Harga per Hari</dt><dd><?= $rupiah($booking['price_per_day']) ?></dd>
            <dt>Total Pembayaran</dt><dd><strong><?= $rupiah($booking['total_price']) ?></strong></dd>
            <dt>Batas Pembayaran</dt><dd><?= e($date($booking['payment_deadline'])) ?> WIB</dd>
            <dt>Status Booking</dt><dd><?= e($bookingLabel) ?></dd>
            <dt>Status Pembayaran</dt>
            <dd><?= e($payment ? ($paymentLabels[$payment['verification_status']] ?? $payment['verification_status']) : 'Belum ada bukti pembayaran') ?></dd>
            <?php if ($payment && $payment['rejection_reason']): ?>
                <dt>Alasan Penolakan</dt><dd><?= e($payment['rejection_reason']) ?></dd>
            <?php endif; ?>
        </dl>

        <?php if ($canUpload): ?>

            <h2>Upload Bukti Transfer</h2>

            <form action="/actions/customer/payments/upload.php" method="POST" enctype="multipart/form-data" class="status-form">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_code" value="<?= e($booking['booking_code']) ?>">
                <label for="proof_file">File bukti transfer (JPG/PNG, maksimal 10 MB)</label>
                <input type="file" id="proof_file" name="proof_file" accept=".jpg,.jpeg,.png" required>
                <button type="submit" class="booking-submit">Upload Bukti Transfer</button>
            </form>

        <?php elseif ($booking['status'] === 'confirmed'): ?>
            <p class="status-note">Pembayaran telah dikonfirmasi.</p>
        <?php elseif ($booking['status'] === 'completed'): ?>
            <p class="status-note">Penyewaan telah selesai.</p>
        <?php elseif ($payment && $payment['verification_status'] === 'pending'): ?>
            <p class="status-note">Bukti pembayaran sedang menunggu verifikasi admin.</p>
        <?php elseif ($now > $deadline): ?>
            <p class="status-note">Batas pembayaran telah berakhir.</p>
        <?php else: ?>
            <p class="status-note">Booking tidak dapat menerima pembayaran.</p>
        <?php endif; ?>

        <p><a href="/customer/check-status.php">Cek kode booking lain</a></p>

    </div>

</section>
