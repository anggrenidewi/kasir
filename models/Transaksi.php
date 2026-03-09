<?php

require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/functions.php';

class Transaksi {
    private Database $db;

    public int    $id;
    public string $no_transaksi;
    public int    $user_id;
    public float  $total_harga;
    public float  $diskon;
    public float  $total_bayar;
    public float  $uang_bayar;
    public float  $kembalian;
    public string $metode_bayar;
    public string $status;
    public string $catatan;
    public string $created_at;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function simpan(array $data): int {
        $items       = $data['items'];
        $totalHarga  = hitungTotalKeranjang($items);
        $diskon      = $data['diskon'] ?? 0;
        $totalBayar  = hitungTotalSetelahDiskon($totalHarga, $diskon);
        $uangBayar   = $data['uang_bayar'] ?? $totalBayar;
        $kembalian   = hitungKembalian($totalBayar, $uangBayar);

        $sql = "INSERT INTO transaksi (no_transaksi, user_id, total_harga, diskon, total_bayar, uang_bayar, kembalian, metode_bayar, catatan) 
                VALUES (?,?,?,?,?,?,?,?,?)";
        
        $id = $this->db->execute($sql, 'siiddddss', [
            $data['no_transaksi'],
            $data['user_id'],
            $totalHarga,
            $diskon,
            $totalBayar,
            $uangBayar,
            $kembalian,
            $data['metode_bayar'] ?? 'tunai',
            $data['catatan'] ?? ''
        ]);

        if ($id > 0) {
            foreach ($items as $item) {
                $detailSql = "INSERT INTO detail_transaksi (transaksi_id, produk_id, nama_produk, harga, qty, subtotal) 
                              VALUES (?,?,?,?,?,?)";
                $this->db->execute($detailSql, 'iisdii', [
                    $id,
                    $item['produk_id'],
                    $item['nama_produk'],
                    $item['harga'],
                    $item['qty'],
                    $item['subtotal']
                ]);

                require_once BASE_PATH . '/models/Produk.php';
                $produkModel = new Produk();
                $produkModel->kurangiStok($item['produk_id'], $item['qty']);
            }
        }

        return $id;
    }

    public function getById(int $id): ?array {
        $header = $this->db->query(
            "SELECT t.*, u.nama_lengkap as kasir 
             FROM transaksi t 
             LEFT JOIN users u ON t.user_id = u.id 
             WHERE t.id = ? LIMIT 1",
            'i', [$id]
        );

        if (empty($header)) return null;

        $detail = $this->db->query(
            "SELECT * FROM detail_transaksi WHERE transaksi_id = ?",
            'i', [$id]
        );

        return [
            'header' => $header[0],
            'detail' => $detail
        ];
    }

    public function getList(string $dari = '', string $sampai = '', int $limit = 0): array {
        $where = '';
        $params = [];
        $types = '';

        if (!empty($dari) && !empty($sampai)) {
            $where = "WHERE DATE(t.created_at) BETWEEN ? AND ?";
            $types = 'ss';
            $params = [$dari, $sampai];
        }

        $sql = "SELECT t.*, u.nama_lengkap as kasir 
                FROM transaksi t 
                LEFT JOIN users u ON t.user_id = u.id 
                $where
                ORDER BY t.created_at DESC";

        if ($limit > 0) {
            $sql .= " LIMIT $limit";
        }

        return $this->db->query($sql, $types, $params);
    }
    public function getLaporan(string $dari, string $sampai): array {
        $ringkasan = $this->db->query(
            "SELECT 
                COUNT(*) as total_transaksi,
                COALESCE(SUM(total_bayar), 0) as total_pendapatan,
                COALESCE(AVG(total_bayar), 0) as rata_rata_transaksi
             FROM transaksi 
             WHERE DATE(created_at) BETWEEN ? AND ? 
             AND status = 'selesai'",
            'ss', [$dari, $sampai]
        );

        $terlaris = $this->db->query(
            "SELECT 
                dt.nama_produk,
                SUM(dt.qty) as total_qty,
                SUM(dt.subtotal) as total_omzet
             FROM detail_transaksi dt
             INNER JOIN transaksi t ON dt.transaksi_id = t.id
             WHERE DATE(t.created_at) BETWEEN ? AND ?
             AND t.status = 'selesai'
             GROUP BY dt.produk_id, dt.nama_produk
             ORDER BY total_qty DESC
             LIMIT 5",
            'ss', [$dari, $sampai]
        );

        return [
            'ringkasan' => $ringkasan[0] ?? ['total_transaksi' => 0, 'total_pendapatan' => 0, 'rata_rata_transaksi' => 0],
            'terlaris'  => $terlaris
        ];
    }

    public function getDataGrafik(int $hari = 7): array {
        $labels = [];
        $data   = [];

        for ($i = $hari - 1; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d M', strtotime($tgl));

            $result = $this->db->query(
                "SELECT COALESCE(SUM(total_bayar), 0) as total 
                 FROM transaksi 
                 WHERE DATE(created_at) = ? AND status = 'selesai'",
                's', [$tgl]
            );

            $data[] = (float)($result[0]['total'] ?? 0);
        }

        return [
            'labels' => $labels,
            'data'   => $data
        ];
    }

    public function updateStatus(int $id, string $status): int {
        return $this->db->execute(
            "UPDATE transaksi SET status = ? WHERE id = ?",
            'si', [$status, $id]
        );
    }

    public function delete(int $id): int {
        return $this->updateStatus($id, 'batal');
    }
}

