
<section class="booking-page">

    <div class="booking-container">

        <div class="booking-heading">
            <span class="section-label">RESERVATION</span>
            <h1>Booking Your Journey</h1>
            <p>Lengkapi informasi berikut untuk memesan kendaraan pilihanmu.</p>
        </div>

        <div class="booking-layout">

            <!-- VEHICLE SUMMARY -->
            <aside class="booking-summary">

                <div class="booking-car-image">
                    <?php if (!empty($vehicle['photo'])): ?>
                        <img
                            src="/Transportation-Rent/uploads/<?= rawurlencode($vehicle['photo']) ?>"
                            alt="<?= e($vehicle['name']) ?>"
                        >
                    <?php else: ?>
                        <div class="booking-car-placeholder">🚘</div>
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
                        <span>👥 <?= (int) $vehicle['capacity'] ?> Penumpang</span>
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


            <!-- BOOKING FORM -->
            <div class="booking-form-card">

                <form id="bookingForm" method="POST">

                    <div class="booking-form-section">
                        <span class="booking-step">01</span>
                        <div>
                            <h2>Periode Penyewaan</h2>
                            <p>Tentukan tanggal mulai dan selesai sewa.</p>
                        </div>
                    </div>

                    <div class="booking-form-grid">

                        <div class="booking-field">
                            <label for="start_date">Tanggal Mulai</label>
                            <input
                                type="date"
                                id="start_date"
                                name="start_date"
                                required
                            >
                        </div>

                        <div class="booking-field">
                            <label for="end_date">Tanggal Selesai</label>
                            <input
                                type="date"
                                id="end_date"
                                name="end_date"
                                required
                            >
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
                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                        </div>

                        <div class="booking-field">
                            <label for="customer_phone">Nomor WhatsApp</label>
                            <input
                                type="tel"
                                id="customer_phone"
                                name="customer_phone"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                        </div>

                        <div class="booking-field">
                            <label for="customer_nik">NIK</label>
                            <input
                                type="text"
                                id="customer_nik"
                                name="customer_nik"
                                placeholder="16 digit NIK"
                                maxlength="16"
                                required
                            >
                        </div>

                    </div>


                    <div class="booking-divider"></div>


                    <div class="booking-total">
                        <div>
                            <span>Estimasi Total Sewa</span>
                            <small id="priceInfo">Pilih periode penyewaan</small>
                        </div>

                        <strong id="totalPrice">Rp 0</strong>
                    </div>


                    <button type="submit" class="booking-submit">
                        Lanjutkan Booking
                        <span>→</span>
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

    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');

    const durationText = document.getElementById('durationText');
    const totalPrice = document.getElementById('totalPrice');
    const priceInfo = document.getElementById('priceInfo');

    const pricePerDay = <?= (float) $vehicle['price_per_day'] ?>;

    const today = new Date();
    const localToday = new Date(
        today.getTime() - today.getTimezoneOffset() * 60000
    ).toISOString().split('T')[0];

    startDate.min = localToday;
    endDate.min = localToday;

    function calculateBooking() {

        if (!startDate.value || !endDate.value) {
            durationText.textContent = 'Belum dipilih';
            totalPrice.textContent = 'Rp 0';
            priceInfo.textContent = 'Pilih periode penyewaan';
            return;
        }

        const start = new Date(startDate.value + 'T00:00:00');
        const end = new Date(endDate.value + 'T00:00:00');

        const difference = end - start;
        const days = difference / (1000 * 60 * 60 * 24);

        if (days < 1) {
            durationText.textContent = 'Minimal 1 hari';
            totalPrice.textContent = 'Rp 0';
            priceInfo.textContent = 'Tanggal selesai harus setelah tanggal mulai';
            return;
        }

        durationText.textContent = days + ' hari';

        const total = days * pricePerDay;

        totalPrice.textContent = 'Rp ' + total.toLocaleString('id-ID');
        priceInfo.textContent =
            days + ' hari × Rp ' + pricePerDay.toLocaleString('id-ID');
    }

    startDate.addEventListener('change', function () {
        endDate.min = startDate.value;

        if (endDate.value && endDate.value <= startDate.value) {
            endDate.value = '';
        }

        calculateBooking();
    });

    endDate.addEventListener('change', calculateBooking);

    document.getElementById('bookingForm').addEventListener('submit', function (event) {
        event.preventDefault();

        if (!startDate.value || !endDate.value || endDate.value <= startDate.value) {
            alert('Silakan pilih periode penyewaan minimal 1 hari.');
            return;
        }

        alert('Tampilan form booking sudah siap. Proses penyimpanan booking belum diaktifkan.');
    });

});
</script>
