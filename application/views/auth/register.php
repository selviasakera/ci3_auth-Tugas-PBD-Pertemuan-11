<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e4e4e7 0%, #f4f4f5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: #27272a;
        }
        .auth-card {
            border: 1px solid #d4d4d8;
            border-radius: 16px;
            background: #ffffff;
        }
        .btn-maroon {
            background-color: #7f1d1d;
            border-color: #7f1d1d;
            color: #ffffff;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 10px;
        }
        .btn-maroon:hover {
            background-color: #651616;
            border-color: #651616;
            color: #ffffff;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
            border-color: #d4d4d8;
            background-color: #fafafa;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #7f1d1d;
            box-shadow: 0 0 0 0.2rem rgba(127, 29, 29, 0.15);
        }
        a {
            color: #7f1d1d;
            text-decoration: none;
            font-weight: 500;
        }
        a:hover {
            color: #5c1313;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container py-4" style="max-width: 440px;">
    <div class="card auth-card shadow-sm p-4 p-md-5">
        <h3 class="text-center fw-bold mb-1">Registrasi Akun</h3>
        <p class="text-center text-secondary small mb-4">Buat akun baru untuk mulai masuk</p>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success rounded-3">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger rounded-3">
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php echo validation_errors('<div class="alert alert-danger rounded-3">', '</div>'); ?>

        <?php echo form_open('register'); ?>

        <div class="mb-3">
            <label class="form-label small fw-medium">Nama</label>
            <input type="text" name="name" class="form-control" placeholder="Nama lengkap" value="<?= set_value('name') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label small fw-medium">Email</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="<?= set_value('email') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label small fw-medium">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
        </div>

        <div class="mb-4">
            <label class="form-label small fw-medium">Konfirmasi Password</label>
            <input type="password" name="passconf" class="form-control" placeholder="Ulangi password">
        </div>

        <button class="btn btn-maroon w-100">Daftar</button>

        <?php echo form_close(); ?>

        <p class="mt-4 mb-0 text-center small text-secondary">
            Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a>
        </p>
    </div>
</div>

</body>
</html>