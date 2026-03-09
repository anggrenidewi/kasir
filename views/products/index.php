<?php
$pageTitle  = "Manajemen Produk — " . APP_NAME;
$activePage = 'produk';
?>
<?php include VIEWS_PATH . '/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-secondary mb-0">
        <i class="bi bi-box-seam me-2 text-primary"></i>Manajemen Produk
    </h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle me-1"></i>Tambah Produk
    </button>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" action="<?= APP_URL ?>/index.php" class="d-flex gap-2">
            <input type="hidden" name="page" value="produk">
            <input type="text" name="q" class="form-control" placeholder="Cari nama atau kode produk..." 
                   value="<?= sanitize($keyword ?? '') ?>">
            <button type="submit" class="btn btn-outline-primary px-3">
                <i class="bi bi-search"></i>
            </button>
            <?php if (!empty($keyword ?? '')): ?>
                <a href="<?= APP_URL ?>/index.php?page=produk" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th width="5%">#</th>
                        <th width="10%">Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th width="8%">Stok</th>
                        <th width="8%">Satuan</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($produk)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada produk ditemukan
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($produk as $i => $p): ?>
                        <tr>
                            <td class="text-muted small"><?= $i + 1 ?></td>
                            <td><code class="text-primary"><?= sanitize($p['kode_produk']) ?></code></td>
                            <td class="fw-semibold"><?= sanitize($p['nama']) ?></td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">
                                    <?= sanitize($p['nama_kategori'] ?? 'Tanpa Kategori') ?>
                                </span>
                            </td>
                            <td class="text-success fw-semibold">
                                <?= formatRupiah($p['harga_jual']) ?>
                            </td>
                            <td>
                                <?php if ((int)$p['stok'] <= 10): ?>
                                    <span class="badge bg-danger"><?= $p['stok'] ?></span>
                                <?php elseif ((int)$p['stok'] <= 20): ?>
                                    <span class="badge bg-warning text-dark"><?= $p['stok'] ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?= $p['stok'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= sanitize($p['satuan']) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning me-1" 
                                        onclick="editProduk(<?= $p['id'] ?>)" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="<?= APP_URL ?>/index.php?action=hapusProduk&id=<?= $p['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus produk ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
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

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?action=simpanProduk">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="kategori_id" class="form-select">
                                <option value="0">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id'] ?>"><?= sanitize($kat['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Beli</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_beli" class="form-control" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_jual" class="form-control" value="0" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stok" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Satuan</label>
                            <select name="satuan" class="form-select">
                                <option value="pcs">pcs</option>
                                <option value="botol">botol</option>
                                <option value="bungkus">bungkus</option>
                                <option value="kg">kg</option>
                                <option value="liter">liter</option>
                                <option value="lusin">lusin</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>Edit Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?action=updateProduk">
                <div class="modal-body" id="editFormContent">
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-semibold">
                        <i class="bi bi-save me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$kategoriJson = json_encode(array_map(function($k){
    return [
        'id' => $k['id'],
        'nama' => $k['nama']
    ];
}, $kategori));

$extraJs = "
<script>
function editProduk(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
    const content = document.getElementById('editFormContent');

    content.innerHTML = '<div class=\"text-center py-3\"><div class=\"spinner-border text-primary\"></div></div>';
    modal.show();

    fetch('" . APP_URL . "/index.php?action=getProdukJson&id=' + id)
        .then(r => r.json())
        .then(p => {

            const katOptions = $kategoriJson;

            let katHtml = '<option value=\"0\">-- Pilih Kategori --</option>';

            katOptions.forEach(k => {
                const sel = k.id == p.kategori_id ? 'selected' : '';
                katHtml += `<option value=\"\${k.id}\" \${sel}>\${k.nama}</option>`;
            });

            const satuanOpts = ['pcs','botol','bungkus','kg','liter','lusin'];

            let satHtml = satuanOpts.map(s =>
                `<option value=\"\${s}\" \${s==p.satuan?'selected':''}>\${s}</option>`
            ).join('');

            content.innerHTML = `
            <input type=\"hidden\" name=\"id\" value=\"\${p.id}\">

            <div class=\"row g-3\">
                <div class=\"col-md-8\">
                    <label class=\"form-label fw-semibold\">Nama Produk</label>
                    <input type=\"text\" name=\"nama\" class=\"form-control\" value=\"\${p.nama}\" required>
                </div>

                <div class=\"col-md-4\">
                    <label class=\"form-label fw-semibold\">Kategori</label>
                    <select name=\"kategori_id\" class=\"form-select\">\${katHtml}</select>
                </div>

                <div class=\"col-md-4\">
                    <label class=\"form-label fw-semibold\">Harga Beli</label>
                    <div class=\"input-group\">
                        <span class=\"input-group-text\">Rp</span>
                        <input type=\"number\" name=\"harga_beli\" class=\"form-control\" value=\"\${p.harga_beli}\">
                    </div>
                </div>

                <div class=\"col-md-4\">
                    <label class=\"form-label fw-semibold\">Harga Jual</label>
                    <div class=\"input-group\">
                        <span class=\"input-group-text\">Rp</span>
                        <input type=\"number\" name=\"harga_jual\" class=\"form-control\" value=\"\${p.harga_jual}\" required>
                    </div>
                </div>

                <div class=\"col-md-2\">
                    <label class=\"form-label fw-semibold\">Stok</label>
                    <input type=\"number\" name=\"stok\" class=\"form-control\" value=\"\${p.stok}\">
                </div>

                <div class=\"col-md-2\">
                    <label class=\"form-label fw-semibold\">Satuan</label>
                    <select name=\"satuan\" class=\"form-select\">\${satHtml}</select>
                </div>

                <div class=\"col-12\">
                    <label class=\"form-label fw-semibold\">Deskripsi</label>
                    <textarea name=\"deskripsi\" class=\"form-control\" rows=\"2\">\${p.deskripsi || ''}</textarea>
                </div>
            </div>`;
        });
}
</script>
";
?>

<?php include VIEWS_PATH . '/layout/footer.php'; ?>
