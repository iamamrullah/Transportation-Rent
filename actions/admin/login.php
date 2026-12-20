<?php
require_once __DIR__ . '/../../includes/init.php';

if (!is_post()) {
    redirect('/views/admin/login.php');
}

$rawEmail = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($rawEmail) || !is_string($password)) {
    set_flash('error', 'Email atau password tidak valid.');
    redirect('/views/admin/login.php');
}

$email = strtolower(trim($rawEmail));

if (
    !is_string($email) ||
    !is_string($password) ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150 ||
    $password === ''
) {
    set_flash('error', 'Email atau password tidak valid.');
    redirect('/views/admin/login.php');
}

try {
    $stmt = $pdo->prepare(
        'SELECT id, name, email, password
         FROM admins
         WHERE email = :email
         LIMIT 1'
    );

    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password'])) {
        set_flash('error', 'Email atau password salah.');
        redirect('/views/admin/login.php');
    }

    if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);

        $update = $pdo->prepare(
            'UPDATE admins SET password = :password WHERE id = :id'
        );

        $update->execute([
            'password' => $newHash,
            'id' => $admin['id'],
        ]);
    }

    session_regenerate_id(true);

    $_SESSION['admin'] = [
        'id' => $admin['id'],
        'name' => $admin['name'],
        'email' => $admin['email'],
    ];

    redirect('/views/admin/dashboard.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash('error', 'Terjadi kesalahan. Silakan coba lagi.');
    redirect('/views/admin/login.php');
}
