<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<?php $isAdmin = session()->get('role') === 'admin'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Produk &amp; Stok</h1>
    <div class="d-flex align-items-center">
        <?php
            $pdfQuery = http_build_query(array_filter([
                'kategori' => $activeCategory ?? '',
                'q'        => $keyword ?? '',
            ]));
            $pdfUrl = base_url('admin/products/pdf') . ($pdfQuery ? '?' . $pdfQuery : '');
        ?>
        <a href="<?= $pdfUrl ?>" target="_blank" class="btn btn-sm btn-outline-danger shadow-sm mr-2">
            <i class="fas fa-file-pdf fa-sm mr-1"></i> Export PDF
        </a>
        <a href="<?= base_url('admin/products/create') ?>" class="btn btn-sm btn-nyai shadow-sm">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Menu
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form action="<?= base_url('admin/products') ?>" method="get" class="form-inline justify-content-between">
            <div class="mb-2 mb-sm-0">
                <select name="kategori" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories ?? [] as $cat): ?>
                        <option value="<?= esc($cat['slug']) ?>" <?= ($activeCategory ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group input-group-sm">
                <input type="text"
                       id="liveSearchProduct"
                       name="q"
                       value="<?= esc($keyword ?? '') ?>"
                       class="form-control"
                       placeholder="Ketik nama / kategori menu..."
                       autocomplete="off">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-nyai">
                        <i class="fas fa-search mr-1"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="productsTable" class="table table-bordered table-hover align-middle">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th width="85">Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th width="130">Harga</th>
                        <th width="155">Stok (Internal)</th>
                        <th width="110">Status</th>
                        <th width="135">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data produk / menu.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $i => $row): ?>
                            <?php
                                $imgSrc = (! empty($row['thumbnail']) && is_file(FCPATH . 'uploads/products/' . $row['thumbnail']))
                                    ? base_url('uploads/products/' . $row['thumbnail'])
                                    : base_url('assets/img/best-seller.jpg');
                                $stock  = (int) ($row['stock'] ?? 0);
                            ?>
                            <tr class="product-row"
                                data-search="<?= esc(strtolower($row['name'] . ' ' . ($row['category_name'] ?? ''))) ?>">
                                <td class="row-number"><?= $i + 1 ?></td>
                                <td>
                                    <img src="<?= $imgSrc ?>"
                                         alt="<?= esc($row['name']) ?>"
                                         class="rounded"
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="font-weight-bold text-gray-800"><?= esc($row['name']) ?></div>
                                    <?php if (! empty($row['is_featured'])): ?>
                                        <span class="badge badge-info mt-1">Best Seller</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($row['category_name'] ?? '-') ?></td>
                                <td class="font-weight-bold text-nyai">
                                    Rp <?= number_format((float) $row['price'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <form action="<?= base_url('admin/products/update-stock/' . $row['id']) ?>"
                                          method="post"
                                          class="form-inline">
                                        <?= csrf_field() ?>
                                        <input type="number"
                                               name="stock"
                                               value="<?= $stock ?>"
                                               min="0"
                                               class="form-control form-control-sm mr-1"
                                               style="width: 72px;">
                                        <button type="submit" class="btn btn-sm btn-outline-dark" title="Update Stok">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <?php if ((int) $row['is_available'] && $stock > 0): ?>
                                        <span class="badge badge-success">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= base_url('admin/products/edit/' . $row['id']) ?>"
                                           class="btn btn-sm btn-outline-primary mr-1"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <?php if ($isAdmin): ?>
                                            <form action="<?= base_url('admin/products/delete/' . $row['id']) ?>"
                                                  method="post"
                                                  class="d-inline m-0"
                                                  onsubmit="return confirm('Hapus menu <?= esc($row['name']) ?>?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr id="noProductLiveResult" class="d-none">
                            <td colspan="8" class="text-center text-muted py-4">
                                Menu yang cocok tidak ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('liveSearchProduct');
        const rows = document.querySelectorAll('#productsTable tbody tr.product-row');
        const noResultRow = document.getElementById('noProductLiveResult');

        if (!searchInput || rows.length === 0) {
            return;
        }

        function filterProducts() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(function (row) {
                const haystack = row.getAttribute('data-search') || '';
                const isMatch = haystack.includes(keyword);

                row.classList.toggle('d-none', !isMatch);

                if (isMatch) {
                    visibleCount++;
                    const numCell = row.querySelector('.row-number');
                    if (numCell) {
                        numCell.textContent = visibleCount;
                    }
                }
            });

            if (noResultRow) {
                noResultRow.classList.toggle('d-none', visibleCount > 0);
            }
        }

        searchInput.addEventListener('input', filterProducts);
    });
</script>

<?= $this->endSection() ?>