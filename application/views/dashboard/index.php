<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e4e4e7 0%, #f4f4f5 100%);
            min-height: 100vh;
            color: #27272a;
        }
        .top-bar {
            background-color: #ffffff;
            border-bottom: 1px solid #d4d4d8;
        }
        .brand-text {
            color: #7f1d1d;
            font-weight: 700;
        }
        .dash-card {
            border: 1px solid #d4d4d8;
            border-radius: 16px;
            background: #ffffff;
        }
        .badge-maroon {
            background-color: #fef2f2;
            color: #7f1d1d;
            border: 1px solid #fecaca;
        }
        .info-box {
            background-color: #f4f4f5;
            border: 1px solid #e4e4e7;
            border-radius: 12px;
        }
        .btn-maroon {
            background-color: #7f1d1d;
            border-color: #7f1d1d;
            color: #ffffff;
            font-weight: 500;
            border-radius: 10px;
        }
        .btn-maroon:hover {
            background-color: #651616;
            border-color: #651616;
            color: #ffffff;
        }
    </style>
</head>
<body>

<nav class="navbar top-bar px-3 px-md-4 py-3">
    <div class="container" style="max-width: 720px;">
        <span class="navbar-brand mb-0 h5 brand-text">CI3 Auth</span>
        <a href="<?= site_url('logout') ?>" class="btn btn-outline-secondary btn-sm rounded-3 px-3">Logout</a>
    </div>
</nav>

<div class="container py-5" style="max-width: 720px;">
    <div class="card dash-card shadow-sm p-4 p-md-5">
        <span class="badge rounded-pill badge-maroon mb-3 align-self-start px-3 py-2">
            Status: Aktif
        </span>
        <h3 class="fw-bold mb-2">Dashboard</h3>
        <p class="text-secondary mb-4">Selamat datang kembali, <strong class="text-dark"><?= html_escape($this->session->userdata('user_name')) ?></strong>!</p>

        <div class="info-box p-3 mb-4">
            <div class="small text-secondary">Email Terdaftar</div>
            <div class="fw-medium"><?= html_escape($this->session->userdata('user_email')) ?></div>
        </div>

        <div>
            <a href="<?= site_url('logout') ?>" class="btn btn-maroon px-4 py-2">Logout</a>
        </div>
    </div>
</div>

</body>
</html>