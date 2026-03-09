<?php
require_once BASE_PATH . '/config/database.php';

interface Searchable {
    public function search(string $keyword): array;
}

class Produk implements Searchable {
    private Database $db;

    public int    $id;
    public string $kode_produk;
    public string $nama;
    public int    $kategori_id;
    public float  $harga_beli;
    public float  $harga_jual;
    public int    $stok;
    public string $satuan;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(bool $activeOnly = false): array {
        $where = $activeOnly ? "WHERE p.is_active = 1" : "";
        $sql = "SELECT p.*, k.nama AS nama_kategori 
                FROM produk p 
                LEFT JOIN kategori k ON p.kategori_id = k.id 
                $where
                ORDER BY p.nama ASC";
        return $this->db->query($sql);
    }

    public function search(string $keyword): array {
        $like = "%$keyword%";
        $sql  = "SELECT p.*, k.nama AS nama_kategori 
                 FROM produk p 
                 LEFT JOIN kategori k ON p.kategori_id = k.id
                 WHERE (p.nama LIKE ? OR p.kode_produk LIKE ?) AND p.is_active = 1
                 ORDER BY p.nama ASC";
        return $this->db->query($sql, 'ss', [$like, $like]);
    }

    public function findById(int $id): ?array {
        $result = $this->db->query(
            "SELECT p.*, k.nama AS nama_kategori FROM produk p LEFT JOIN kategori k ON p.kategori_id=k.id WHERE p.id=? LIMIT 1",
            'i', [$id]
        );
        return $result[0] ?? null;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO produk (kode_produk,nama,kategori_id,harga_beli,harga_jual,stok,satuan,deskripsi) 
                VALUES (?,?,?,?,?,?,?,?)";
        return $this->db->execute($sql, 'ssiidsis', [
            $data['kode_produk'], $data['nama'],   (int)$data['kategori_id'],
            (float)$data['harga_beli'], (float)$data['harga_jual'],
            (int)$data['stok'], $data['satuan'],   $data['deskripsi'] ?? ''
        ]);
    }

    public function update(int $id, array $data): int {
        $sql = "UPDATE produk SET nama=?,kategori_id=?,harga_beli=?,harga_jual=?,stok=?,satuan=?,deskripsi=? WHERE id=?";
        return $this->db->execute($sql, 'siiddssi', [
            $data['nama'],           (int)$data['kategori_id'],
            (float)$data['harga_beli'], (float)$data['harga_jual'],
            (int)$data['stok'],      $data['satuan'],
            $data['deskripsi'] ?? '', $id
        ]);
    }

    public function delete(int $id): int {
        return $this->db->execute("UPDATE produk SET is_active=0 WHERE id=?", 'i', [$id]);
    }

    public function kurangiStok(int $id, int $qty): int {
        return $this->db->execute("UPDATE produk SET stok = stok - ? WHERE id = ?", 'ii', [$qty, $id]);
    }

    public function getKategori(): array {
        return $this->db->query("SELECT * FROM kategori ORDER BY nama ASC");
    }

    public function getStokMenipis(int $threshold = 10): array {
        $semua    = $this->getAll(true);
        $menipis  = [];

        foreach ($semua as $produk) {
            if ((int)$produk['stok'] <= $threshold) {
                $menipis[] = $produk;
            }
        }

        return $menipis;
    }
}
