<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

date_default_timezone_set('Asia/Jakarta');

if (!is_post()) {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID booking tidak valid.');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id, status, end_at
         FROM bookings
         WHERE id = :id
         LIMIT 1
         FOR UPDATE"
    );

    $stmt->execute(['id' => $id]);
    $booking = $stmt->fetch();

    if (!$booking || $booking['status'] !== 'confirmed') {
        throw new RuntimeException(
            'Booking tidak ditemukan atau belum dikonfirmasi.'
        );
    }

    $now = new DateTimeImmutable('now');
    $rentalEnd = new DateTimeImmutable($booking['end_at']);

    if ($now < $rentalEnd) {
        throw new RuntimeException(
            'Rental belum mencapai waktu selesai.'
        );
    }

    $update = $pdo->prepare(
        "UPDATE bookings
         SET status = 'completed'
         WHERE id = :id"
    );

    $update->execute(['id' => $id]);

    $pdo->commit();

    set_flash('success', 'Booking berhasil ditandai selesai.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    set_flash('error', $e->getMessage());
}

redirect('/views/admin/bookings/show.php?id=' . $id);
