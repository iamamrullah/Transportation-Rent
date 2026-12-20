<?php
require_once __DIR__ . '/../../includes/init.php';
require_admin();

$admin = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rental Mobil</title>
</head>

<body>

    <main>
        <h1>Dashboard Admin</h1>

        <p>
            Selamat datang,
            <strong><?= e($admin['name']) ?></strong>!
        </p>

        <p>Email: <?= e($admin['email']) ?></p>

        <p>Autentikasi admin berhasil.</p>

        <form action="/actions/admin/logout.php" method="POST">
            <?= csrf_field() ?>
            <button type="submit">Logout</button>
        </form>
    </main>

</body>

</html>