<?php
require_once __DIR__ . '/../../includes/init.php';

// Ambil kendaraan yang status operasionalnya tersedia
$stmt = $pdo->query(
    'SELECT
        v.id,
        v.name,
        v.description,
        v.price_per_day,
        v.capacity,
        v.photo,
        v.status,
        c.name AS category_name
     FROM vehicles v
     INNER JOIN categories c ON c.id = v.category_id
     WHERE v.status = "available"
     ORDER BY v.created_at DESC'
);

$vehicles = $stmt->fetchAll();
$success = get_flash('success');
$error = get_flash('error');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kendaraan - Rental Mobil</title>
    <link rel="stylesheet" href="/assets/css/customer.css">
</head>

<body>

    <main>
        <?php if ($success): ?>
            <p style="color: green;">
                <?= e($success) ?>
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>
        <header>
            <h1>Katalog Kendaraan</h1>
            <p>Pilih kendaraan yang sesuai dengan kebutuhan perjalanan Anda.</p>
        </header>

        <?php if (empty($vehicles)): ?>

            <p>Maaf, saat ini belum ada kendaraan yang tersedia.</p>

        <?php else: ?>

            <section>
                <?php foreach ($vehicles as $vehicle): ?>

                    <article>
                        <?php if ($vehicle['photo']): ?>
                            <img src="/uploads/<?= e(basename($vehicle['photo'])) ?>" alt="<?= e($vehicle['name']) ?>" width="250">
                        <?php else: ?>
                            <p>Foto belum tersedia.</p>
                        <?php endif; ?>

                        <h2><?= e($vehicle['name']) ?></h2>

                        <p>
                            Kategori:
                            <?= e($vehicle['category_name']) ?>
                        </p>

                        <p>
                            <?= $vehicle['description']
                                ? nl2br(e($vehicle['description']))
                                : 'Belum ada deskripsi kendaraan.' ?>
                        </p>

                        <p>
                            Kapasitas:
                            <?= (int) $vehicle['capacity'] ?> orang
                        </p>

                        <p>
                            Harga sewa:
                            Rp <?= number_format(
                                (float) $vehicle['price_per_day'],
                                0,
                                ',',
                                '.'
                            ) ?> / 24 jam
                        </p>

                        <a href="/views/customer/booking.php?vehicle_id=<?= (int) $vehicle['id'] ?>">
                            Pesan Kendaraan
                        </a>

                        <p>Status: Tersedia</p>
                    </article>

                    <hr>

                <?php endforeach; ?>
            </section>

        <?php endif; ?>
    </main>

</body>

</html>