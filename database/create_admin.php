<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Akses ditolak.');
}

require_once __DIR__ . '/../includes/database.php';

echo "=== PEMBUATAN AKUN ADMIN ===\n";

$name = trim(readline('Nama admin: '));
$email = trim(readline('Email admin: '));
$password = readline('Password admin: ');

if ($name === '' || strlen($name) > 100) {
    exit("Nama tidak valid.\n");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    exit("Email tidak valid.\n");
}

if (strlen($password) < 12) {
    exit("Password minimal 12 karakter.\n");
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO admins (name, email, password)
         VALUES (:name, :email, :password)'
    );

    $stmt->execute([
        'name' => $name,
        'email' => strtolower($email),
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    echo "Akun admin berhasil dibuat.\n";

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        exit("Email tersebut sudah terdaftar.\n");
    }

    error_log($e->getMessage());
    exit("Gagal membuat akun admin.\n");
}