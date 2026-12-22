<section class="status-page">

    <div class="status-card">

        <span class="section-label">CHECK STATUS</span>
        <h1>Cek Status Booking</h1>
        <p>Masukkan kode booking 8 karakter yang kamu terima setelah memesan.</p>

        <?php if (!empty($error)): ?>
            <div class="flash flash-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form action="/customer/check-status.php" method="GET" class="status-form">
            <label for="code">Kode Booking</label>
            <input type="text" id="code" name="code" value="<?= e($bookingCode) ?>"
                   minlength="8" maxlength="8" pattern="[A-Za-z0-9]{8}" autocomplete="off" required>
            <button type="submit" class="booking-submit">Cek Status</button>
        </form>

    </div>

</section>
