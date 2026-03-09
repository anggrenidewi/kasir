<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? APP_NAME ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= APP_URL ?>/index.php?page=dashboard">
            <i class="bi bi-shop-window me-2"></i><?= APP_NAME ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage??'')=='dashboard'?'active':'' ?>" 
                       href="<?= APP_URL ?>/index.php?page=dashboard">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage??'')=='kasir'?'active':'' ?>" 
                       href="<?= APP_URL ?>/index.php?page=kasir">
                        <i class="bi bi-cash-register me-1"></i>Kasir
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage??'')=='produk'?'active':'' ?>" 
                       href="<?= APP_URL ?>/index.php?page=produk">
                        <i class="bi bi-box-seam me-1"></i>Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage??'')=='laporan'?'active':'' ?>" 
                       href="<?= APP_URL ?>/index.php?page=laporan">
                        <i class="bi bi-bar-chart-line me-1"></i>Laporan
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= sanitize(getLoggedUser()['nama_lengkap'] ?? '') ?>
                        <span class="badge bg-light text-primary ms-1">
                            <?= strtoupper(getLoggedUser()['role'] ?? '') ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item text-danger" 
                               href="<?= APP_URL ?>/index.php?action=logout">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid py-4 px-4">
    <?= getFlash() ?>
