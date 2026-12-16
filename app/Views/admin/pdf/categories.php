<?= $this->extend('admin/pdf/layout') ?>

<?= $this->section('pdf_content') ?>
<table class="data-table">
    <thead>
        <tr>
            <th width="35" class="text-center">No</th>
            <th width="160">Nama Kategori</th>
            <th width="130">Slug</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($categories)): ?>
            <tr>
                <td colspan="4" class="text-center">Tidak ada data kategori menu.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($categories as $i => $cat): ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="font-bold"><?= esc($cat['name']) ?></td>
                    <td><?= esc($cat['slug']) ?></td>
                    <td><?= esc($cat['description'] ?: '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="summary-box">
    <strong>Ringkasan:</strong> Total Kategori Terdaftar: <strong><?= count($categories ?? []) ?></strong>
</div>
<?= $this->endSection() ?>
