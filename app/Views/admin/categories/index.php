<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kategori Menu</h1>
    <div class="d-flex align-items-center">
        <a href="<?= base_url('admin/categories/pdf') ?>" target="_blank" class="btn btn-outline-danger btn-sm shadow-sm mr-2">
            <i class="fas fa-file-pdf fa-sm mr-1"></i> Export PDF
        </a>
        <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Kategori
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $i => $cat): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="font-weight-bold"><?= esc($cat['name']) ?></td>
                            <td><code><?= esc($cat['slug']) ?></code></td>
                            <td><?= esc($cat['description'] ?? '-') ?></td>
                            <td>
                                <a href="<?= base_url('admin/categories/edit/' . $cat['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?= base_url('admin/categories/delete/' . $cat['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini? Semua menu di dalamnya akan terhapus.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>