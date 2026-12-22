<?php
require_once __DIR__ . '/../../../includes/init.php';

if (!is_post()) {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}

date_default_timezone_set('Asia/Jakarta');

$catalogUrl = '/customer/catalog.php';

$vehicleId = filter_input(INPUT_POST, 'vehicle_id', FILTER_VALIDATE_INT);
$rawInputs = [
    $_POST['customer_name'] ?? '',
    $_POST['customer_phone'] ?? '',
    $_POST['customer_email'] ?? '',
    $_POST['start_at'] ?? '',
    $_POST['end_at'] ?? '',
];

foreach ($rawInputs as $value) {
    if (!is_string($value)) {
        set_flash('error', 'Format data pemesanan tidak valid.');
        redirect($catalogUrl);
    }
}

[
    $customerName,
    $customerPhone,
    $customerEmail,
    $startInput,
    $endInput
] = array_map('trim', $rawInputs);

$agreement = $_POST['agreement'] ?? '';

if (!$vehicleId || $vehicleId < 1) {
    set_flash('error', 'Kendaraan tidak valid.');
    redirect($catalogUrl);
}

$bookingUrl = '/customer/booking.php?vehicle_id=' . $vehicleId;

if ($customerName === '' || mb_strlen($customerName) > 120) {
    set_flash('error', 'Nama wajib diisi dan maksimal 120 karakter.');
    redirect($bookingUrl);
}

if (
    !preg_match('/^[0-9+\-\s()]{8,30}$/', $customerPhone)
) {
    set_flash('error', 'Nomor HP tidak valid.');
    redirect($bookingUrl);
}

if (
    !filter_var($customerEmail, FILTER_VALIDATE_EMAIL) ||
    mb_strlen($customerEmail) > 150
) {
    set_flash('error', 'Alamat email tidak valid.');
    redirect($bookingUrl);
}

if ($agreement !== '1') {
    set_flash('error', 'Anda harus menyetujui ketentuan pemesanan.');
    redirect($bookingUrl);
}

$timezone = new DateTimeZone('Asia/Jakarta');

$startAt = DateTimeImmutable::createFromFormat(
    '!Y-m-d\TH:i',
    $startInput,
    $timezone
);

$startErrors = DateTimeImmutable::getLastErrors();

$endAt = DateTimeImmutable::createFromFormat(
    '!Y-m-d\TH:i',
    $endInput,
    $timezone
);

$endErrors = DateTimeImmutable::getLastErrors();

if (
    !$startAt ||
    !$endAt ||
    ($startErrors !== false &&
        ($startErrors['warning_count'] > 0 || $startErrors['error_count'] > 0)) ||
    ($endErrors !== false &&
        ($endErrors['warning_count'] > 0 || $endErrors['error_count'] > 0)) ||
    $startAt->format('Y-m-d\TH:i') !== $startInput ||
    $endAt->format('Y-m-d\TH:i') !== $endInput
) {
    set_flash('error', 'Format tanggal atau waktu tidak valid.');
    redirect($bookingUrl);
}

$now = new DateTimeImmutable('now', $timezone);

if ($startAt <= $now) {
    set_flash('error', 'Waktu mulai harus berada di masa depan.');
    redirect($bookingUrl);
}

if ($endAt <= $startAt) {
    set_flash('error', 'Waktu selesai harus setelah waktu mulai.');
    redirect($bookingUrl);
}

$durationSeconds = $endAt->getTimestamp() - $startAt->getTimestamp();

if ($durationSeconds < 86400 || $durationSeconds % 86400 !== 0) {
    set_flash(
        'error',
        'Durasi sewa minimal 24 jam dan harus kelipatan 24 jam.'
    );
    redirect($bookingUrl);
}

$durationDays = intdiv($durationSeconds, 86400);

$startAtDb = $startAt->format('Y-m-d H:i:s');
$endAtDb = $endAt->format('Y-m-d H:i:s');
$nowDb = $now->format('Y-m-d H:i:s');

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'SELECT id, price_per_day, status
         FROM vehicles
         WHERE id = :id
         FOR UPDATE'
    );

    $stmt->execute(['id' => $vehicleId]);
    $vehicle = $stmt->fetch();

    if (!$vehicle || $vehicle['status'] !== 'available') {
        $pdo->rollBack();

        set_flash('error', 'Kendaraan tidak tersedia.');
        redirect($catalogUrl);
    }

    $stmt = $pdo->prepare(
        "SELECT id
         FROM bookings
         WHERE vehicle_id = :vehicle_id
           AND (
                status = 'confirmed'
                OR (
                    status = 'pending_payment'
                    AND (
                        payment_deadline > :now
                        OR EXISTS (
                            SELECT 1 FROM payments p
                            WHERE p.booking_id = bookings.id
                              AND p.verification_status = 'pending'
                        )
                    )
                )
           )
           AND start_at < DATE_ADD(:end_at, INTERVAL 90 MINUTE)
           AND DATE_ADD(end_at, INTERVAL 90 MINUTE) > :start_at
         LIMIT 1"
    );

    $stmt->execute([
        'vehicle_id' => $vehicleId,
        'now' => $nowDb,
        'end_at' => $endAtDb,
        'start_at' => $startAtDb,
    ]);

    if ($stmt->fetch()) {
        $pdo->rollBack();

        set_flash(
            'error',
            'Jadwal kendaraan bertabrakan atau belum melewati jeda 90 menit.'
        );

        redirect($bookingUrl);
    }

    $pricePerDay = (float) $vehicle['price_per_day'];
    $totalPrice = $pricePerDay * $durationDays;

    if (
        !is_finite($totalPrice) ||
        $totalPrice > 9999999999.99
    ) {
        $pdo->rollBack();

        set_flash('error', 'Total harga melebihi batas yang diizinkan.');
        redirect($bookingUrl);
    }

    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $bookingCode = '';

    for ($i = 0; $i < 8; $i++) {
        $bookingCode .= $characters[random_int(0, strlen($characters) - 1)];
    }

    $paymentDeadline = $now->modify('+24 hours')->format('Y-m-d H:i:s');

    $stmt = $pdo->prepare(
        'INSERT INTO bookings (
            booking_code,
            vehicle_id,
            customer_name,
            customer_phone,
            customer_email,
            start_at,
            end_at,
            duration_days,
            price_per_day,
            total_price,
            status,
            payment_deadline
        ) VALUES (
            :booking_code,
            :vehicle_id,
            :customer_name,
            :customer_phone,
            :customer_email,
            :start_at,
            :end_at,
            :duration_days,
            :price_per_day,
            :total_price,
            :status,
            :payment_deadline
        )'
    );

    $stmt->execute([
        'booking_code' => $bookingCode,
        'vehicle_id' => $vehicleId,
        'customer_name' => $customerName,
        'customer_phone' => $customerPhone,
        'customer_email' => $customerEmail,
        'start_at' => $startAtDb,
        'end_at' => $endAtDb,
        'duration_days' => $durationDays,
        'price_per_day' => number_format($pricePerDay, 2, '.', ''),
        'total_price' => number_format($totalPrice, 2, '.', ''),
        'status' => 'pending_payment',
        'payment_deadline' => $paymentDeadline,
    ]);

    $pdo->commit();

    set_flash(
        'success',
        'Booking berhasil dibuat. Kode booking: ' . $bookingCode .
        '. Simpan kode ini untuk cek status booking.'
    );

    redirect('/customer/payment.php?code=' . urlencode($bookingCode));

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    set_flash(
        'error',
        'Terjadi kesalahan saat membuat booking. Silakan coba kembali.'
    );

    redirect($bookingUrl);
}
