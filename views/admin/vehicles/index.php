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

$admin = $_SESSION['admin'];

$statusLabels = [
    'available' => 'Tersedia',
    'maintenance' => 'Dalam Perawatan',
    'inactive' => 'Tidak Aktif',
];

function formatRupiah($amount)
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kendaraan - Rental Mobil</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-vehicles.css">
</head>

<body class="admin-dashboard-page">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <a href="/views/admin/dashboard.php">RENTCAR<span>.</span></a>
            <p>MANAGEMENT SYSTEM</p>
        </div>

        <div class="admin-sidebar-label">MENU UTAMA</div>

        <nav class="admin-nav">
    <a href="/views/admin/dashboard.php" >Dashboard</a>
    <a href="/views/admin/vehicles/index.php" class="active">Kendaraan</a>
    <a href="/views/admin/categories/index.php" >Kategori</a>
    <a href="/views/admin/bookings/index.php" >Booking</a>
    <a href="/views/admin/payments/index.php" >Pembayaran</a>
</nav>

        <div class="admin-sidebar-bottom">
            <div class="admin-profile">
                <div class="admin-avatar">
                    <?= e(strtoupper(substr($admin['name'], 0, 1))) ?>
                </div>

                <div>
                    <strong><?= e($admin['name']) ?></strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="/actions/admin/logout.php" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <div class="admin-breadcrumb">Manajemen / Kendaraan</div>
                <h1>Manajemen Kendaraan</h1>
            </div>

            <div class="admin-topbar-date">
                ADMIN PANEL
            </div>
        </header>

        <section class="vehicles-page">

            <div class="vehicles-heading">
                <div>
                    <p class="admin-eyebrow">INVENTARIS</p>
                    <h2>Daftar Kendaraan</h2>
                    <p>Kelola seluruh kendaraan yang tersedia dalam sistem rental.</p>
                </div>

                <a href="/views/admin/vehicles/create.php" class="vehicles-add-button">
                    Tambah Kendaraan
                </a>
            </div>

            <?php if ($success): ?>
                <div class="vehicles-alert vehicles-alert-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="vehicles-alert vehicles-alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <div class="vehicles-summary">
                <div>
                    <span>TOTAL KENDARAAN</span>
                    <strong><?= count($vehicles) ?></strong>
                </div>

                <div>
                    <span>TERSEDIA</span>
                    <strong>
                        <?= count(array_filter($vehicles, fn($v) => $v['status'] === 'available')) ?>
                    </strong>
                </div>

                <div>
                    <span>DALAM PERAWATAN</span>
                    <strong>
                        <?= count(array_filter($vehicles, fn($v) => $v['status'] === 'maintenance')) ?>
                    </strong>
                </div>
            </div>

            <div class="vehicles-table-card">

                <div class="vehicles-table-heading">
                    <div>
                        <h3>Seluruh Kendaraan</h3>
                        <p><?= count($vehicles) ?> kendaraan terdaftar</p>
                    </div>
                </div>

                <?php if (empty($vehicles)): ?>

                    <div class="vehicles-empty">
                        <h3>Belum Ada Kendaraan</h3>
                        <p>Tambahkan kendaraan pertama untuk mulai mengelola inventaris.</p>
                    </div>

                <?php else: ?>

                    <div class="vehicles-table-wrapper">
                        <table class="vehicles-table">
                            <thead>
                                <tr>
                                    <th>KENDARAAN</th>
                                    <th>KATEGORI</th>
                                    <th>HARGA / HARI</th>
                                    <th>KAPASITAS</th>
                                    <th>BOOKING</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($vehicles as $vehicle): ?>
                                    <tr>
                                        <td>
                                            <div class="vehicle-identity">
                                                <?php if ($vehicle['photo']): ?>
                                                    <img src="/uploads/<?= e($vehicle['photo']) ?>"
                                                        alt="<?= e($vehicle['name']) ?>">
                                                <?php else: ?>
                                                    <div class="vehicle-no-photo">NO IMAGE</div>
                                                <?php endif; ?>

                                                <div>
                                                    <strong><?= e($vehicle['name']) ?></strong>
                                                    <span>
                                                        <?= $vehicle['description']
                                                            ? e(mb_strimwidth($vehicle['description'], 0, 55, '...'))
                                                            : 'Belum ada deskripsi' ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td><?= e($vehicle['category_name']) ?></td>

                                        <td class="vehicle-price">
                                            <?= formatRupiah($vehicle['price_per_day']) ?>
                                        </td>

                                        <td><?= (int) $vehicle['capacity'] ?> orang</td>

                                        <td><?= (int) $vehicle['booking_count'] ?> kali</td>

                                        <td>
                                            <span class="vehicle-status vehicle-status-<?= e($vehicle['status']) ?>">
                                                <?= e($statusLabels[$vehicle['status']] ?? $vehicle['status']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="vehicle-actions">
                                                <a href="/views/admin/vehicles/edit.php?id=<?= (int) $vehicle['id'] ?>"
                                                    class="vehicle-edit-button">
                                                    Edit
                                                </a>

                                                <form action="/actions/admin/vehicles/delete.php" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                                    <?= csrf_field() ?>

                                                    <input type="hidden" name="id" value="<?= (int) $vehicle['id'] ?>">

                                                    <button type="submit" class="vehicle-delete-button">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

</body>

</html>

