<?php
require_once BASE_PATH . '/models/Transaksi.php';
require_once BASE_PATH . '/models/Produk.php';

$transaksiModel = new Transaksi();
$produkModel    = new Produk();

$hariIni      = date('Y-m-d');
$laporanHari  = $transaksiModel->getLaporan($hariIni, $hariIni);
$laporanBulan = $transaksiModel->getLaporan(date('Y-m-01'), $hariIni);
$transaksiTerbaru = $transaksiModel->getList('', '', 5);
$stokMenipis  = $produkModel->getStokMenipis(10);
$grafikData   = $transaksiModel->getDataGrafik(7);

$pageTitle  = "Dashboard — " . APP_NAME;
$activePage = 'dashboard';
?>
<?php include VIEWS_PATH . '/layout/header.php'; ?>

<div class="row g-3 mb-4">
    <h5 class="fw-bold text-secondary mb-0">
        <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
    </h5>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-soft text-primary rounded-3 p-3">
                    <i class="bi bi-receipt fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Transaksi Hari Ini</div>
                    <div class="fw-bold fs-4">
                        <?= number_format($laporanHari['ringkasan']['total_transaksi'] ?? 0) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-soft text-success rounded-3 p-3">
                    <i class="bi bi-currency-dollar fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Pendapatan Hari Ini</div>
                    <div class="fw-bold fs-5">
                        <?= formatRupiah($laporanHari['ringkasan']['total_pendapatan'] ?? 0) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info-soft text-info rounded-3 p-3">
                    <i class="bi bi-calendar-month fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Pendapatan Bulan Ini</div>
                    <div class="fw-bold fs-5">
                        <?= formatRupiah($laporanBulan['ringkasan']['total_pendapatan'] ?? 0) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-soft text-warning rounded-3 p-3">
                    <i class="bi bi-exclamation-triangle fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Stok Menipis</div>
                    <div class="fw-bold fs-4"><?= count($stokMenipis) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>Grafik Penjualan 7 Hari Terakhir
                </h6>
            </div>
            <div class="card-body">
                <canvas id="grafikPenjualan" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru
                </h6>
                <a href="<?= APP_URL ?>/index.php?page=laporan" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($transaksiTerbaru)): ?>
                        <div class="text-muted text-center py-4 small">Belum ada transaksi</div>
                    <?php else: ?>
                        <?php foreach ($transaksiTerbaru as $trx): ?>
                            <a href="<?= APP_URL ?>/index.php?page=struk&id=<?= $trx['id'] ?>" 
                               class="list-group-item list-group-item-action px-3 py-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold small"><?= sanitize($trx['no_transaksi']) ?></div>
                                        <div class="text-muted" style="font-size:0.78rem">
                                            <?= sanitize($trx['kasir']) ?> &bull; 
                                            <?= formatTanggal($trx['created_at'], true) ?>
                                        </div>
                                    </div>
                                    <span class="badge bg-success-subtle text-success fw-semibold">
                                        <?= formatRupiah($trx['total_bayar']) ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($stokMenipis)): ?>
<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="card border-warning border-0 shadow-sm">
            <div class="card-header bg-warning bg-opacity-10 border-0">
                <h6 class="fw-bold mb-0 text-warning">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Produk dengan Stok Menipis (&le;10)
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th><th>Nama Produk</th>
                                <th>Stok</th><th>Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stokMenipis as $p): ?>
                            <tr>
                                <td><code><?= sanitize($p['kode_produk']) ?></code></td>
                                <td><?= sanitize($p['nama']) ?></td>
                                <td>
                                    <span class="badge bg-danger"><?= $p['stok'] ?></span>
                                </td>
                                <td><?= sanitize($p['satuan']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php
$extraJs = '<script>
const ctx = document.getElementById("grafikPenjualan");
new Chart(ctx, {
    type: "line",
    data: {
        labels: ' . json_encode($grafikData['labels']) . ',
        datasets: [{
            label: "Pendapatan (Rp)",
            data: ' . json_encode($grafikData['data']) . ',
            borderColor: "#0d6efd",
            backgroundColor: "rgba(13,110,253,0.08)",
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: "#0d6efd",
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => "Rp " + new Intl.NumberFormat("id-ID").format(v)
                }
            }
        }
    }
});
</script>';
?>

<?php include VIEWS_PATH . '/layout/footer.php'; ?>
