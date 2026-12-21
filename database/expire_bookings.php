<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Akses ditolak.\n");
}

require_once __DIR__ . '/../includes/database.php';

try {
    $sql = "
        UPDATE bookings b
        LEFT JOIN payments p ON p.booking_id = b.id
        SET b.status = 'expired'
        WHERE b.status = 'pending_payment'
          AND b.payment_deadline <= NOW()
          AND p.id IS NULL
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    echo "Proses kedaluwarsa selesai.\n";
    echo "Jumlah booking yang diubah: " . $stmt->rowCount() . "\n";

} catch (PDOException $e) {
    error_log('Booking expiration error: ' . $e->getMessage());
    fwrite(STDERR, "Terjadi kesalahan saat memproses booking.\n");
    exit(1);
}
