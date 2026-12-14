<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Tambah Kategori Baru</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('admin/categories/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama Kategori *</label>
                <input type="text" name="name" value="<?= old('name') ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= old('description') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('admin/categories') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>