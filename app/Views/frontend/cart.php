<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $totalQty = 0;
    foreach ($cart ?? [] as $row) {
        $totalQty += (int) ($row['qty'] ?? 0);
    }
?>

<section class="py-5" style="background-color: var(--soft-gray);">
    <div class="container">
        <div class="small fw-bold text-uppercase text-muted mb-1">PESANAN ANDA</div>
        <h1 class="fw-bold mb-0">Keranjang Belanja</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($cart)): ?>
            <div class="text-center py-5">
                <h5 class="fw-bold text-muted mb-2">Keranjang masih kosong</h5>
                <p class="text-secondary small mb-4">Yuk pilih menu favoritmu terlebih dahulu.</p>
                <a href="<?= base_url('menu') ?>" class="btn btn-magenta">Lihat Menu</a>
            </div>
        <?php else: ?>
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">
                        <form action="<?= base_url('cart/update') ?>" method="post" id="cartUpdateForm">
                            <?= csrf_field() ?>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr class="text-secondary small border-bottom">
                                            <th>Menu</th>
                                            <th class="text-nowrap">Harga</th>
                                            <th style="width: 110px;">Jumlah</th>
                                            <th class="text-nowrap">Subtotal</th>
                                            <th style="width: 48px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart as $item): ?>
                                            <?php
                                                $imgSrc = (! empty($item['thumbnail']) && is_file(FCPATH . 'uploads/products/' . $item['thumbnail']))
                                                    ? base_url('uploads/products/' . $item['thumbnail'])
                                                    : base_url('assets/img/best-seller.jpg');
                                                $subtotal = (float) $item['price'] * (int) $item['qty'];
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="<?= $imgSrc ?>"
                                                             alt="<?= esc($item['name']) ?>"
                                                             class="rounded-3 flex-shrink-0"
                                                             style="width: 58px; height: 58px; object-fit: cover;">
                                                        <span class="fw-semibold"><?= esc($item['name']) ?></span>
                                                    </div>
                                                </td>
                                                <td class="text-nowrap">
                                                    Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                                                </td>
                                                <td>
                                                    <input type="number"
                                                           name="qty[<?= (int) $item['id'] ?>]"
                                                           value="<?= (int) $item['qty'] ?>"
                                                           min="0"
                                                           class="form-control form-control-sm text-center"
                                                           style="width: 72px;">
                                                </td>
                                                <td class="fw-semibold text-nowrap">
                                                    Rp <?= number_format($subtotal, 0, ',', '.') ?>
                                                </td>
                                                <td class="text-end">
                                                    <button type="submit"
                                                            formaction="<?= base_url('cart/remove/' . (int) $item['id']) ?>"
                                                            formmethod="post"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Hapus Item">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top">
                                <a href="<?= base_url('menu') ?>" class="btn btn-outline-magenta btn-sm">
                                    &larr; Tambah Menu Lain
                                </a>

                                <div class="d-flex flex-wrap gap-2">
                                    <button type="submit"
                                            formaction="<?= base_url('cart/clear') ?>"
                                            formmethod="post"
                                            class="btn btn-outline-secondary btn-sm">
                                        Kosongkan
                                    </button>
                                    <button type="submit" class="btn btn-dark btn-sm px-3">
                                        Update Jumlah
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>

                        <div class="d-flex justify-content-between text-secondary small mb-2">
                            <span>Total Item</span>
                            <span><?= $totalQty ?> porsi</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2 mb-4 border-top">
                            <span class="fw-semibold">Total Pembayaran</span>
                            <span class="fw-bold fs-5" style="color: var(--magenta);">
                                Rp <?= number_format((float) ($total ?? 0), 0, ',', '.') ?>
                            </span>
                        </div>

                        <form action="<?= base_url('cart/checkout-wa') ?>" method="post" class="m-0" target="_blank">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-magenta w-100 py-2">
                                <i class="bi bi-whatsapp me-1"></i> Kirim Pesanan ke WhatsApp
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>