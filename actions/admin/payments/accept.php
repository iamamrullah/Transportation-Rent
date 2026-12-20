<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

if (!is_post()) {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = filter_input(INPUT_POST, 'payment_id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID pembayaran tidak valid.');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT
            p.id,
            p.verification_status,
            b.id AS booking_id,
            b.status AS booking_status
        FROM payments p
        INNER JOIN bookings b ON b.id = p.booking_id
        WHERE p.id = :id
        LIMIT 1
        FOR UPDATE"
    );

    $stmt->execute(['id' => $id]);
    $payment = $stmt->fetch();

    if (
        !$payment ||
        $payment['verification_status'] !== 'pending' ||
        $payment['booking_status'] !== 'pending_payment'
    ) {
        throw new RuntimeException(
            'Pembayaran tidak ditemukan atau tidak dapat diverifikasi.'
        );
    }

    $adminId = (int) $_SESSION['admin']['id'];

    $updatePayment = $pdo->prepare(
        "UPDATE payments
         SET verification_status = 'accepted',
             verified_by = :admin_id,
             verified_at = NOW(),
             rejection_reason = NULL
         WHERE id = :id"
    );

    $updatePayment->execute([
        'admin_id' => $adminId,
        'id' => $id,
    ]);

    $updateBooking = $pdo->prepare(
        "UPDATE bookings
         SET status = 'confirmed'
         WHERE id = :booking_id"
    );

    $updateBooking->execute([
        'booking_id' => $payment['booking_id'],
    ]);

    $pdo->commit();

    set_flash('success', 'Pembayaran berhasil diterima dan booking dikonfirmasi.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    set_flash('error', 'Pembayaran gagal diverifikasi. Silakan periksa kembali.');
}

redirect('/views/admin/payments/show.php?id=' . $id);
