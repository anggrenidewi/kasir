</div>
<footer class="footer bg-light border-top mt-auto py-3">
    <div class="container-fluid text-center text-muted small">
        &copy; <?= date('Y') ?> <?= APP_NAME ?> v<?= APP_VERSION ?> &mdash; 
        Sistem Kasir Berbasis Website
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>

<?php if (isset($extraJs)) echo $extraJs; ?>
</body>
</html>
