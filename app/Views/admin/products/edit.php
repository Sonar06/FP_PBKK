<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Edit Menu</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('admin/products/update/' . $product['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Nama Menu *</label>
                    <input type="text" name="name" value="<?= old('name', $product['name']) ?>" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Kategori *</label>
                    <select name="category_id" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= old('category_id', $product['category_id']) == $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Harga (Rp) *</label>
                <input type="number" name="price" value="<?= old('price', (int) $product['price']) ?>" class="form-control" min="0" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Menu</label>
                <textarea name="description" class="form-control" rows="3"><?= old('description', $product['description']) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Ganti Foto Utama (Kosongkan jika tidak diubah)</label>
                    <input type="file" name="thumbnail" class="form-control-file" accept="image/*">
                    <?php if (! empty($product['thumbnail']) && is_file(FCPATH . 'uploads/products/' . $product['thumbnail'])): ?>
                        <div class="mt-2">
                            <img src="<?= base_url('uploads/products/' . $product['thumbnail']) ?>" class="rounded border" style="height: 90px;">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group col-md-6">
                    <label>Tambah Foto Galeri</label>
                    <input type="file" name="gallery[]" class="form-control-file" accept="image/*" multiple>
                </div>
            </div>

            <div class="form-group">
                <div class="custom-control custom-checkbox custom-control-inline">
                    <input type="checkbox" class="custom-control-input" id="isFeatured" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>>
                    <label class="custom-control-label" for="isFeatured">Tampilkan di Menu Terlaris (Beranda)</label>
                </div>
                <div class="custom-control custom-checkbox custom-control-inline">
                    <input type="checkbox" class="custom-control-input" id="isAvailable" name="is_available" value="1" <?= $product['is_available'] ? 'checked' : '' ?>>
                    <label class="custom-control-label" for="isAvailable">Menu Tersedia</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Perbarui Menu</button>
            <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary">Batal</a>
        </form>

        <?php if (! empty($images)): ?>
            <hr>
            <h6 class="font-weight-bold">Galeri Foto Tersimpan</h6>
            <div class="row">
                <?php foreach ($images as $img): ?>
                    <div class="col-md-2 col-4 mb-3 text-center">
                        <img src="<?= base_url('uploads/products/' . $img['image_path']) ?>" class="img-fluid rounded border mb-1" style="height: 80px; object-fit: cover;">
                        <form action="<?= base_url('admin/products/delete-image/' . $img['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-xs btn-outline-danger btn-sm py-0">Hapus</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>