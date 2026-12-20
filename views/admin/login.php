<?php
require_once __DIR__ . '/../../includes/init.php';

if (is_admin()) {
    redirect('/views/admin/dashboard.php');
}

$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Rental Mobil</title>
</head>

<body>

    <main>
        <h1>Login Admin</h1>
        <p>Silakan masuk untuk mengelola rental mobil.</p>

        <?php if ($error): ?>
            <p style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <form action="/actions/admin/login.php" method="POST">
            <?= csrf_field() ?>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="150" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Masuk</button>
        </form>
    </main>

</body>

</html>