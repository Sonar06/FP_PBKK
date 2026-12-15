<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-banner text-white">
    <div class="container hero-content py-5">
        <div class="col-lg-8">
            <div class="small fw-bold text-uppercase mb-2" style="letter-spacing: 0.08em;">
                SELAMAT DATANG DI KEDAI TERAS NYA'I
            </div>

            <h1 class="display-4 fw-bold mb-3">
                Betah Manisnya, <span class="hero-highlight">Nagih Pedasnya!</span>
            </h1>

            <p class="lead fs-6 text-white mb-4" style="max-width: 620px;">
                Nikmati kesegaran Es Teler kekinian, aneka camilan pedas dan Ayam Goreng Bawang Putih favorit keluarga dengan resep autentik dan bahan berkualitas.
            </p>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="<?= base_url('menu') ?>" class="btn btn-magenta me-2">Lihat Menu</a>
                <span class="small text-white me-1">Atau pesan via marketplace</span>
                <a href="#" class="btn-mp-shopee">ShopeeFood</a>
                <a href="#" class="btn-mp-gofood">GoFood</a>
                <a href="#" class="btn-mp-grabfood">GrabFood</a>
            </div>
        </div>
    </div>
</section>

<!-- Menu Terlaris -->
<section id="menu-terlaris" class="py-5 my-3">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.06em;">
                    MENU TERLARIS YANG WAJIB KAMU COBA
                </div>

                <h2 class="fw-bold mb-4" style="font-size: 2.1rem; line-height: 1.2;">
                    Dari yang manis bikin adem, sampai yang pedas bikin ketagihan.
                </h2>

                <div class="mb-4" style="font-size: 0.95rem; line-height: 1.65;">
                    <p class="mb-3">
                        <strong>Es Teler Signature / Sultan</strong> – Kombinasi buah segar, alpukat pulen, dan kuah racikan khas Nya'i.
                    </p>
                    <p class="mb-3">
                        <strong>Olahan Ayam Pedas Gurih</strong> – Dari rasa gurih-wangi Ayam Bawang Putih sampai Ayam Basah juicy berpadu Sambal Korek—sekali coba pasti nagih!
                    </p>
                    <p class="mb-0">
                        <strong>Minuman Segar Racikan</strong> – Kesegaran pas untuk menemani aktivitas harianmu.
                    </p>
                </div>

                <a href="<?= base_url('menu') ?>" class="btn btn-outline-magenta">Lihat Menu</a>
            </div>

            <div class="col-lg-6">
                <div class="rounded-2 overflow-hidden shadow-sm">
                    <img src="<?= base_url('assets/img/best-seller.jpg') ?>"
                         alt="Menu Terlaris Teras Nya'i"
                         class="img-fluid w-100"
                         style="max-height: 430px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kunjungan -->
<section id="kunjungan" class="section-kunjungan py-5">
    <div class="container py-2">
        <div class="small fw-bold text-uppercase text-muted mb-1" style="letter-spacing: 0.06em;">
            KUNJUNGAN
        </div>
        <h2 class="fw-bold mb-2" style="font-size: 2rem;">Jam buka dan lokasi</h2>
        <p class="text-secondary mb-4">Cek jam operasional dan petunjuk lokasi sebelum Anda berangkat.</p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100">
                    <h4 class="fw-bold mb-3">Jam operasional</h4>
                    <p class="text-secondary small mb-0" style="line-height: 1.6;">
                        Jam buka kedai ditampilkan di halaman ini. Pastikan memeriksa jadwal terbaru sebelum datang.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100">
                    <h4 class="fw-bold mb-3">Lokasi kedai</h4>
                    <p class="text-secondary small mb-0" style="line-height: 1.6;">
                        Alamat lengkap dan petunjuk arah tersedia pada halaman kontak kedai.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100">
                    <h4 class="fw-bold mb-3">Kontak kunjungan</h4>
                    <p class="text-secondary small mb-0" style="line-height: 1.6;">
                        Hubungi kami untuk menanyakan ketersediaan meja atau pesanan bawa pulang.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-magenta py-5 text-center">
    <div class="container py-2">
        <h2 class="fw-bold mb-2" style="font-size: 2rem;">Pesan bawa pulang atau reservasi meja</h2>
        <p class="mb-4 small text-white">Pilih pesan antar atau reservasi meja sebelum Anda datang ke kedai.</p>
        <a href="https://wa.me/628122228023" target="_blank" class="btn btn-light fw-bold px-4 py-2 rounded-1 text-dark">
            Pesan Antar
        </a>
    </div>
</section>

<?= $this->endSection() ?>