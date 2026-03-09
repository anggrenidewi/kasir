<?php
$pageTitle  = "Kasir — " . APP_NAME;
$activePage = 'kasir';
?>
<?php include VIEWS_PATH . '/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold text-secondary mb-0">
        <i class="bi bi-cash-register me-2 text-primary"></i>Transaksi Kasir
    </h5>
    <span class="badge bg-primary fs-6">
        <?= date('d/m/Y H:i') ?> WIB
    </span>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-search me-2 text-primary"></i>Cari Produk
                </h6>
                <div class="input-group mb-3">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="cariProduk" class="form-control" 
                           placeholder="Ketik nama atau kode produk..." autocomplete="off">
                </div>
            </div>
            <div class="card-body p-0">
                <div id="hasilProduk" class="produk-grid p-3">
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-search fs-3 d-block mb-2"></i>
                        Ketik untuk mencari produk
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-cart3 me-2"></i>Keranjang Belanja
                        <span class="badge bg-white text-primary ms-1" id="badgeJumlah">
                            <?= count($keranjang) ?>
                        </span>
                    </h6>
                    <button class="btn btn-sm btn-outline-light" onclick="kosongkanKeranjang()" 
                            title="Kosongkan keranjang">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>

            <div class="card-body p-0" style="max-height:320px; overflow-y:auto;">
                <div id="daftarKeranjang">
                    <?php if (empty($keranjang)): ?>
                        <div class="text-center text-muted py-4" id="emptyKeranjang">
                            <i class="bi bi-cart-x fs-3 d-block mb-2"></i>
                            Keranjang masih kosong
                        </div>
                    <?php else: ?>
                        <?php foreach ($keranjang as $i => $item): ?>
                        <div class="keranjang-item border-bottom px-3 py-2 d-flex justify-content-between align-items-center" 
                             data-index="<?= $i ?>">
                            <div>
                                <div class="fw-semibold small"><?= sanitize($item['nama_produk']) ?></div>
                                <div class="text-muted" style="font-size:0.78rem">
                                    <?= formatRupiah($item['harga']) ?> &times; <?= $item['qty'] ?>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold text-primary small">
                                    <?= formatRupiah($item['subtotal']) ?>
                                </span>
                                <button class="btn btn-sm btn-outline-danger py-0 px-1" 
                                        onclick="hapusItem(<?= $i ?>)">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-footer bg-white border-0 pt-2">
                <div class="border-top pt-3 mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal:</span>
                        <span class="fw-semibold" id="totalHarga">
                            <?= formatRupiah($total) ?>
                        </span>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label small fw-semibold mb-1">Diskon (%)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" id="inputDiskon" class="form-control" 
                                       value="0" min="0" max="<?= MAX_DISKON ?>" 
                                       oninput="hitungTotal()">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-7">
                            <label class="form-label small fw-semibold mb-1">Total Bayar</label>
                            <input type="text" id="totalBayarDisplay" class="form-control form-control-sm fw-bold text-success bg-light" 
                                   readonly value="<?= formatRupiah($total) ?>">
                        </div>
                    </div>
                </div>

                <button class="btn btn-success w-100 fw-semibold py-2" 
                        onclick="bukaCheckout()"
                        <?= empty($keranjang) ? 'disabled' : '' ?> id="btnCheckout">
                    <i class="bi bi-credit-card me-2"></i>Proses Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCheckout" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-credit-card me-2"></i>Proses Pembayaran
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?action=checkout">
                <div class="modal-body">
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-1"></i>
                        Total yang harus dibayar: <strong id="infoTotalBayar">Rp 0</strong>
                    </div>

                    <input type="hidden" name="diskon" id="hiddenDiskon" value="0">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="metode_bayar" id="metodeBayar" class="form-select" 
                                onchange="toggleUangBayar()">
                            <option value="tunai">💵 Tunai</option>
                            <option value="transfer">🏦 Transfer Bank</option>
                            <option value="debit">💳 Kartu Debit</option>
                        </select>
                    </div>

                    <div class="mb-3" id="uangBayarWrap">
                        <label class="form-label fw-semibold">Uang Diterima</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="uang_bayar" id="inputUangBayar" 
                                   class="form-control form-control-lg" 
                                   placeholder="0" min="0" oninput="hitungKembalian()">
                        </div>

                        <div class="d-flex gap-1 flex-wrap mt-2" id="pecahanUang"></div>

                        <div class="mt-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Kembalian:</span>
                                <span class="fw-bold text-primary fs-5" id="displayKembalian">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan (opsional)</label>
                        <textarea name="catatan" class="form-control" rows="2" 
                                  placeholder="Catatan transaksi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4" id="btnBayar" disabled>
                        <i class="bi bi-check-circle me-1"></i>Bayar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extraJs = '<script>
const APP_URL = "' . APP_URL . '";
let totalKeranjang = ' . $total . ';

// ─── Cari Produk ────────────────────────────────────────────────────────────
let searchTimer;
document.getElementById("cariProduk").addEventListener("input", function() {
    clearTimeout(searchTimer);
    const q = this.value.trim();
    searchTimer = setTimeout(() => {
        if (q.length < 1) {
            document.getElementById("hasilProduk").innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="bi bi-search fs-3 d-block mb-2"></i>Ketik untuk mencari produk
                </div>`;
            return;
        }
        fetch(`${APP_URL}/index.php?action=cariProduk&q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(renderProduk);
    }, 300);
});

function renderProduk(produk) {
    const container = document.getElementById("hasilProduk");
    if (!produk.length) {
        container.innerHTML = `<div class="text-center text-muted py-4"><i class="bi bi-emoji-frown fs-3 d-block mb-2"></i>Produk tidak ditemukan</div>`;
        return;
    }
    let html = `<div class="row g-2">`;
    produk.forEach(p => {
        const habis = parseInt(p.stok) <= 0;
        html += `
        <div class="col-6 col-md-4">
            <div class="card h-100 border-0 shadow-sm produk-card ${habis?"opacity-50":""}" 
                 style="cursor:${habis?"not-allowed":"pointer"}"
                 onclick="${habis?"":"tambahKeranjang("+p.id+")"}">
                <div class="card-body p-2 text-center">
                    <div class="fw-semibold small mb-1 text-truncate">${p.nama}</div>
                    <div class="text-primary fw-bold small">${formatRp(p.harga_jual)}</div>
                    <div class="mt-1">
                        <span class="badge ${parseInt(p.stok)<=0?"bg-danger":parseInt(p.stok)<=10?"bg-warning text-dark":"bg-success"}">
                            Stok: ${p.stok}
                        </span>
                    </div>
                    ${habis ? "<small class=\"text-danger d-block mt-1\">Stok Habis</small>" : ""}
                </div>
            </div>
        </div>`;
    });
    html += `</div>`;
    container.innerHTML = html;
}

// ─── Tambah Keranjang ────────────────────────────────────────────────────────
function tambahKeranjang(produkId) {
    fetch(`${APP_URL}/index.php?action=tambahKeranjang`, {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `produk_id=${produkId}&qty=1`
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            renderKeranjang(res.keranjang, res.total);
            showToast(res.message, "success");
        } else {
            showToast(res.message, "danger");
        }
    });
}

// ─── Hapus Item ──────────────────────────────────────────────────────────────
function hapusItem(index) {
    fetch(`${APP_URL}/index.php?action=hapusKeranjang`, {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `index=${index}`
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) renderKeranjang(res.keranjang, res.total);
    });
}

// ─── Kosongkan Keranjang ─────────────────────────────────────────────────────
function kosongkanKeranjang() {
    if (!confirm("Kosongkan keranjang?")) return;
    fetch(`${APP_URL}/index.php?action=kosongkanKeranjang`, { method: "POST" })
        .then(r => r.json())
        .then(res => { if (res.success) renderKeranjang([], 0); });
}

// ─── Render Ulang Keranjang ──────────────────────────────────────────────────
function renderKeranjang(keranjang, total) {
    totalKeranjang = parseFloat(total);
    document.getElementById("badgeJumlah").textContent = keranjang.length;
    document.getElementById("btnCheckout").disabled = keranjang.length === 0;

    const div = document.getElementById("daftarKeranjang");
    if (!keranjang.length) {
        div.innerHTML = `<div class="text-center text-muted py-4" id="emptyKeranjang">
            <i class="bi bi-cart-x fs-3 d-block mb-2"></i>Keranjang masih kosong</div>`;
    } else {
        div.innerHTML = keranjang.map((item, i) => `
        <div class="keranjang-item border-bottom px-3 py-2 d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-semibold small">${item.nama_produk}</div>
                <div class="text-muted" style="font-size:0.78rem">
                    ${formatRp(item.harga)} &times; ${item.qty}
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-primary small">${formatRp(item.subtotal)}</span>
                <button class="btn btn-sm btn-outline-danger py-0 px-1" onclick="hapusItem(${i})">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>`).join("");
    }
    hitungTotal();
}

// ─── Hitung Total ────────────────────────────────────────────────────────────
function hitungTotal() {
    const diskon    = parseFloat(document.getElementById("inputDiskon").value) || 0;
    const totalBayar = totalKeranjang * (1 - diskon / 100);
    document.getElementById("totalHarga").textContent      = formatRp(totalKeranjang);
    document.getElementById("totalBayarDisplay").value     = formatRp(totalBayar);
}

// ─── Buka Checkout ────────────────────────────────────────────────────────────
function bukaCheckout() {
    const diskon     = parseFloat(document.getElementById("inputDiskon").value) || 0;
    const totalBayar = totalKeranjang * (1 - diskon / 100);

    document.getElementById("hiddenDiskon").value   = diskon;
    document.getElementById("infoTotalBayar").textContent = formatRp(totalBayar);

    // Tombol pecahan uang
    const pecahan = [5000,10000,20000,50000,100000];
    document.getElementById("pecahanUang").innerHTML = pecahan.map(p =>
        `<button type="button" class="btn btn-outline-secondary btn-sm" onclick="setPecahan(${p},${totalBayar})">
            ${formatRp(p)}
        </button>`
    ).join("") + `<button type="button" class="btn btn-outline-primary btn-sm" onclick="setPecahan(${totalBayar},${totalBayar})">Pas</button>`;

    document.getElementById("inputUangBayar").value = "";
    document.getElementById("displayKembalian").textContent = "Rp 0";
    document.getElementById("btnBayar").disabled = true;

    new bootstrap.Modal(document.getElementById("modalCheckout")).show();
}

function setPecahan(nilai, total) {
    document.getElementById("inputUangBayar").value = nilai;
    hitungKembalian(total);
}

function hitungKembalian() {
    const diskon     = parseFloat(document.getElementById("hiddenDiskon").value) || 0;
    const totalBayar = totalKeranjang * (1 - diskon / 100);
    const uangBayar  = parseFloat(document.getElementById("inputUangBayar").value) || 0;
    const kembalian  = uangBayar - totalBayar;

    document.getElementById("displayKembalian").textContent = formatRp(Math.max(0, kembalian));
    document.getElementById("btnBayar").disabled = uangBayar < totalBayar;
}

function toggleUangBayar() {
    const metode = document.getElementById("metodeBayar").value;
    document.getElementById("uangBayarWrap").style.display = metode === "tunai" ? "" : "none";
    document.getElementById("btnBayar").disabled = metode !== "tunai";
}

// ─── Utilitas ─────────────────────────────────────────────────────────────────
function formatRp(angka) {
    return "Rp " + new Intl.NumberFormat("id-ID").format(Math.round(angka));
}

function showToast(msg, type="success") {
    const toast = document.createElement("div");
    toast.className = `toast align-items-center text-bg-${type} border-0 position-fixed bottom-0 end-0 m-3`;
    toast.setAttribute("role","alert");
    toast.innerHTML = `<div class="d-flex"><div class="toast-body">${msg}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
    document.body.appendChild(toast);
    new bootstrap.Toast(toast, {delay:2500}).show();
    toast.addEventListener("hidden.bs.toast", () => toast.remove());
}

// Load semua produk saat halaman dibuka
document.addEventListener("DOMContentLoaded", () => {
    fetch(`${APP_URL}/index.php?action=cariProduk&q=`)
        .then(r => r.json())
        .then(renderProduk);
    hitungTotal();
});
</script>';
?>

<?php include VIEWS_PATH . '/layout/footer.php'; ?>
