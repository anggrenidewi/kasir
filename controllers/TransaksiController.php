<?php
require_once BASE_PATH . '/models/Transaksi.php';
require_once BASE_PATH . '/models/Produk.php';

class TransaksiController {
    private Transaksi $transaksiModel;
    private Produk    $produkModel;

    public function __construct() {
        $this->transaksiModel = new Transaksi();
        $this->produkModel    = new Produk();
        startSession();
        requireLogin();
    }

    public function kasir(): array {
        $keranjang = $_SESSION['keranjang'] ?? [];
        $total     = hitungTotalKeranjang($keranjang);

        return [
            'keranjang' => $keranjang,
            'total'     => $total,
        ];
    }

    public function tambahKeranjang(): void {
        $produkId = (int)($_POST['produk_id'] ?? 0);
        $qty      = (int)($_POST['qty'] ?? 1);

        if ($produkId <= 0 || $qty <= 0) {
            $this->jsonResponse(false, 'Data tidak valid');
        }

        $produk = $this->produkModel->findById($produkId);
        if (!$produk) {
            $this->jsonResponse(false, 'Produk tidak ditemukan');
        }

        if ((int)$produk['stok'] < $qty) {
            $this->jsonResponse(false, "Stok tidak cukup! Stok tersisa: {$produk['stok']}");
        }

        if (!isset($_SESSION['keranjang'])) {
            $_SESSION['keranjang'] = [];
        }

        $found = false;
        foreach ($_SESSION['keranjang'] as &$item) {
            if ((int)$item['produk_id'] === $produkId) {
                $newQty = $item['qty'] + $qty;
                if ($newQty > (int)$produk['stok']) {
                    $this->jsonResponse(false, "Stok tidak cukup!");
                }
                $item['qty']      = $newQty;
                $item['subtotal'] = $item['harga'] * $newQty;
                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            $_SESSION['keranjang'][] = [
                'produk_id'   => $produkId,
                'kode_produk' => $produk['kode_produk'],
                'nama_produk' => $produk['nama'],
                'harga'       => (float)$produk['harga_jual'],
                'qty'         => $qty,
                'subtotal'    => (float)$produk['harga_jual'] * $qty,
            ];
        }

        $total = hitungTotalKeranjang($_SESSION['keranjang']);
        $this->jsonResponse(true, 'Produk ditambahkan ke keranjang', [
            'keranjang'   => $_SESSION['keranjang'],
            'total'       => $total,
            'total_format'=> formatRupiah($total),
            'jumlah_item' => count($_SESSION['keranjang']),
        ]);
    }

    public function hapusKeranjang(): void {
        $index = (int)($_POST['index'] ?? -1);

        if ($index < 0 || !isset($_SESSION['keranjang'][$index])) {
            $this->jsonResponse(false, 'Item tidak ditemukan');
        }

        array_splice($_SESSION['keranjang'], $index, 1);
        $total = hitungTotalKeranjang($_SESSION['keranjang'] ?? []);

        $this->jsonResponse(true, 'Item dihapus', [
            'keranjang'   => $_SESSION['keranjang'],
            'total'       => $total,
            'total_format'=> formatRupiah($total),
            'jumlah_item' => count($_SESSION['keranjang']),
        ]);
    }

    public function kosongkanKeranjang(): void {
        $_SESSION['keranjang'] = [];
        $this->jsonResponse(true, 'Keranjang dikosongkan', []);
    }

    public function checkout(): void {
        $keranjang = $_SESSION['keranjang'] ?? [];

        if (empty($keranjang)) {
            setFlash('warning', 'Keranjang belanja masih kosong!');
            redirect(APP_URL . '/index.php?page=kasir');
        }

        $diskon      = (float)($_POST['diskon'] ?? 0);
        $uangBayar   = (float)($_POST['uang_bayar'] ?? 0);
        $metodeBayar = sanitize($_POST['metode_bayar'] ?? 'tunai');
        $catatan     = sanitize($_POST['catatan'] ?? '');

        // Validasi diskon
        if ($diskon < 0 || $diskon > MAX_DISKON) {
            setFlash('danger', 'Diskon tidak valid (0-' . MAX_DISKON . '%)!');
            redirect(APP_URL . '/index.php?page=kasir');
        }

        $totalHarga = hitungTotalKeranjang($keranjang);
        $totalBayar = hitungTotalSetelahDiskon($totalHarga, $diskon);

        // Validasi uang bayar (hanya untuk tunai)
        if ($metodeBayar === 'tunai' && $uangBayar < $totalBayar) {
            setFlash('danger', 'Uang pembayaran kurang!');
            redirect(APP_URL . '/index.php?page=kasir');
        }

        $user = getLoggedUser();

        $dataTransaksi = [
            'no_transaksi' => generateNoTransaksi(),
            'user_id'      => $user['id'],
            'items'        => $keranjang,
            'diskon'       => $diskon,
            'uang_bayar'   => $metodeBayar === 'tunai' ? $uangBayar : $totalBayar,
            'metode_bayar' => $metodeBayar,
            'catatan'      => $catatan,
        ];

        $id = $this->transaksiModel->simpan($dataTransaksi);

        if ($id > 0) {
            $_SESSION['keranjang']    = [];
            $_SESSION['last_transaksi_id'] = $id;
            redirect(APP_URL . '/index.php?page=struk&id=' . $id);
        } else {
            setFlash('danger', 'Transaksi gagal disimpan. Silakan coba lagi.');
            redirect(APP_URL . '/index.php?page=kasir');
        }
    }

    public function struk(int $id): ?array {
        return $this->transaksiModel->getById($id);
    }

    private function jsonResponse(bool $success, string $message, array $data = []): void {
        header('Content-Type: application/json');
        echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
        exit();
    }
}
