<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        .top-bar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .brand-text {
            color: #4f46e5;
            font-weight: 700;
        }
        .dash-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
        }
        .info-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<nav class="navbar top-bar px-3 px-md-4 py-3">
    <div class="container" style="max-width: 720px;">
        <span class="navbar-brand mb-0 h5 brand-text">CI3 Auth</span>
        <a href="<?= site_url('logout') ?>" class="btn btn-outline-danger btn-sm rounded-3 px-3">Logout</a>
    </div>
</nav>

<div class="container py-5" style="max-width: 720px;">
    <div class="card dash-card shadow-sm p-4 p-md-5">
        <span class="badge rounded-pill text-bg-light border mb-3 align-self-start" style="color: #4f46e5 !important;">
            Status: Aktif
        </span>
        <h3 class="fw-bold mb-2">Dashboard</h3>
        <p class="text-muted mb-4">Selamat datang kembali, <strong class="text-dark"><?= html_escape($this->session->userdata('user_name')) ?></strong>!</p>

        <div class="info-box p-3 mb-4">
            <div class="small text-muted">Email Terdaftar</div>
            <div class="fw-medium"><?= html_escape($this->session->userdata('user_email')) ?></div>
        </div>

        <div>
            <a href="<?= site_url('logout') ?>" class="btn btn-danger rounded-3 px-4">Logout</a>
        </div>
    </div>
</div>

</body>
</html>