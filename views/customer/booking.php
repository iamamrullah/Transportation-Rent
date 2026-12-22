<?php

$value = $_GET['vehicle_id'] ?? '';

header('Location: /customer/booking.php?vehicle_id=' . urlencode(is_string($value) ? $value : ''));
exit;
