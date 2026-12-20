<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

if (!is_post()) {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}

// Validasi ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'ID kendaraan tidak valid.');
    redirect('/views/admin/vehicles/index.php');
}

try {
    // Ambil data kendaraan
    $stmt = $pdo->prepare(
        'SELECT id, name, photo
         FROM vehicles
         WHERE id = :id'
    );

    $stmt->execute(['id' => $id]);
    $vehicle = $stmt->fetch();

    if (!$vehicle) {
        set_flash('error', 'Kendaraan tidak ditemukan.');
        redirect('/views/admin/vehicles/index.php');
    }

    // Periksa apakah kendaraan memiliki riwayat booking
    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM bookings
         WHERE vehicle_id = :vehicle_id'
    );

    $stmt->execute(['vehicle_id' => $id]);
    $bookingCount = (int) $stmt->fetchColumn();

    if ($bookingCount > 0) {
        set_flash(
            'error',
            'Kendaraan tidak dapat dihapus karena memiliki riwayat booking. Ubah status menjadi Tidak Aktif jika kendaraan tidak digunakan lagi.'
        );

        redirect('/views/admin/vehicles/index.php');
    }

    // Hapus data kendaraan
    $stmt = $pdo->prepare(
        'DELETE FROM vehicles WHERE id = :id'
    );

    $stmt->execute(['id' => $id]);

    // Hapus foto setelah data berhasil dihapus
    if (
        $vehicle['photo'] &&
        basename($vehicle['photo']) === $vehicle['photo']
    ) {
        $photoPath = __DIR__ . '/../../../uploads/' . $vehicle['photo'];

        if (is_file($photoPath)) {
            unlink($photoPath);
        }
    }

    set_flash('success', 'Kendaraan berhasil dihapus.');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash(
        'error',
        'Kendaraan gagal dihapus. Periksa apakah kendaraan masih digunakan oleh data lain.'
    );
}

redirect('/views/admin/vehicles/index.php');
