<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

if (!is_post()) {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = filter_input(INPUT_POST, 'payment_id', FILTER_VALIDATE_INT);
$rawReason = $_POST['rejection_reason'] ?? '';

if (!is_string($rawReason)) {
    set_flash('error', 'Format alasan penolakan tidak valid.');
    redirect('/views/admin/payments/index.php');
}

$reason = trim($rawReason);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID pembayaran tidak valid.');
}

if ($reason === '' || strlen($reason) > 255) {
    set_flash('error', 'Alasan penolakan wajib diisi (maksimal 255 karakter).');
    redirect('/views/admin/payments/show.php?id=' . $id);
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT
            p.id,
            p.verification_status,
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
            'Pembayaran tidak ditemukan atau tidak dapat ditolak.'
        );
    }

    $adminId = (int) $_SESSION['admin']['id'];

    $update = $pdo->prepare(
        "UPDATE payments
         SET verification_status = 'rejected',
             rejection_reason = :reason,
             verified_by = :admin_id,
             verified_at = NOW()
         WHERE id = :id"
    );

    $update->execute([
        'reason' => $reason,
        'admin_id' => $adminId,
        'id' => $id,
    ]);

    $pdo->commit();

    set_flash('success', 'Pembayaran berhasil ditolak.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    set_flash('error', 'Pembayaran gagal ditolak. Silakan periksa kembali.');
}

redirect('/views/admin/payments/show.php?id=' . $id);
