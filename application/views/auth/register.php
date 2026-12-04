<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: #1e293b;
        }
        .auth-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
        }
        .btn-accent {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 10px;
        }
        .btn-accent:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: #fff;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
            border-color: #cbd5e1;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
        }
        a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container py-4" style="max-width: 440px;">
    <div class="card auth-card shadow-sm p-4 p-md-5">
        <h3 class="text-center fw-bold mb-1">Registrasi Akun</h3>
        <p class="text-center text-muted small mb-4">Buat akun baru untuk mulai masuk</p>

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

        <button class="btn btn-accent w-100">Daftar</button>

        <?php echo form_close(); ?>

        <p class="mt-4 mb-0 text-center small text-muted">
            Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a>
        </p>
    </div>
</div>

</body>
</html>