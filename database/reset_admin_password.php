<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Akses ditolak.');
}

require_once __DIR__ . '/../includes/database.php';

$email = strtolower(trim(readline('Email admin: ')));
$password = readline('Password baru (minimal 12 karakter): ');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Email tidak valid.\n");
}

if (strlen($password) < 12) {
    exit("Password minimal 12 karakter.\n");
}

$stmt = $pdo->prepare(
    'UPDATE admins SET password = :password WHERE email = :email'
);

$stmt->execute([
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'email' => $email,
]);

if ($stmt->rowCount() === 0) {
    exit("Admin tidak ditemukan atau password tidak berubah.\n");
}

echo "Password berhasil diperbarui.\n";
