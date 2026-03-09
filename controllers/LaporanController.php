<?php

require_once BASE_PATH . '/models/Transaksi.php';

class LaporanController {
    private Transaksi $transaksiModel;

    public function __construct() {
        $this->transaksiModel = new Transaksi();
        requireLogin();
    }

    public function index(): array {
        $dari   = sanitize($_GET['dari'] ?? date('Y-m-01'));    
        $sampai = sanitize($_GET['sampai'] ?? date('Y-m-d'));  

        $laporan    = $this->transaksiModel->getLaporan($dari, $sampai);
        $transaksi  = $this->transaksiModel->getList($dari, $sampai);

        return [
            'dari'       => $dari,
            'sampai'     => $sampai,
            'ringkasan'  => $laporan['ringkasan'],
            'terlaris'   => $laporan['terlaris'],
            'transaksi'  => $transaksi,
        ];
    }
}
