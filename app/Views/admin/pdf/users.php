<?= $this->extend('admin/pdf/layout') ?>

<?= $this->section('pdf_content') ?>
<?php
    $roleCounts = ['admin' => 0, 'karyawan' => 0, 'customer' => 0];
    foreach ($users ?? [] as $u) {
        $r = $u['role'] ?? 'customer';
        $roleCounts[$r] = ($roleCounts[$r] ?? 0) + 1;
    }
?>

<table class="data-table">
    <thead>
        <tr>
            <th width="35" class="text-center">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th width="90" class="text-center">Role</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($users)): ?>
            <tr>
                <td colspan="4" class="text-center">Tidak ada data pengguna.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($users as $i => $u): ?>
                <?php
                    $badgeClass = match ($u['role'] ?? 'customer') {
                        'admin'    => 'badge-danger',
                        'karyawan' => 'badge-warning',
                        default    => 'badge-secondary',
                    };
                ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="font-bold"><?= esc($u['name']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td class="text-center">
                        <span class="badge <?= $badgeClass ?>"><?= strtoupper(esc($u['role'] ?? 'customer')) ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="summary-box">
    <strong>Ringkasan:</strong>
    Total Pengguna: <strong><?= count($users ?? []) ?></strong> &bull;
    Admin: <strong><?= $roleCounts['admin'] ?></strong> &bull;
    Karyawan: <strong><?= $roleCounts['karyawan'] ?></strong> &bull;
    Customer: <strong><?= $roleCounts['customer'] ?></strong>
</div>
<?= $this->endSection() ?>
