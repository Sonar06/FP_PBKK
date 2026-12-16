<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard</h1>
    <div class="d-flex align-items-center">
        <a href="<?= base_url('admin/dashboard/pdf') ?>" target="_blank" class="btn btn-sm btn-outline-danger shadow-sm mr-2">
            <i class="fas fa-file-pdf fa-sm mr-1"></i> Export PDF
        </a>
        <span class="badge badge-light border px-3 py-2 text-gray-700">
            Tahun <?= date('Y') ?> &bull; <?= (int) ($totalOrders ?? 0) ?> Pesanan
        </span>
    </div>
</div>

<!-- Kartu Ringkasan -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #D6006E !important;">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-nyai text-uppercase mb-1">Total Pendapatan</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    Rp <?= number_format((float) ($totalRevenue ?? 0), 0, ',', '.') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2" style="border-left: 4px solid #4e73df !important;">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Menu</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) ($totalProducts ?? 0) ?></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2" style="border-left: 4px solid #1cc88a !important;">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Kategori</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) ($totalCategories ?? 0) ?></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2" style="border-left: 4px solid #f6c23e !important;">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Pengguna</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) ($totalUsers ?? 0) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Keuangan / Penjualan -->
<div class="row">
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h6 id="areaChartTitle" class="m-0 font-weight-bold text-nyai">
                    Grafik Pendapatan Bulanan (Rp)
                </h6>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" id="btnModeRevenue" class="btn btn-nyai active">Pendapatan</button>
                    <button type="button" id="btnModeItems" class="btn btn-outline-secondary">Porsi Terjual</button>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 290px;">
                    <canvas id="nyaiAreaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-nyai">Ringkasan Data Sistem</h6>
            </div>
            <div class="card-body">
                <div style="height: 290px;">
                    <canvas id="nyaiDonutChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Peringatan Stok Menipis -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-nyai">Peringatan Stok Menipis / Habis (&le; 5 Porsi)</h6>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-nyai">Kelola Semua Stok</a>
    </div>
    <div class="card-body">
        <?php if (empty($lowStockProducts)): ?>
            <p class="text-muted mb-0">Semua stok menu dalam kondisi aman.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Menu</th>
                            <th width="140">Sisa Stok</th>
                            <th width="220">Update Cepat Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStockProducts as $item): ?>
                            <tr>
                                <td class="font-weight-bold"><?= esc($item['name']) ?></td>
                                <td>
                                    <span class="badge <?= (int) $item['stock'] === 0 ? 'badge-danger' : 'badge-warning text-dark' ?>">
                                        <?= (int) $item['stock'] ?> pcs
                                    </span>
                                </td>
                                <td>
                                    <form action="<?= base_url('admin/products/update-stock/' . $item['id']) ?>" method="post" class="form-inline">
                                        <?= csrf_field() ?>
                                        <input type="number" name="stock" value="<?= (int) $item['stock'] ?>" min="0" class="form-control form-control-sm mr-2" style="width: 85px;">
                                        <button type="submit" class="btn btn-sm btn-dark">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const revenueData = <?= json_encode(array_values($monthlyRevenue ?? array_fill(0, 12, 0))) ?>;
        const itemsData   = <?= json_encode(array_values($monthlyItems ?? array_fill(0, 12, 0))) ?>;

        let currentMode = 'revenue';
        let areaChart = null;

        const areaCtx = document.getElementById('nyaiAreaChart');
        const chartTitle = document.getElementById('areaChartTitle');
        const btnRevenue = document.getElementById('btnModeRevenue');
        const btnItems = document.getElementById('btnModeItems');

        function formatRupiah(val) {
            return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
        }

        function renderAreaChart(mode) {
            if (!areaCtx) return;

            const isRevenue = mode === 'revenue';
            const series = isRevenue ? revenueData : itemsData;
            const labelName = isRevenue ? 'Pendapatan (Rp)' : 'Porsi Terjual';

            if (chartTitle) {
                chartTitle.textContent = isRevenue
                    ? 'Grafik Pendapatan Bulanan (Rp)'
                    : 'Grafik Porsi Terjual Bulanan';
            }

            if (areaChart) {
                areaChart.destroy();
            }

            areaChart = new Chart(areaCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: labelName,
                        data: series,
                        borderColor: '#D6006E',
                        backgroundColor: 'rgba(214, 0, 110, 0.14)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#D6006E',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 1.5
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    animation: {
                        duration: 750
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    const v = ctx.parsed.y || 0;
                                    return isRevenue
                                        ? 'Pendapatan: ' + formatRupiah(v)
                                        : 'Terjual: ' + Number(v).toLocaleString('id-ID') + ' porsi';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    if (!isRevenue) return value;
                                    if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                    if (value >= 1000) return 'Rp ' + Math.round(value / 1000) + 'rb';
                                    return 'Rp ' + value;
                                }
                            }
                        }
                    }
                }
            });
        }

        renderAreaChart(currentMode);

        if (btnRevenue && btnItems) {
            btnRevenue.addEventListener('click', function () {
                currentMode = 'revenue';
                btnRevenue.classList.add('btn-nyai', 'active');
                btnRevenue.classList.remove('btn-outline-secondary');
                btnItems.classList.remove('btn-nyai', 'active');
                btnItems.classList.add('btn-outline-secondary');
                renderAreaChart(currentMode);
            });

            btnItems.addEventListener('click', function () {
                currentMode = 'items';
                btnItems.classList.add('btn-nyai', 'active');
                btnItems.classList.remove('btn-outline-secondary');
                btnRevenue.classList.remove('btn-nyai', 'active');
                btnRevenue.classList.add('btn-outline-secondary');
                renderAreaChart(currentMode);
            });
        }

        const donutCtx = document.getElementById('nyaiDonutChart');
        if (donutCtx) {
            new Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Menu', 'Kategori', 'User', 'Pesanan'],
                    datasets: [{
                        data: [
                            <?= (int) ($totalProducts ?? 0) ?>,
                            <?= (int) ($totalCategories ?? 0) ?>,
                            <?= (int) ($totalUsers ?? 0) ?>,
                            <?= (int) ($totalOrders ?? 0) ?>
                        ],
                        backgroundColor: ['#D6006E', '#1cc88a', '#f6c23e', '#4e73df'],
                        hoverOffset: 5
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    animation: {
                        duration: 750
                    },
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>