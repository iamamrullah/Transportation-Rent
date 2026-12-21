<?php
require_once __DIR__ . '/../../includes/init.php';

// Ambil ID kendaraan dari URL
$vehicleId = filter_input(INPUT_GET, 'vehicle_id', FILTER_VALIDATE_INT);

if (!$vehicleId || $vehicleId < 1) {
    set_flash('error', 'Kendaraan tidak valid.');
    redirect('/views/customer/catalog.php');
}

// Ambil kendaraan yang tersedia
$stmt = $pdo->prepare(
    'SELECT
        v.id,
        v.name,
        v.price_per_day,
        v.capacity,
        v.photo,
        v.status,
        c.name AS category_name
     FROM vehicles v
     INNER JOIN categories c ON c.id = v.category_id
     WHERE v.id = :id
       AND v.status = :status'
);

$stmt->execute([
    'id' => $vehicleId,
    'status' => 'available',
]);

$vehicle = $stmt->fetch();

if (!$vehicle) {
    set_flash('error', 'Kendaraan tidak tersedia untuk dipesan.');
    redirect('/views/customer/catalog.php');
}

$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - Rental Mobil</title>
</head>

<body>

    <main>
        <h1>Form Pemesanan Kendaraan</h1>

        <?php if ($error): ?>
            <p style="color: red;"><?= e($error) ?></p>
        <?php endif; ?>

        <section>
            <h2>Informasi Kendaraan</h2>

            <?php if ($vehicle['photo']): ?>
                <img src="/uploads/<?= e(basename($vehicle['photo'])) ?>" alt="<?= e($vehicle['name']) ?>" width="250">
            <?php endif; ?>

            <p>Nama: <?= e($vehicle['name']) ?></p>
            <p>Kategori: <?= e($vehicle['category_name']) ?></p>
            <p>Kapasitas: <?= (int) $vehicle['capacity'] ?> orang</p>

            <p>
                Harga:
                Rp <?= number_format(
                    (float) $vehicle['price_per_day'],
                    0,
                    ',',
                    '.'
                ) ?> / 24 jam
            </p>
        </section>

        <hr>

        <form action="/actions/customer/bookings/store.php" method="POST">
            <?= csrf_field() ?>

            <input type="hidden" name="vehicle_id" value="<?= (int) $vehicle['id'] ?>">

            <h2>Identitas Pemesan</h2>

            <div>
                <label for="customer_name">Nama Lengkap</label>
                <input type="text" name="customer_name" id="customer_name" maxlength="120" required>
            </div>

            <div>
                <label for="customer_phone">Nomor HP</label>
                <input type="tel" name="customer_phone" id="customer_phone" maxlength="30" required>
            </div>

            <div>
                <label for="customer_email">Email</label>
                <input type="email" name="customer_email" id="customer_email" maxlength="150" required>
            </div>

            <h2>Jadwal Penyewaan</h2>

            <div>
                <label for="start_at">Tanggal dan Waktu Mulai</label>
                <input type="datetime-local" name="start_at" id="start_at" required>
            </div>

            <div>
                <label for="end_at">Tanggal dan Waktu Selesai</label>
                <input type="datetime-local" name="end_at" id="end_at" required>
            </div>

            <p>
                Minimal penyewaan adalah 24 jam dan durasi harus
                merupakan kelipatan 24 jam.
            </p>

            <h2>Persetujuan</h2>

            <div>
                <input type="checkbox" name="agreement" id="agreement" value="1" required>

                <label for="agreement">
                    Saya menyetujui ketentuan pemesanan dan memahami
                    bahwa sistem tidak menyediakan pembatalan atau
                    pengembalian dana secara otomatis.
                </label>
            </div>

            <button type="submit">Lanjutkan Pemesanan</button>

            <a href="/views/customer/catalog.php">Kembali ke Katalog</a>
        </form>
    </main>

</body>

</html>