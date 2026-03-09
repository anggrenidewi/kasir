<?php

require_once BASE_PATH . '/models/Produk.php';
class ProdukController {

    private Produk $produkModel;

    public function __construct() {
        $this->produkModel = new Produk();
        requireLogin();
    }

    public function index(): array {
        $keyword = sanitize($_GET['q'] ?? '');
        $produk  = !empty($keyword)
            ? $this->produkModel->search($keyword)
            : $this->produkModel->getAll();

        return [
            'produk'   => $produk,
            'keyword'  => $keyword,
            'kategori' => $this->produkModel->getKategori()
        ];
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=produk');
        }

        $nama = sanitize($_POST['nama'] ?? '');
        if (empty($nama)) {
            setFlash('danger', 'Nama produk tidak boleh kosong!');
            redirect(APP_URL . '/index.php?page=produk');
        }

        $semua      = $this->produkModel->getAll();
        $lastId     = !empty($semua) ? (int)end($semua)['id'] : 0;
        $kodeProduk = generateKodeProduk($lastId);

        $data = [
            'kode_produk' => $kodeProduk,
            'nama'        => $nama,
            'kategori_id' => (int)($_POST['kategori_id'] ?? 0),
            'harga_beli'  => (float)($_POST['harga_beli'] ?? 0),
            'harga_jual'  => (float)($_POST['harga_jual'] ?? 0),
            'stok'        => (int)($_POST['stok'] ?? 0),
            'satuan'      => sanitize($_POST['satuan'] ?? 'pcs'),
            'deskripsi'   => sanitize($_POST['deskripsi'] ?? ''),
        ];

        $id = $this->produkModel->create($data);

        if ($id > 0) {
            setFlash('success', "Produk <strong>{$nama}</strong> berhasil ditambahkan.");
        } else {
            setFlash('danger', 'Gagal menyimpan produk. Silakan coba lagi.');
        }

        redirect(APP_URL . '/index.php?page=produk');
    }

    public function getJson(int $id): void {
        $produk = $this->produkModel->findById($id);
        header('Content-Type: application/json');
        echo json_encode($produk ?? []);
        exit();
    }

    public function update(): void {
        $id   = (int)($_POST['id'] ?? 0);
        $nama = sanitize($_POST['nama'] ?? '');

        if ($id <= 0 || empty($nama)) {
            setFlash('danger', 'Data tidak valid!');
            redirect(APP_URL . '/index.php?page=produk');
        }

        $data = [
            'nama'        => $nama,
            'kategori_id' => (int)($_POST['kategori_id'] ?? 0),
            'harga_beli'  => (float)($_POST['harga_beli'] ?? 0),
            'harga_jual'  => (float)($_POST['harga_jual'] ?? 0),
            'stok'        => (int)($_POST['stok'] ?? 0),
            'satuan'      => sanitize($_POST['satuan'] ?? 'pcs'),
            'deskripsi'   => sanitize($_POST['deskripsi'] ?? ''),
        ];

        $this->produkModel->update($id, $data);
        setFlash('success', "Produk <strong>{$nama}</strong> berhasil diperbarui.");
        redirect(APP_URL . '/index.php?page=produk');
    }

    public function delete(int $id): void {
        if ($id <= 0) {
            setFlash('danger', 'ID produk tidak valid!');
        } else {
            $this->produkModel->delete($id);
            setFlash('success', 'Produk berhasil dihapus.');
        }
        redirect(APP_URL . '/index.php?page=produk');
    }

    public function cariProduk(): void {
        $q      = sanitize($_GET['q'] ?? '');
        $hasil  = $this->produkModel->search($q);
        header('Content-Type: application/json');
        echo json_encode($hasil);
        exit();
    }
}
