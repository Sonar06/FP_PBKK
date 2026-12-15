<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5" style="background-color: var(--soft-gray);">
    <div class="container">
        <div class="small fw-bold text-uppercase text-muted mb-1">PROMO SPESIAL</div>
        <h1 class="fw-bold mb-2">Penawaran Teras Nya'i</h1>
        <p class="text-secondary mb-0">Nikmati paket hemat manis dan pedas untuk makan sendiri maupun rame-rame.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100 d-flex flex-column">
                    <span class="badge mb-3 align-self-start" style="background-color: var(--magenta);">PAKET HEMAT</span>
                    <h4 class="fw-bold">Combo Manis Pedas</h4>
                    <p class="small text-secondary flex-grow-1">1 Ayam Goreng Bawang Putih + Nasi + 1 Es Teler Signature dengan harga lebih hemat setiap hari kerja.</p>
                    <a href="<?= base_url('menu') ?>" class="btn btn-outline-magenta btn-sm mt-2">Lihat Menu</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100 d-flex flex-column">
                    <span class="badge bg-success mb-3 align-self-start">ONLINE DELIVERY</span>
                    <h4 class="fw-bold">Diskon Marketplace</h4>
                    <p class="small text-secondary flex-grow-1">Dapatkan potongan ongkir dan voucher khusus pemesanan melalui ShopeeFood, GoFood, dan GrabFood.</p>
                    <a href="<?= site_url('beranda') ?>" class="btn btn-outline-magenta btn-sm mt-2">Pesan Online</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kunjungan-card p-4 h-100 d-flex flex-column">
                    <span class="badge bg-dark mb-3 align-self-start">RAME-RAME</span>
                    <h4 class="fw-bold">Paket Nongkrong Ber-4</h4>
                    <p class="small text-secondary flex-grow-1">4 Porsi Olahan Ayam Pedas + 2 Camilan Pedas + 4 Minuman Segar Racikan untuk kumpul keluarga atau teman.</p>
                    <a href="https://wa.me/628122228023" target="_blank" class="btn btn-magenta btn-sm mt-2">Klaim via WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>