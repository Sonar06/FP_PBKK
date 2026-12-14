<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Tambah Menu Baru</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('admin/products/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Nama Menu *</label>
                    <input type="text" name="name" value="<?= old('name') ?>" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Kategori *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Harga (Rp) *</label>
                <input type="number" name="price" value="<?= old('price') ?>" class="form-control" min="0" required>
            </div>

            <div class="form-group">
                <label for="stock" class="font-weight-bold">Stok Tersedia (Khusus Internal)</label>
                <input type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    value="<?= old('stock', $product['stock'] ?? 0) ?>"
                    class="form-control"
                    required>
                <small class="form-text text-muted">Jumlah stok hanya terlihat oleh Admin dan Karyawan.</small>
            </div>

            <div class="form-group">
                <label>Deskripsi Menu</label>
                <textarea name="description" class="form-control" rows="3"><?= old('description') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Foto Utama Menu (Thumbnail) *</label>
                    <input type="file" name="thumbnail" class="form-control-file" accept="image/*" required>
                    <small class="text-muted">Format JPG/PNG/WebP, maks. 3MB.</small>
                </div>
                <div class="form-group col-md-6">
                    <label>Foto Galeri Tambahan (Opsional, bisa pilih banyak)</label>
                    <input type="file" name="gallery[]" class="form-control-file" accept="image/*" multiple>
                </div>
            </div>

            <div class="form-group">
                <div class="custom-control custom-checkbox custom-control-inline">
                    <input type="checkbox" class="custom-control-input" id="isFeatured" name="is_featured" value="1">
                    <label class="custom-control-label" for="isFeatured">Tampilkan di Menu Terlaris (Beranda)</label>
                </div>
                <div class="custom-control custom-checkbox custom-control-inline">
                    <input type="checkbox" class="custom-control-input" id="isAvailable" name="is_available" value="1" checked>
                    <label class="custom-control-label" for="isAvailable">Menu Tersedia</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Menu</button>
            <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>