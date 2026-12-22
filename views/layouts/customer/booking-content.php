
<section class="booking-page">

    <div class="booking-container">

        <div class="booking-heading">
            <span class="section-label">RESERVATION</span>
            <h1>Booking Your Journey</h1>
            <p>Lengkapi informasi berikut untuk memesan kendaraan pilihanmu.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="flash flash-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="booking-layout">

            <aside class="booking-summary">

                <div class="booking-car-image">
                    <?php if (!empty($vehicle['photo'])): ?>
                        <img
                            src="/uploads/<?= rawurlencode($vehicle['photo']) ?>"
                            alt="<?= e($vehicle['name']) ?>"
                        >
                    <?php else: ?>
                        <div class="booking-car-placeholder"></div>
                    <?php endif; ?>
                </div>

                <div class="booking-summary-content">

                    <span class="vehicle-category">
                        <?= e($vehicle['category_name']) ?>
                    </span>

                    <h2><?= e($vehicle['name']) ?></h2>

                    <p>
                        <?= e($vehicle['description'] ?? 'Kendaraan nyaman untuk perjalanan Anda.') ?>
                    </p>

                    <div class="booking-summary-info">
                        <span> <?= (int) $vehicle['capacity'] ?> Penumpang</span>
                        <span>✓ Kendaraan tersedia</span>
                    </div>

                    <div class="booking-summary-price">
                        <small>Harga sewa</small>
                        <strong>
                            Rp <?= number_format((float) $vehicle['price_per_day'], 0, ',', '.') ?>
                        </strong>
                        <small>/ 24 jam</small>
                    </div>

                </div>

            </aside>


            <div class="booking-form-card">

                <form id="bookingForm" action="/actions/customer/bookings/store.php" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="vehicle_id" value="<?= (int) $vehicle['id'] ?>">

                    <div class="booking-form-section">
                        <span class="booking-step">01</span>
                        <div>
                            <h2>Periode Penyewaan</h2>
                            <p>Minimal 24 jam dan kelipatan 24 jam.</p>
                        </div>
                    </div>

                    <div class="booking-form-grid">
                        <div class="booking-field">
                            <label for="start_at">Mulai Sewa</label>
                            <input type="datetime-local" id="start_at" name="start_at"  required>
                        </div>
                        <div class="booking-field">
                            <label for="end_at">Selesai Sewa</label>
                            <input type="datetime-local" id="end_at" name="end_at"  required>
                        </div>
                    </div>

                    <div class="booking-duration">
                        <span>Durasi Penyewaan</span>
                        <strong id="durationText">Belum dipilih</strong>
                    </div>

                    <div class="booking-divider"></div>

                    <div class="booking-form-section">
                        <span class="booking-step">02</span>
                        <div>
                            <h2>Informasi Customer</h2>
                            <p>Isi data diri sesuai identitas.</p>
                        </div>
                    </div>

                    <div class="booking-form-grid">
                        <div class="booking-field full-width">
                            <label for="customer_name">Nama Lengkap</label>
                            <input type="text" id="customer_name" name="customer_name" maxlength="120" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="booking-field">
                            <label for="customer_phone">Nomor WhatsApp</label>
                            <input type="tel" id="customer_phone" name="customer_phone" maxlength="30" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="booking-field">
                            <label for="customer_email">Email</label>
                            <input type="email" id="customer_email" name="customer_email" maxlength="150" placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="booking-divider"></div>

                    <label class="booking-agreement">
                        <input type="checkbox" name="agreement" value="1" required>
                        <span>Saya menyetujui ketentuan pemesanan dan memahami bahwa sistem tidak menyediakan pembatalan atau pengembalian dana secara otomatis.</span>
                    </label>

                    <div class="booking-total">
                        <div>
                            <span>Estimasi Total Sewa</span>
                            <small id="priceInfo">Pilih periode penyewaan</small>
                        </div>

                        <strong id="totalPrice">Rp 0</strong>
                    </div>

                    <button type="submit" class="booking-submit">
                        Lanjutkan Booking
                        <span></span>
                    </button>

                    <p class="booking-disclaimer">
                        Pastikan informasi yang kamu masukkan sudah benar.
                    </p>

                </form>

            </div>

        </div>

    </div>

</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const startAt = document.getElementById('start_at');
    const endAt = document.getElementById('end_at');
    const durationText = document.getElementById('durationText');
    const totalPrice = document.getElementById('totalPrice');
    const priceInfo = document.getElementById('priceInfo');
    const pricePerDay = <?= (float) $vehicle['price_per_day'] ?>;

    function toInputValue(date) {
        return new Date(date.getTime() - date.getTimezoneOffset() * 60000)
            .toISOString().slice(0, 16);
    }

    startAt.min = toInputValue(new Date());

    function calculate() {
        endAt.setCustomValidity('');
        totalPrice.textContent = 'Rp 0';

        if (!startAt.value || !endAt.value) {
            durationText.textContent = 'Belum dipilih';
            priceInfo.textContent = 'Pilih periode penyewaan';
            return;
        }

        const days = (new Date(endAt.value) - new Date(startAt.value)) / 86400000;

        if (days < 1 || !Number.isInteger(days)) {
            const message = 'Durasi minimal 24 jam dan harus kelipatan 24 jam.';
            endAt.setCustomValidity(message);
            durationText.textContent = 'Tidak valid';
            priceInfo.textContent = message;
            return;
        }

        durationText.textContent = days + ' hari';
        totalPrice.textContent = 'Rp ' + (days * pricePerDay).toLocaleString('id-ID');
        priceInfo.textContent = days + ' hari × Rp ' + pricePerDay.toLocaleString('id-ID');
    }

    startAt.addEventListener('change', function () {
        if (startAt.value) {
            const nextDay = new Date(startAt.value);
            nextDay.setDate(nextDay.getDate() + 1);
            endAt.min = toInputValue(nextDay);

            if (!endAt.value || endAt.value < endAt.min) {
                endAt.value = endAt.min;
            }
        }

        calculate();
    });

    endAt.addEventListener('change', calculate);
});
</script>
