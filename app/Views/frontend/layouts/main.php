<?php $uri = uri_string(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? "Kedai Teras Nya'i") ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --magenta: #D6006E;
            --magenta-dark: #B5005C;
            --footer-dark: #4A0026;
            --soft-gray: #F3F3F3;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1A1A1A;
            overflow-x: hidden;
        }

        .navbar-brand .brand-sub {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #222222;
            display: block;
            line-height: 1;
        }

        .navbar-brand .brand-main {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--magenta);
            line-height: 1.05;
        }

        .nav-link {
            color: #2B2B2B;
            font-weight: 500;
            font-size: 0.92rem;
            padding-bottom: 0.35rem !important;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--magenta) !important;
        }

        .nav-link.active {
            border-bottom: 2px solid var(--magenta);
        }

        .btn-magenta {
            background-color: var(--magenta);
            color: #FFFFFF;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            padding: 0.55rem 1.25rem;
        }

        .btn-magenta:hover {
            background-color: var(--magenta-dark);
            color: #FFFFFF;
        }

        .btn-outline-magenta {
            background-color: #FFFFFF;
            color: var(--magenta);
            border: 1.5px solid #E5A9C7;
            font-weight: 600;
            border-radius: 6px;
            padding: 0.5rem 1.2rem;
        }

        .btn-outline-magenta:hover {
            background-color: var(--magenta);
            border-color: var(--magenta);
            color: #FFFFFF;
        }

        .btn-mp-shopee {
            background-color: #EE4D2D;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
            border-radius: 5px;
            padding: 0.45rem 0.85rem;
            text-decoration: none;
        }

        .btn-mp-gofood {
            background-color: #00AA13;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
            border-radius: 5px;
            padding: 0.45rem 0.85rem;
            text-decoration: none;
        }

        .btn-mp-grabfood {
            background-color: #00B14F;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
            border-radius: 5px;
            padding: 0.45rem 0.85rem;
            text-decoration: none;
        }

        .btn-mp-shopee:hover,
        .btn-mp-gofood:hover,
        .btn-mp-grabfood:hover {
            color: #fff;
            opacity: 0.9;
        }

        .hero-banner {
            position: relative;
            min-height: 490px;
            background-image: url('<?= base_url('assets/img/hero-bg.jpg') ?>');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(18, 12, 15, 0.82) 0%, rgba(18, 12, 15, 0.52) 65%, rgba(18, 12, 15, 0.35) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-highlight {
            color: #FF2E93;
        }

        .section-kunjungan {
            background-color: var(--soft-gray);
        }

        .kunjungan-card {
            background-color: #fff;
            border: 1px solid #EAEAEA;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        }

        .cta-magenta {
            background-color: var(--magenta);
            color: #FFFFFF;
        }

        .site-footer {
            background-color: var(--footer-dark);
            color: #FFFFFF;
        }

        .footer-link {
            color: #F3E5EC;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .footer-link:hover {
            color: #FFFFFF;
            text-decoration: underline;
        }
        
        .menu-sold-out {
            filter: grayscale(100%);
            opacity: 0.72;
            transition: filter 0.25s ease, opacity 0.25s ease;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('/') ?>">
                <img width="299" height="156" src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Teras Nya'i" class="d-inline-block align-text-top me-2">
                <!-- <span class="brand-sub">KEDAI TERAS</span>
                <span class="brand-main">NYA'I</span> -->
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === '' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'menu' ? 'active' : '' ?>" href="<?= base_url('menu') ?>">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'kontak' ? 'active' : '' ?>" href="<?= base_url('kontak') ?>">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'penawaran' ? 'active' : '' ?>" href="<?= base_url('penawaran') ?>">Penawaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'catering' ? 'active' : '' ?>" href="<?= base_url('catering') ?>">Catering</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'cerita-nyai' ? 'active' : '' ?>" href="<?= base_url('cerita-nyai') ?>">Cerita Nya'i</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === 'crew-outlet' ? 'active' : '' ?>" href="<?= base_url('crew-outlet') ?>">Crew Outlet</a>
                    </li>
                </ul>

                <?php
                    $cartCount = array_sum(array_column(session()->get('cart') ?? [], 'qty'));
                    $userRole  = (string) session()->get('role');
                ?>
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <?php if (in_array($userRole, ['admin', 'karyawan'], true)): ?>
                            <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-sm btn-magenta">
                                Panel <?= ucfirst(esc($userRole)) ?>
                            </a>
                        <?php else: ?>
                            <span class="small fw-semibold text-dark">Halo, <?= esc(session()->get('name')) ?></span>
                        <?php endif; ?>

                        <form action="<?= base_url('logout') ?>" method="post" class="d-inline m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="text-dark fs-5 text-decoration-none" title="Login / Daftar">
                            <i class="bi bi-person"></i>
                        </a>
                    <?php endif; ?>

                    <a href="<?= base_url('cart') ?>" class="text-dark fs-5 position-relative text-decoration-none d-inline-flex align-items-center" title="Keranjang">
                        <i class="bi bi-cart3"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                                  style="background-color: var(--magenta); font-size: 0.65rem;">
                                <?= $cartCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show mb-0">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show mb-0">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

    <footer class="site-footer pt-5 pb-4">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-4">
                    <h5 class="fw-bold mb-3">Menu</h5>
                    <a href="<?= site_url('/') ?>" class="footer-link">Beranda</a>
                    <a href="<?= base_url('menu') ?>" class="footer-link">Menu</a>
                    <a href="<?= base_url('kontak') ?>" class="footer-link">Kontak</a>
                    <a href="<?= base_url('penawaran') ?>" class="footer-link">Penawaran</a>
                    <a href="<?= base_url('catering') ?>" class="footer-link">Catering</a>
                    <a href="<?= base_url('cerita-nyai') ?>" class="footer-link">Cerita Nya'i</a>
                    <a href="<?= base_url('crew-outlet') ?>" class="footer-link">Crew Outlet</a>
                </div>

                <div class="col-lg-4 col-md-4">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <a href="mailto:kedaiesterastnyai@gmail.com" class="footer-link">kedaiesterastnyai@gmail.com</a>
                    <a href="https://wa.me/628122228023" target="_blank" class="footer-link mb-4">(+62) 081315458861</a>

                    <h5 class="fw-bold mb-3">Media Sosial</h5>
                    <div class="d-flex gap-3 fs-5">
                        <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-tiktok"></i></a>
                        <a href="https://wa.me/628122228023" target="_blank" class="text-white"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-5 col-md-4">
                    <h5 class="fw-bold mb-3">Subscribe newsletter kami</h5>
                    <form action="<?= base_url('subscribe') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="emailSubscribe" class="form-label small fw-bold text-uppercase">Email *</label>
                            <input type="email" id="emailSubscribe" name="email" class="form-control py-2 rounded-1" placeholder="nama@email.com" required>
                        </div>
                        <button type="submit" class="btn btn-light fw-semibold w-100 py-2 rounded-1">Berlangganan</button>
                    </form>
                </div>
            </div>

            <div class="text-center small text-white-50 mt-5 pt-2">
                &copy; <?= date('Y') ?> Kedai Teras Nya'i. Semua hak cipta dilindungi undang-undang.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>