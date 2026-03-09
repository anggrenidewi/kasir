<?php
$pageTitle  = "Laporan Penjualan — " . APP_NAME;
$activePage = 'laporan';
?>
<?php include VIEWS_PATH . '/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-secondary mb-0">
        <i class="bi bi-bar-chart-line me-2 text-primary"></i>Laporan Penjualan
    </h5>
    <button class="btn btn-outline-primary" onclick="window.print()">
        <i class="bi bi-printer me-1"></i>Cetak Laporan
    </button>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-2">
        <form method="GET" action="<?= APP_URL ?>/index.php" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="laporan">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" 
                       value="<?= sanitize($dari) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" 
                       value="<?= sanitize($sampai) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= APP_URL ?>/index.php?page=laporan" class="btn btn-outline-secondary btn-sm w-100">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="text-muted small">Total Transaksi</div>
                <div class="fw-bold fs-2 text-primary">
                    <?= number_format($ringkasan['total_transaksi'] ?? 0) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="text-muted small">Total Pendapatan</div>
                <div class="fw-bold fs-4 text-success">
                    <?= formatRupiah($ringkasan['total_pendapatan'] ?? 0) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="text-muted small">Rata-rata per Transaksi</div>
                <div class="fw-bold fs-4 text-info">
                    <?= formatRupiah($ringkasan['rata_rata_transaksi'] ?? 0) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-trophy me-2 text-warning"></i>5 Produk Terlaris
                </h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($terlaris)): ?>
                    <div class="text-muted text-center py-4 small">Belum ada data</div>
                <?php else: ?>
                    <?php foreach ($terlaris as $i => $p): ?>
                    <div class="d-flex align-items-center px-3 py-2 border-bottom">
                        <span class="badge bg-primary me-3 rounded-circle" style="width:28px;height:28px;line-height:18px">
                            <?= $i + 1 ?>
                        </span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"><?= sanitize($p['nama_produk']) ?></div>
                            <div class="text-muted" style="font-size:0.75rem">
                                Terjual: <?= number_format($p['total_qty']) ?> pcs
                            </div>
                        </div>
                        <span class="text-success fw-bold small">
                            <?= formatRupiah($p['total_omzet']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-list-ul me-2 text-primary"></i>
                    Daftar Transaksi 
                    <span class="badge bg-secondary-subtle text-secondary ms-1">
                        <?= count($transaksi) ?>
                    </span>
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No Transaksi</th>
                                <th>Kasir</th>
                                <th>Waktu</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($transaksi)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        Tidak ada transaksi dalam periode ini
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($transaksi as $trx): ?>
                                <tr>
                                    <td>
                                        <code class="text-primary small">
                                            <?= sanitize($trx['no_transaksi']) ?>
                                        </code>
                                    </td>
                                    <td class="small"><?= sanitize($trx['kasir']) ?></td>
                                    <td class="small text-muted">
                                        <?= formatTanggal($trx['created_at'], true) ?>
                                    </td>
                                    <td class="fw-semibold text-success small">
                                        <?= formatRupiah($trx['total_bayar']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info">
                                            <?= strtoupper($trx['metode_bayar']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= APP_URL ?>/index.php?page=struk&id=<?= $trx['id'] ?>"
                                           class="btn btn-sm btn-outline-secondary py-0" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    nav, footer, form, .btn { display: none !important; }
}
</style>

<?php include VIEWS_PATH . '/layout/footer.php'; ?>
