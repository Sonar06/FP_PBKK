<?= $this->extend('admin/pdf/layout') ?>

<?= $this->section('pdf_content') ?>
<table class="data-table" style="margin-bottom: 14px;">
    <thead>
        <tr>
            <th>Total Pendapatan (<?= date('Y') ?>)</th>
            <th class="text-center">Total Pesanan</th>
            <th class="text-center">Total Menu</th>
            <th class="text-center">Total Kategori</th>
            <th class="text-center">Total Pengguna</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="font-bold">Rp <?= number_format((float) ($totalRevenue ?? 0), 0, ',', '.') ?></td>
            <td class="text-center font-bold"><?= (int) ($totalOrders ?? 0) ?></td>
            <td class="text-center font-bold"><?= (int) ($totalProducts ?? 0) ?></td>
            <td class="text-center font-bold"><?= (int) ($totalCategories ?? 0) ?></td>
            <td class="text-center font-bold"><?= (int) ($totalUsers ?? 0) ?></td>
        </tr>
    </tbody>
</table>

<?php
    $monthLabels   = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $revData       = array_values($monthlyRevenue ?? array_fill(0, 12, 0.0));
    $monthlySvgUri = \App\Libraries\PdfGenerator::buildAreaChartDataUri($monthLabels, $revData, 1);

    $selMonthName  = $selectedMonthName ?? date('F');
    $totalDays     = (int) ($daysInMonth ?? date('t'));
    $dayRevData    = $dailyRevenue ?? array_fill(1, $totalDays, 0.0);
    $dayLabels     = [];
    $dayValues     = [];
    for ($d = 1; $d <= $totalDays; $d++) {
        $dayLabels[] = str_pad((string) $d, 2, '0', STR_PAD_LEFT);
        $dayValues[] = (float) ($dayRevData[$d] ?? 0);
    }
    $dailySvgUri = \App\Libraries\PdfGenerator::buildAreaChartDataUri($dayLabels, $dayValues, 2);
?>

<div style="font-weight: bold; margin: 12px 0 4px 0; font-size: 11.5px;">
    Grafik Pendapatan Bulanan (Tahun <?= date('Y') ?>)
</div>
<div style="border: 1px solid #e3e6f0; padding: 6px; margin-bottom: 12px; background: #fff;">
    <img src="<?= $monthlySvgUri ?>" alt="Grafik Pendapatan Bulanan" style="width: 100%; height: auto;">
</div>

<div style="font-weight: bold; margin: 10px 0 4px 0; font-size: 11.5px;">
    Grafik Pendapatan Harian (<?= esc($selMonthName) ?> <?= date('Y') ?>)
</div>
<div style="border: 1px solid #e3e6f0; padding: 6px; margin-bottom: 14px; background: #fff;">
    <img src="<?= $dailySvgUri ?>" alt="Grafik Pendapatan Harian" style="width: 100%; height: auto;">
</div>

<div style="font-weight: bold; margin: 10px 0 4px 0; font-size: 11.5px;">
    Daftar Menu Stok Menipis / Habis (&le; 5 Porsi)
</div>

<table class="data-table">
    <thead>
        <tr>
            <th width="35" class="text-center">No</th>
            <th>Nama Menu</th>
            <th width="100" class="text-right">Harga</th>
            <th width="80" class="text-center">Sisa Stok</th>
            <th width="90" class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($lowStockProducts)): ?>
            <tr>
                <td colspan="5" class="text-center">Semua stok menu dalam kondisi aman.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($lowStockProducts as $i => $item): ?>
                <?php $stock = (int) ($item['stock'] ?? 0); ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="font-bold"><?= esc($item['name']) ?></td>
                    <td class="text-right">Rp <?= number_format((float) ($item['price'] ?? 0), 0, ',', '.') ?></td>
                    <td class="text-center font-bold"><?= $stock ?> pcs</td>
                    <td class="text-center">
                        <?php if ($stock === 0): ?>
                            <span class="badge badge-danger">Habis</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Menipis</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
