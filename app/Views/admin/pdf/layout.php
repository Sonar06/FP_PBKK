<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($reportTitle ?? "Laporan - Kedai Teras Nya'i") ?></title>
    <style>
        @page {
            margin: 18mm 14mm 18mm 14mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #222;
            line-height: 1.45;
        }
        .header {
            border-bottom: 2.5px solid #D6006E;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-name {
            font-size: 18px;
            font-weight: bold;
            color: #D6006E;
            margin: 0;
        }
        .brand-sub {
            font-size: 10px;
            color: #666;
            margin: 2px 0 0 0;
        }
        .report-meta {
            text-align: right;
            font-size: 9.5px;
            color: #555;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #111;
            margin: 0 0 4px 0;
        }
        .filter-info {
            font-size: 9.5px;
            color: #555;
            margin-bottom: 10px;
            background: #fdf2f8;
            border-left: 3px solid #D6006E;
            padding: 5px 8px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.data-table th {
            background-color: #D6006E;
            color: #fff;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #b5005c;
            font-size: 10px;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8.5px;
            font-weight: bold;
            border-radius: 3px;
        }
        .badge-success { background-color: #d4edda; color: #155724; }
        .badge-secondary { background-color: #e2e3e5; color: #383d41; }
        .badge-danger { background-color: #f8d7da; color: #721c24; }
        .badge-warning { background-color: #fff3cd; color: #856404; }
        .badge-info { background-color: #d1ecf1; color: #0c5460; }
        .summary-box {
            margin-top: 12px;
            padding: 8px 10px;
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            font-size: 10px;
        }
        .footer {
            margin-top: 18px;
            font-size: 9px;
            color: #777;
            text-align: right;
        }
    </style>
</head>
<body>
    <?php
        $logoPath = FCPATH . 'assets/img/logo.png';
        $logoSrc  = is_file($logoPath)
            ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoPath))
            : '';
    ?>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <?php if ($logoSrc !== ''): ?>
                        <img src="<?= $logoSrc ?>" alt="Teras Nya'i" style="height: 44px; width: auto;">
                    <?php else: ?>
                        <p class="brand-name">Kedai Teras Nya'i</p>
                    <?php endif; ?>
                    <p class="brand-sub">Panel Administrasi &amp; Operasional</p>
                </td>
                <td class="report-meta">
                    <div><strong>Dicetak:</strong> <?= esc($printedAt ?? date('d/m/Y H:i')) ?></div>
                    <div><strong>Oleh:</strong> <?= esc($printedBy ?? 'Admin') ?></div>
                </td>
            </tr>
        </table>
    </div>

    <div class="report-title"><?= esc($reportTitle ?? 'Laporan Data') ?></div>

    <?php if (! empty($filterSummary)): ?>
        <div class="filter-info"><?= esc($filterSummary) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('pdf_content') ?>

    <div class="footer">
        &copy; <?= date('Y') ?> Kedai Teras Nya'i &mdash; Dokumen ini digenerate otomatis oleh sistem.
    </div>
</body>
</html>
