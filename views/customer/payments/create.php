<?php

$value = $_GET['code'] ?? '';

header('Location: /customer/payment.php?code=' . urlencode(is_string($value) ? $value : ''));
exit;
