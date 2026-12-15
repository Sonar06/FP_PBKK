<?php $uri = uri_string(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? "Admin - Kedai Teras Nya'i") ?></title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .bg-gradient-nyai {
            background-color: #D6006E;
            background-image: linear-gradient(180deg, #D6006E 10%, #7A003E 100%);
        }
        .text-nyai {
            color: #D6006E !important;
        }
        .btn-nyai {
            background-color: #D6006E;
            border-color: #D6006E;
            color: #fff;
        }
        .btn-nyai:hover {
            background-color: #B5005C;
            border-color: #B5005C;
            color: #fff;
        }
        .border-left-nyai {
            border-left: 0.25rem solid #D6006E !important;
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-nyai sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('admin/dashboard') ?>">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div class="sidebar-brand-text mx-2">Teras Nya'i</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item <?= str_contains($uri, 'admin/dashboard') || $uri === 'admin' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Operasional</div>

            <li class="nav-item <?= str_contains($uri, 'admin/products') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('admin/products') ?>">
                    <i class="fas fa-fw fa-boxes"></i>
                    <span>Produk &amp; Stok</span>
                </a>
            </li>

            <?php if (session()->get('role') === 'admin'): ?>
                <li class="nav-item <?= str_contains($uri, 'admin/categories') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/categories') ?>">
                        <i class="fas fa-fw fa-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>

                <hr class="sidebar-divider">

                <div class="sidebar-heading">Pengaturan Akses</div>

                <li class="nav-item <?= str_contains($uri, 'admin/users') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/users') ?>">
                        <i class="fas fa-fw fa-user-shield"></i>
                        <span>Pengguna &amp; Role</span>
                    </a>
                </li>
            <?php endif; ?>

            <hr class="sidebar-divider d-none d-md-block">

            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('beranda') ?>" target="_blank">
                    <i class="fas fa-fw fa-external-link-alt"></i>
                    <span>Lihat Website</span>
                </a>
            </li>
        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars text-nyai"></i>
                    </button>

                    <ul class="navbar-nav ml-auto align-items-center">
                        <li class="nav-item mr-3">
                            <span class="small text-gray-700 font-weight-bold">
                                <?= esc(session()->get('name') ?? 'Admin') ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="<?= base_url('logout') ?>" method="post" class="d-inline m-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-sign-out-alt fa-sm mr-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>

                <!-- Main Page Content -->
                <div class="container-fluid">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= esc(session()->getFlashdata('success')) ?>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= esc(session()->getFlashdata('error')) ?>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?= $this->renderSection('content') ?>
                </div>
            </div>

            <footer class="sticky-footer bg-white mt-4">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>&copy; <?= date('Y') ?> Kedai Teras Nya'i</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
</body>
</html>