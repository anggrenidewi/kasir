<?php
$pageTitle  = "Struk Transaksi — " . APP_NAME;
$activePage = 'kasir';
?>
<?php include VIEWS_PATH . '/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-secondary mb-0">
        <i class="bi bi-receipt me-2 text-primary"></i>Struk Transaksi
    </h5>
    <div class="d-flex gap-2">
        <a href="<?= APP_URL ?>/index.php?page=kasir" class="btn btn-outline-primary">
            <i class="bi bi-plus-circle me-1"></i>Transaksi Baru
        </a>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Cetak Struk
        </button>
    </div>
</div>

<?php if (!$transaksi): ?>
    <div class="alert alert-danger">Transaksi tidak ditemukan.</div>
<?php else:
    $h = $transaksi['header'];
    $d = $transaksi['detail'];
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card border shadow-sm" id="strukcontent">
            <div class="card-body p-4">
                <!-- Header Struk -->
                <div class="text-center mb-3">
                    <h5 class="fw-bold mb-0"><?= APP_NAME ?></h5>
                    <p class="text-muted small mb-0">Jl. Contoh No. 1, Kota</p>
                    <p class="text-muted small mb-0">Telp: (021) 0000-0000</p>
                    <hr class="my-2 border-dashed">
                    <div class="small">
                        <strong>No:</strong> <?= sanitize($h['no_transaksi']) ?><br>
                        <strong>Tanggal:</strong> <?= formatTanggal($h['created_at'], true) ?><br>
                        <strong>Kasir:</strong> <?= sanitize($h['kasir']) ?>
                    </div>
                    <hr class="my-2 border-dashed">
                </div>

                <table class="table table-sm table-borderless mb-0" style="font-size:0.85rem">
                    <thead>
                        <tr class="border-bottom">
                            <th>Item</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($d as $item): ?>
                        <tr>
                            <td><?= sanitize($item['nama_produk']) ?></td>
                            <td class="text-end"><?= formatRupiah($item['harga']) ?></td>
                            <td class="text-center"><?= $item['qty'] ?></td>
                            <td class="text-end fw-semibold"><?= formatRupiah($item['subtotal']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <hr class="border-dashed my-2">

                <table class="table table-sm table-borderless mb-0" style="font-size:0.85rem">
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-end"><?= formatRupiah($h['total_harga']) ?></td>
                    </tr>
                    <?php if ($h['diskon'] > 0): ?>
                    <tr class="text-danger">
                        <td>Diskon (<?= $h['diskon'] ?>%)</td>
                        <td class="text-end">
                            - <?= formatRupiah($h['total_harga'] * $h['diskon'] / 100) ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <tr class="fw-bold border-top">
                        <td>TOTAL</td>
                        <td class="text-end text-success fs-6"><?= formatRupiah($h['total_bayar']) ?></td>
                    </tr>
                    <tr>
                        <td>
                            Bayar 
                            <span class="badge bg-secondary-subtle text-secondary ms-1">
                                <?= strtoupper($h['metode_bayar']) ?>
                            </span>
                        </td>
                        <td class="text-end"><?= formatRupiah($h['uang_bayar']) ?></td>
                    </tr>
                    <tr class="text-primary fw-bold">
                        <td>Kembalian</td>
                        <td class="text-end"><?= formatRupiah($h['kembalian']) ?></td>
                    </tr>
                </table>

                <hr class="border-dashed my-3">
                <p class="text-center small text-muted mb-0">
                    Terima kasih atas kunjungan Anda!<br>
                    Barang yang sudah dibeli tidak dapat dikembalikan.
                </p>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<style>
@media print {
    nav, footer, .d-flex.justify-content-between { display: none !important; }
    #strukcontent { border: none !important; box-shadow: none !important; }
    .container-fluid { padding: 0 !important; }
    .row.justify-content-center .col-md-5 { max-width: 100% !important; flex: 0 0 100% !important; }
}
.border-dashed { border-style: dashed !important; }
</style>

<?php include VIEWS_PATH . '/layout/footer.php'; ?>
