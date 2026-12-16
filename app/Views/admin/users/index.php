<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Manajemen Pengguna &amp; Role</h1>
    <?php
        $userPdfQuery = http_build_query(array_filter([
            'role' => $activeRole ?? '',
            'q'    => $keyword ?? '',
        ]));
        $userPdfUrl = base_url('admin/users/pdf') . ($userPdfQuery ? '?' . $userPdfQuery : '');
    ?>
    <a href="<?= $userPdfUrl ?>" target="_blank" class="btn btn-sm btn-outline-danger shadow-sm">
        <i class="fas fa-file-pdf fa-sm mr-1"></i> Export PDF
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form id="userSearchForm" action="<?= base_url('admin/users') ?>" method="get" class="form-inline justify-content-between">
            <div class="mb-2 mb-sm-0">
                <select name="role" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    <option value="admin" <?= ($activeRole ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="karyawan" <?= ($activeRole ?? '') === 'karyawan' ? 'selected' : '' ?>>Karyawan</option>
                    <option value="customer" <?= ($activeRole ?? '') === 'customer' ? 'selected' : '' ?>>Customer</option>
                </select>
            </div>

            <div class="input-group input-group-sm">
                <input type="text"
                       id="liveSearchUser"
                       name="q"
                       value="<?= esc($keyword ?? '') ?>"
                       class="form-control"
                       placeholder="Ketik nama / email..."
                       autocomplete="off">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-nyai">
                        <i class="fas fa-search mr-1"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="usersTable" class="table table-bordered table-hover align-middle">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="130">Status Saat Ini</th>
                        <th width="250">Ubah Status / Role</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data pengguna.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $i => $u): ?>
                            <?php
                                $badgeClass = match ($u['role']) {
                                    'admin'    => 'badge-danger',
                                    'karyawan' => 'badge-warning text-dark',
                                    default    => 'badge-secondary',
                                };
                            ?>
                            <tr class="user-row"
                                data-search="<?= esc(strtolower($u['name'] . ' ' . $u['email'] . ' ' . $u['role'])) ?>">
                                <td class="row-number"><?= $i + 1 ?></td>
                                <td class="font-weight-bold"><?= esc($u['name']) ?></td>
                                <td><?= esc($u['email']) ?></td>
                                <td>
                                    <span class="badge <?= $badgeClass ?> px-2 py-1 text-uppercase">
                                        <?= esc($u['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="<?= base_url('admin/users/update-role/' . $u['id']) ?>"
                                          method="post"
                                          class="form-inline">
                                        <?= csrf_field() ?>
                                        <select name="role" class="form-control form-control-sm mr-2">
                                            <option value="customer" <?= $u['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                            <option value="karyawan" <?= $u['role'] === 'karyawan' ? 'selected' : '' ?>>Karyawan</option>
                                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-nyai">Simpan</button>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                        <form action="<?= base_url('admin/users/delete/' . $u['id']) ?>"
                                              method="post"
                                              onsubmit="return confirm('Hapus akun <?= esc($u['name']) ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="small text-muted">Akun Anda</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr id="noLiveResultRow" class="d-none">
                            <td colspan="6" class="text-center text-muted py-4">
                                Pengguna yang cocok tidak ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('liveSearchUser');
        const rows = document.querySelectorAll('#usersTable tbody tr.user-row');
        const noResultRow = document.getElementById('noLiveResultRow');

        if (!searchInput || rows.length === 0) {
            return;
        }

        function filterUsers() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(function (row) {
                const haystack = row.getAttribute('data-search') || '';
                const isMatch = haystack.includes(keyword);

                row.classList.toggle('d-none', !isMatch);

                if (isMatch) {
                    visibleCount++;
                    const numCell = row.querySelector('.row-number');
                    if (numCell) {
                        numCell.textContent = visibleCount;
                    }
                }
            });

            if (noResultRow) {
                noResultRow.classList.toggle('d-none', visibleCount > 0);
            }
        }

        searchInput.addEventListener('input', filterUsers);
    });
</script>

<?= $this->endSection() ?>