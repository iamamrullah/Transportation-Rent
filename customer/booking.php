
<?php

require_once __DIR__ . '/../includes/init.php';

$vehicleId = filter_input(INPUT_GET, 'vehicle_id', FILTER_VALIDATE_INT);

if (!$vehicleId || $vehicleId < 1) {
    set_flash('error', 'Kendaraan tidak valid.');
    redirect('/customer/catalog.php');
}

$stmt = $pdo->prepare("
    SELECT
        v.id,
        v.name,
        v.description,
        v.price_per_day,
        v.capacity,
        v.photo,
        c.name AS category_name
    FROM vehicles v
    INNER JOIN categories c ON c.id = v.category_id
    WHERE v.id = :id
      AND v.status = 'available'
    LIMIT 1
");

$stmt->execute(['id' => $vehicleId]);
$vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vehicle) {
    set_flash('error', 'Kendaraan tidak tersedia untuk dipesan.');
    redirect('/customer/catalog.php');
}

$page_title = 'Booking Kendaraan - Carento';

$error = get_flash('error');
$content = __DIR__ . '/../views/layouts/customer/booking-content.php';

require __DIR__ . '/../views/layouts/customer.php';
