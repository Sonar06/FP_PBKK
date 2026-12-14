<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5" style="background-color: var(--soft-gray);">
    <div class="container">
        <div class="small fw-bold text-uppercase text-muted mb-1">LAYANAN ACARA</div>
        <h1 class="fw-bold mb-2">Catering Kedai Teras Nya'i</h1>
        <p class="text-secondary mb-0">Hadirkan kesegaran Es Teler Sultan dan kelezatan Ayam Bawang Putih di acara spesial Anda.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100">
                    <h5 class="fw-bold mb-2">Paket Nasi Box</h5>
                    <p class="small text-secondary mb-0">Pilihan Ayam Goreng Bawang Putih atau Ayam Sambal Korek lengkap dengan nasi hangat, lalapan, dan sambal terpisah. Minimal 20 box.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100">
                    <h5 class="fw-bold mb-2">Es Teler Booth / Cup</h5>
                    <p class="small text-secondary mb-0">Sajian Es Teler Signature dalam kemasan cup praktis maupun prasmanan untuk pernikahan, ulang tahun, dan acara kantor.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100">
                    <h5 class="fw-bold mb-2">Snack & Coffee Break</h5>
                    <p class="small text-secondary mb-0">Aneka camilan gurih-pedas dan minuman racikan segar untuk rapat atau seminar.</p>
                </div>
            </div>
        </div>

        <div class="cta-magenta rounded-4 p-4 p-md-5 text-center">
            <h3 class="fw-bold mb-2">Konsultasi Paket Catering</h3>
            <p class="small mb-4">Pemesanan catering disarankan minimal H-2 sebelum acara berlangsung.</p>
            <a href="https://wa.me/628122228023?text=Halo%20Teras%20Nya'i,%20saya%20ingin%20tanya%20paket%20catering" target="_blank" class="btn btn-light fw-bold px-4">
                Hubungi Tim Catering
            </a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>