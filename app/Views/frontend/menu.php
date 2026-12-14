<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<section class="py-5" style="background-color: var(--soft-gray);">
    <div class="container">
        <div class="small fw-bold text-uppercase text-muted mb-1">DAFTAR MENU</div>
        <h1 class="fw-bold mb-2">Menu Kedai Teras Nya'i</h1>
        <p class="text-secondary mb-0">Pilih hidangan dan minuman segar favorit Anda.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Filter Kategori & Pencarian -->
        <div class="row g-3 align-items-center justify-content-between mb-4">
            <div class="col-md-auto">
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('menu') ?>"
                       class="btn btn-sm <?= empty($activeCategory) ? 'btn-magenta' : 'btn-outline-magenta' ?>">
                        Semua
                    </a>
                    <?php foreach ($categories ?? [] as $cat): ?>
                        <?php $isActive = ($activeCategory ?? '') === $cat['slug']; ?>
                        <a href="<?= base_url('menu?kategori=' . urlencode($cat['slug'])) ?>"
                           class="btn btn-sm <?= $isActive ? 'btn-magenta' : 'btn-outline-magenta' ?>">
                            <?= esc($cat['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-md-4">
                <form action="<?= base_url('menu') ?>" method="get" class="d-flex gap-2">
                    <?php if (! empty($activeCategory)): ?>
                        <input type="hidden" name="kategori" value="<?= esc($activeCategory) ?>">
                    <?php endif; ?>
                    <input type="text"
                           name="q"
                           value="<?= esc($keyword ?? '') ?>"
                           class="form-control form-control-sm"
                           placeholder="Cari menu...">
                    <button type="submit" class="btn btn-sm btn-dark px-3">Cari</button>
                </form>
            </div>
        </div>

        <!-- Daftar Produk / Menu -->
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <h5 class="fw-bold text-muted mb-2">Menu tidak ditemukan</h5>
                <p class="text-secondary small mb-3">Coba kata kunci atau kategori lain.</p>
                <a href="<?= base_url('menu') ?>" class="btn btn-sm btn-magenta">Reset Filter</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $item): ?>
                    <?php
                        $imgSrc = (! empty($item['thumbnail']) && is_file(FCPATH . 'uploads/products/' . $item['thumbnail']))
                            ? base_url('uploads/products/' . $item['thumbnail'])
                            : base_url('assets/img/best-seller.jpg');

                        $isSoldOut = ! (int) ($item['is_available'] ?? 1) || (int) ($item['stock'] ?? 0) <= 0;
                    ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden <?= $isSoldOut ? 'menu-sold-out' : '' ?>">
                            <img src="<?= $imgSrc ?>"
                                 class="card-img-top"
                                 alt="<?= esc($item['name']) ?>"
                                 style="height: 210px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-light text-dark border">
                                        <?= esc($item['category_name'] ?? 'Menu') ?>
                                    </span>
                                    <?php if (! empty($item['is_featured']) && ! $isSoldOut): ?>
                                        <span class="badge" style="background-color: var(--magenta);">Best Seller</span>
                                    <?php elseif ($isSoldOut): ?>
                                        <span class="badge bg-dark">Habis</span>
                                    <?php endif; ?>
                                </div>

                                <h5 class="card-title fw-bold mb-1"><?= esc($item['name']) ?></h5>

                                <?php if (! empty($item['description'])): ?>
                                    <p class="card-text text-secondary small mb-3">
                                        <?= esc($item['description']) ?>
                                    </p>
                                <?php else: ?>
                                    <div class="mb-3"></div>
                                <?php endif; ?>

                                <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="fw-bold fs-6" style="color: var(--magenta);">
                                        Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                                    </span>

                                    <?php if (! $isSoldOut): ?>
                                        <form action="<?= base_url('cart/add/' . (int) $item['id']) ?>" method="post" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit" class="btn btn-sm btn-magenta">
                                                <i class="bi bi-cart-plus me-1"></i> Pesan
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>
                                            Habis
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>