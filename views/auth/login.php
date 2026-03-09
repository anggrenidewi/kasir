<?php
startSession();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &mdash; <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-login d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 col-sm-8">

            <div class="text-center mb-4">
                <div class="login-icon mb-3">
                    <i class="bi bi-shop-window display-3 text-primary"></i>
                </div>
                <h4 class="fw-bold text-primary"><?= APP_NAME ?></h4>
                <p class="text-muted small">Masuk untuk melanjutkan</p>
            </div>

            <?= getFlash() ?>

            <div class="card shadow border-0 rounded-3">
                <div class="card-body p-4">
                    <form method="POST" action="<?= APP_URL ?>/index.php?action=login" autocomplete="off">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-person text-primary"></i>
                                </span>
                                <input type="text" name="username" class="form-control" 
                                       placeholder="Masukkan username" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock text-primary"></i>
                                </span>
                                <input type="password" name="password" id="inputPassword" 
                                       class="form-control" placeholder="Masukkan password" required>
                                <button type="button" class="btn btn-outline-secondary" 
                                        onclick="togglePassword()">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>

                    </form>
                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                Default: <code>admin</code> / <code>password</code>
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const input = document.getElementById('inputPassword');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
