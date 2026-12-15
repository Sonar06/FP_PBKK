<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Register') ?></title>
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
<body class="d-flex align-items-center min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="text-center mb-4">
                        <a href="<?= site_url('beranda') ?>" class="text-decoration-none">
                            <small class="d-block fw-bold text-dark" style="letter-spacing: 0.12em; font-size: 0.65rem;">KEDAI TERAS</small>
                            <span class="fs-2 fw-extrabold" style="color: #D6006E;">NYA'I</span>
                        </a>
                        <p class="text-muted small mt-2 mb-0">Buat akun pelanggan baru</p>
                    </div>

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger small py-2">
                            <ul class="mb-0 ps-3">
                                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('register') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" value="<?= old('name') ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" value="<?= old('email') ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirm" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-magenta w-100 py-2 mb-3">Daftar Sekarang</button>
                    </form>

                    <div class="text-center small">
                        Sudah punya akun? <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none" style="color: #D6006E;">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>