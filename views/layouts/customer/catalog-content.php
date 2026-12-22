
<?php foreach (['success', 'error'] as $type): ?>
    <?php if ($message = get_flash($type)): ?>
        <div class="flash flash-<?= $type ?>" role="alert"><?= e($message) ?></div>
    <?php endif; ?>
<?php endforeach; ?>

<section class="hero-section">

    <div class="hero-overlay"></div>

    <div class="hero-container">

        <span class="hero-label">
            FIND YOUR PERFECT CAR
        </span>

        <h1>
            Looking for a vehicle?
            <br>
            You're in the perfect spot.
        </h1>

        <p>
            Temukan kendaraan terbaik untuk menemani
            perjalananmu dengan nyaman dan mudah.
        </p>

        <div class="hero-features">
            <span>✓ Harga kompetitif</span>
            <span>✓ Kendaraan berkualitas</span>
            <span>✓ Pelayanan terpercaya</span>
        </div>

    </div>

</section>


<section class="search-section">

    <form action="/customer/catalog.php#vehicles" method="GET" class="vehicle-search">

        <div class="search-field">
            <label for="searchVehicle">Cari Kendaraan</label>

            <input
                type="text"
                id="searchVehicle"
                name="q"
                placeholder="Nama kendaraan..."
                value="<?= e($q) ?>"
            >
        </div>

        <div class="search-field">
            <label for="categoryFilter">Kategori</label>

            <select name="category_id" id="categoryFilter">

                <option value="">Semua Kategori</option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int) $category['id'] ?>"
                        <?= (string) $categoryId === (string) $category['id'] ? 'selected' : '' ?>
                    >
                        <?= e($category['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <button type="submit" class="search-button">
            Cari Kendaraan
        </button>

    </form>

</section>


<section class="brand-strip" aria-label="Pilihan kendaraan">
    <div class="brand-strip-inner">

        <div class="brand-strip-heading">
            <span class="section-label">
                CURATED FOR YOUR JOURNEY
            </span>

            <h2>Premium Brands</h2>

            <p>
                Pilihan kendaraan untuk setiap perjalanan.
            </p>
        </div>

        <div class="brand-wordmarks">
            <span>TOYOTA</span>
            <span>HONDA</span>
            <span>SUZUKI</span>
            <span>MITSUBISHI</span>
            <span>HYUNDAI</span>
            <span>BMW</span>
        </div>

    </div>
</section>



<section class="vehicle-section" id="vehicles">

    <div class="section-heading">

        <div>
            <span class="section-label">OUR COLLECTION</span>

            <h2>Most Searched Vehicles</h2>

            <p>
                Temukan kendaraan yang sesuai dengan kebutuhanmu.
            </p>
        </div>

        <span class="vehicle-count">
            <?= $totalVehicles ?> Kendaraan
        </span>

    </div>


    <?php if (!empty($vehicles)): ?>

        <div class="vehicle-grid">

            <?php foreach ($vehicles as $vehicle): ?>

                <article class="vehicle-card">

                    <div class="vehicle-image">

                        <?php if (!empty($vehicle['photo'])): ?>

                            <img
                                src="/uploads/<?= rawurlencode($vehicle['photo']) ?>"
                                alt="<?= e($vehicle['name']) ?>"
                                loading="lazy"
                            >

                        <?php else: ?>

                        <?php endif; ?>

                        <span class="available-badge">
                            Tersedia
                        </span>

                    </div>


                    <div class="vehicle-card-body">

                        <span class="vehicle-category">
                            <?= e($vehicle['category_name']) ?>
                        </span>

                        <h3>
                            <?= e($vehicle['name']) ?>
                        </h3>

                        <p class="vehicle-description">
                            <?= e($vehicle['description'] ?? 'Kendaraan nyaman untuk perjalanan Anda.') ?>
                        </p>

                        <div class="vehicle-info">

                            <span> <?= (int) $vehicle['capacity'] ?> Penumpang</span>

                            <span>Siap disewa</span>

                        </div>

                        <div class="vehicle-card-footer">

                            <div class="vehicle-price">
                                <small>Mulai dari</small>

                                <strong>
                                    Rp <?= number_format((float) $vehicle['price_per_day'], 0, ',', '.') ?>
                                </strong>

                                <small>/ 24 jam</small>
                            </div>

                            <a
                                href="/customer/booking.php?vehicle_id=<?= (int) $vehicle['id'] ?>"
                                class="vehicle-book-button"
                            >
                                Pesan
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-vehicles">

            <h3>Kendaraan tidak ditemukan</h3>

            <p>
                Coba gunakan kata kunci atau kategori lainnya.
            </p>

            <a href="/customer/catalog.php">
                Tampilkan Semua Kendaraan
            </a>

        </div>

    <?php endif; ?>


    <?php if ($totalPages > 1): ?>

        <div class="pagination">

            <?php if ($page > 1): ?>

                <a href="?q=<?= urlencode($q) ?>&category_id=<?= urlencode((string) ($categoryId ?? '')) ?>&page=<?= $page - 1 ?>#vehicles">
                    &laquo;
                </a>

            <?php endif; ?>


            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <a
                    href="?q=<?= urlencode($q) ?>&category_id=<?= urlencode((string) ($categoryId ?? '')) ?>&page=<?= $i ?>#vehicles"
                    class="<?= $i === $page ? 'active' : '' ?>"
                >
                    <?= $i ?>
                </a>

            <?php endfor; ?>


            <?php if ($page < $totalPages): ?>

                <a href="?q=<?= urlencode($q) ?>&category_id=<?= urlencode((string) ($categoryId ?? '')) ?>&page=<?= $page + 1 ?>#vehicles">
                    &raquo;
                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</section>
