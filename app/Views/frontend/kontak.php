<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5" style="background-color: var(--soft-gray);">
    <div class="container">
        <div class="small fw-bold text-uppercase text-muted mb-1">KUNJUNGI KAMI</div>
        <h1 class="fw-bold mb-2">Kontak & Lokasi Kedai</h1>
        <p class="text-secondary mb-0">Hubungi kami untuk reservasi meja, pesanan dalam jumlah besar, atau informasi outlet.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="kunjungan-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-clock text-danger me-2"></i>Jam Operasional</h5>
                    <p class="small text-secondary mb-1">Senin – Jumat: 10.00 – 22.00 WIB</p>
                    <p class="small text-secondary mb-0">Sabtu – Minggu: 10.00 – 23.00 WIB</p>
                </div>

                <div class="kunjungan-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt text-danger me-2"></i>Alamat Kedai</h5>
                    <p class="small text-secondary mb-0">Kedai Teras Nya'i – Tersedia untuk makan di tempat (dine-in), bawa pulang (takeaway), serta ShopeeFood, GoFood, dan GrabFood.</p>
                </div>

                <div class="kunjungan-card p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-telephone text-danger me-2"></i>Hubungi Langsung</h5>
                    <p class="small mb-2">WhatsApp: <a href="https://wa.me/628122228023" target="_blank" class="fw-semibold text-decoration-none" style="color: var(--magenta);">(+62) 081315458861</a></p>
                    <p class="small mb-0">Email: <a href="mailto:kedaiesterastnyai@gmail.com" class="text-decoration-none text-dark">kedaiesterastnyai@gmail.com</a></p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="kunjungan-card p-4 h-100">
                    <h5 class="fw-bold mb-3">Kirim Pesan atau Pertanyaan</h5>
                    <form action="https://wa.me/628122228023" method="get" target="_blank">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Anda</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Keperluan</label>
                            <select class="form-select">
                                <option>Reservasi Meja</option>
                                <option>Pesanan Takeaway</option>
                                <option>Catering / Acara</option>
                                <option>Kritik & Saran</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Pesan</label>
                            <textarea name="text" class="form-control" rows="4" placeholder="Tulis detail tanggal, jam, atau pertanyaan Anda..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-magenta px-4">Kirim via WhatsApp</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>