<?php
define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/functions.php';

startSession();

$page   = sanitize($_GET['page']   ?? 'dashboard');
$action = sanitize($_GET['action'] ?? '');

if (!empty($action)) {

    switch ($action) {

        case 'login':
            require_once BASE_PATH . '/controllers/AuthController.php';
            (new AuthController())->login();
            break;

        case 'logout':
            require_once BASE_PATH . '/controllers/AuthController.php';
            (new AuthController())->logout();
            break;

        // Produk
        case 'simpanProduk':
            require_once BASE_PATH . '/controllers/ProdukController.php';
            (new ProdukController())->store();
            break;

        case 'updateProduk':
            require_once BASE_PATH . '/controllers/ProdukController.php';
            (new ProdukController())->update();
            break;

        case 'hapusProduk':
            require_once BASE_PATH . '/controllers/ProdukController.php';
            (new ProdukController())->delete((int)($_GET['id'] ?? 0));
            break;

        case 'getProdukJson':
            require_once BASE_PATH . '/controllers/ProdukController.php';
            (new ProdukController())->getJson((int)($_GET['id'] ?? 0));
            break;

        case 'cariProduk':
            require_once BASE_PATH . '/controllers/ProdukController.php';
            (new ProdukController())->cariProduk();
            break;

        // Transaksi / Keranjang
        case 'tambahKeranjang':
            require_once BASE_PATH . '/controllers/TransaksiController.php';
            (new TransaksiController())->tambahKeranjang();
            break;

        case 'hapusKeranjang':
            require_once BASE_PATH . '/controllers/TransaksiController.php';
            (new TransaksiController())->hapusKeranjang();
            break;

        case 'kosongkanKeranjang':
            require_once BASE_PATH . '/controllers/TransaksiController.php';
            (new TransaksiController())->kosongkanKeranjang();
            break;

        case 'checkout':
            require_once BASE_PATH . '/controllers/TransaksiController.php';
            (new TransaksiController())->checkout();
            break;

        default:
            redirect(APP_URL . '/index.php?page=dashboard');
    }

    exit();
}


if ($page === 'login') {
    if (isLoggedIn()) {
        redirect(APP_URL . '/index.php?page=dashboard');
    }
    require_once VIEWS_PATH . '/auth/login.php';
    exit();
}

requireLogin();

switch ($page) {

    case 'dashboard':
        require_once VIEWS_PATH . '/dashboard/index.php';
        break;

    case 'produk':
        require_once BASE_PATH . '/controllers/ProdukController.php';
        $ctrl   = new ProdukController();
        $data   = $ctrl->index();
        extract($data); 
        require_once VIEWS_PATH . '/products/index.php';
        break;

    case 'kasir':
        require_once BASE_PATH . '/controllers/TransaksiController.php';
        $ctrl = new TransaksiController();
        $data = $ctrl->kasir();
        extract($data); 
        require_once VIEWS_PATH . '/transactions/kasir.php';
        break;

    case 'struk':
        require_once BASE_PATH . '/controllers/TransaksiController.php';
        $ctrl       = new TransaksiController();
        $transaksi  = $ctrl->struk((int)($_GET['id'] ?? 0));
        require_once VIEWS_PATH . '/transactions/struk.php';
        break;

    case 'laporan':
        require_once BASE_PATH . '/controllers/LaporanController.php';
        $ctrl = new LaporanController();
        $data = $ctrl->index();
        extract($data); 
        require_once VIEWS_PATH . '/reports/index.php';
        break;

    default:
        setFlash('warning', 'Halaman tidak ditemukan.');
        redirect(APP_URL . '/index.php?page=dashboard');
}
