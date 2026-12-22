<?php

require_once __DIR__ . '/../includes/init.php';

$rawCode = $_GET['code'] ?? null;
$bookingCode = is_string($rawCode) ? strtoupper(trim($rawCode)) : '';
$error = get_flash('error');

if ($rawCode !== null) {
    if (!preg_match('/^[A-Z0-9]{8}$/', $bookingCode)) {
        $error = 'Kode booking harus 8 karakter huruf atau angka.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM bookings WHERE booking_code = :code LIMIT 1');
        $stmt->execute(['code' => $bookingCode]);

        if ($stmt->fetch()) {
            redirect('/customer/payment.php?code=' . urlencode($bookingCode));
        }

        $error = 'Booking dengan kode tersebut tidak ditemukan.';
    }
}

$page_title = 'Cek Status Booking - Carento';

$content = __DIR__ . '/../views/layouts/customer/check-status-content.php';

require __DIR__ . '/../views/layouts/customer.php';
