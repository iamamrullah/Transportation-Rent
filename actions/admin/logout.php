<?php
require_once __DIR__ . '/../../includes/init.php';

if (!is_post()) {
    redirect('/views/admin/dashboard.php');
}

require_admin();

logout_admin();

header('Location: /views/admin/login.php');
exit;
