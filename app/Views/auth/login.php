<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F4F4;
        }
        .btn-magenta {
            background-color: #D6006E;
            color: #fff;
            font-weight: 600;
        }
        .btn-magenta:hover {
            background-color: #B0005A;
            color: #fff;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="text-center mb-4">
                        <a href="<?= site_url('beranda') ?>" class="text-decoration-none">
                            <small class="d-block fw-bold text-dark" style="letter-spacing: 0.12em; font-size: 0.65rem;">KEDAI TERAS</small>
                            <span class="fs-2 fw-extrabold" style="color: #D6006E;">NYA'I</span>
                        </a>
                        <p class="text-muted small mt-2 mb-0">Masuk ke akun Anda</p>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger small py-2"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success small py-2"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('login') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" value="<?= old('email') ?>" class="form-control" placeholder="admin@terasnyai.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-magenta w-100 py-2 mb-3">Masuk</button>
                    </form>

                    <div class="text-center small">
                        Belum punya akun? <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none" style="color: #D6006E;">Daftar di sini</a>
                        <div class="mt-2">
                            <a href="<?= site_url('beranda') ?>" class="text-muted text-decoration-none">&larr; Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>