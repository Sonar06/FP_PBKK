<?= $this->extend('admin/pdf/layout') ?>

<?= $this->section('pdf_content') ?>
<?php
    $totalStock     = 0;
    $availableCount = 0;
    $outCount       = 0;
    foreach ($products ?? [] as $item) {
        $stock = (int) ($item['stock'] ?? 0);
        $totalStock += $stock;
        if ((int) ($item['is_available'] ?? 0) && $stock > 0) {
            $availableCount++;
        } else {
            $outCount++;
        }
    }
?>

<table class="data-table">
    <thead>
        <tr>
            <th width="30" class="text-center">No</th>
            <th>Nama Menu</th>
            <th width="110">Kategori</th>
            <th width="95" class="text-right">Harga</th>
            <th width="65" class="text-center">Stok</th>
            <th width="75" class="text-center">Status</th>
            <th width="75" class="text-center">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="7" class="text-center">Tidak ada data produk / menu.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $i => $row): ?>
                <?php
                    $stock       = (int) ($row['stock'] ?? 0);
                    $isAvailable = (int) ($row['is_available'] ?? 0) && $stock > 0;
                ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="font-bold"><?= esc($row['name']) ?></td>
                    <td><?= esc($row['category_name'] ?? '-') ?></td>
                    <td class="text-right font-bold">
                        Rp <?= number_format((float) $row['price'], 0, ',', '.') ?>
                    </td>
                    <td class="text-center"><?= $stock ?></td>
                    <td class="text-center">
                        <?php if ($isAvailable): ?>
                            <span class="badge badge-success">Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Habis</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?= ! empty($row['is_featured']) ? '<span class="badge badge-info">Best Seller</span>' : '-' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="summary-box">
    <strong>Ringkasan:</strong>
    Total Menu: <strong><?= count($products ?? []) ?></strong> &bull;
    Tersedia: <strong><?= $availableCount ?></strong> &bull;
    Habis: <strong><?= $outCount ?></strong> &bull;
    Total Stok Keseluruhan: <strong><?= $totalStock ?></strong> porsi
</div>
<?= $this->endSection() ?>
