<?php
require_once __DIR__ . '/../../../includes/init.php';
require_admin();

$stmt = $pdo->query(
    'SELECT
        v.id,
        v.name,
        v.description,
        v.price_per_day,
        v.capacity,
        v.photo,
        v.status,
        v.created_at,
        c.name AS category_name,
        (
            SELECT COUNT(*)
            FROM bookings b
            WHERE b.vehicle_id = v.id
        ) AS booking_count
     FROM vehicles v
     INNER JOIN categories c ON c.id = v.category_id
     ORDER BY v.id DESC'
);

$vehicles = $stmt->fetchAll();

$success = get_flash('success');
$error = get_flash('error');

$statusLabels = [
    'available' => 'Tersedia',
    'maintenance' => 'Dalam Perawatan',
    'inactive' => 'Tidak Aktif',
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kendaraan - Rental Mobil</title>
</head>

<body>

    <main>
        <h1>Manajemen Kendaraan</h1>

        <p>
            Selamat datang,
            <?= e($_SESSION['admin']['name']) ?>
        </p>

        <a href="/views/admin/vehicles/create.php">
            Tambah Kendaraan
        </a>

        <a href="/views/admin/dashboard.php">
            Kembali ke Dashboard
        </a>

        <?php if ($success): ?>
            <p style="color: green;"><?= e($success) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;"><?= e($error) ?></p>
        <?php endif; ?>

        <?php if (empty($vehicles)): ?>

            <p>Belum ada kendaraan yang terdaftar.</p>

        <?php else: ?>

            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Kendaraan</th>
                        <th>Deskripsi</th>
                        <th>Kategori</th>
                        <th>Harga/Hari</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Jumlah Booking</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($vehicles as $index => $vehicle): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?php if ($vehicle['photo']): ?>
                                    <img src="/uploads/<?= e($vehicle['photo']) ?>" alt="<?= e($vehicle['name']) ?>" width="100">
                                <?php else: ?>
                                    Belum ada foto
                                <?php endif; ?>
                            </td>

                            <td><?= e($vehicle['name']) ?></td>

                            <td style="max-width: 250px;">
                                <?= $vehicle['description']
                                    ? nl2br(e($vehicle['description']))
                                    : '<em>Belum ada deskripsi</em>' ?>
                            </td>

                            <td><?= e($vehicle['category_name']) ?></td>

                            <td>
                                Rp <?= number_format(
                                    (float) $vehicle['price_per_day'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td><?= (int) $vehicle['capacity'] ?> orang</td>

                            <td>
                                <?= e(
                                    $statusLabels[$vehicle['status']]
                                    ?? $vehicle['status']
                                ) ?>
                            </td>

                            <td><?= (int) $vehicle['booking_count'] ?></td>

                            <td>
                                <a href="/views/admin/vehicles/edit.php?id=<?= (int) $vehicle['id'] ?>">
                                    Edit
                                </a>

                                <form action="/actions/admin/vehicles/delete.php" method="POST" style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    <?= csrf_field() ?>

                                    <input type="hidden" name="id" value="<?= (int) $vehicle['id'] ?>">

                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </main>

</body>

</html>