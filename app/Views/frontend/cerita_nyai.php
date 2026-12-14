<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5" style="background-color: var(--soft-gray);">
    <div class="container">
        <div class="small fw-bold text-uppercase text-muted mb-1">TENTANG KAMI</div>
        <h1 class="fw-bold mb-2">Cerita Nya'i</h1>
        <p class="text-secondary mb-0">Perjalanan meracik keseimbangan rasa manis yang menenangkan dan pedas yang bikin rindu.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <img src="<?= base_url('assets/img/best-seller.jpg') ?>" alt="Cerita Teras Nya'i" class="img-fluid rounded-4 shadow-sm w-100" style="max-height: 400px; object-fit: cover;">
            </div>
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Berawal dari Teras Rumah & Resep Keluarga</h3>
                <p class="text-secondary" style="line-height: 1.75;">
                    <strong>Kedai Teras Nya'i</strong> lahir dari keinginan sederhana: menyajikan hidangan rumahan berkualitas dengan cita rasa yang jujur. Kami memadukan dua karakter favorit penikmat kuliner Indonesia—kesegaran <em>Es Teler</em> berkuah creamy yang manis pas, serta gurih-pedasnya <em>Ayam Goreng Bawang Putih</em> dan <em>Sambal Korek</em>.
                </p>
                <p class="text-secondary mb-4" style="line-height: 1.75;">
                    Setiap porsi diracik menggunakan bahan baku segar pilihan setiap hari agar setiap kunjungan Anda selalu terasa hangat, akrab, dan membuat ingin kembali.
                </p>
                <a href="<?= base_url('menu') ?>" class="btn btn-magenta">Jelajahi Menu Kami</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>