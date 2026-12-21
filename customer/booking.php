
<?php

require_once __DIR__ . '/../includes/init.php';

$vehicleId = filter_input(INPUT_GET, 'vehicle_id', FILTER_VALIDATE_INT);

if (!$vehicleId) {
    header('Location: catalog.php');
    exit;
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
    header('Location: catalog.php');
    exit;
}

$page_title = 'Booking Kendaraan - Carento';

$content = __DIR__ . '/../views/customer/booking-content.php';

require __DIR__ . '/../views/layouts/customer.php';
