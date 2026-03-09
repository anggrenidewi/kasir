<?php
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn(): bool {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect(APP_URL . '/index.php?page=login');
    }
}

function getLoggedUser(): ?array {
    startSession();
    return $_SESSION['user'] ?? null;
}


function redirect(string $url): void {
    header("Location: $url");
    exit();
}

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}


function formatTanggal(string $tanggal, bool $withTime = false): string {
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $ts  = strtotime($tanggal);
    $tgl = date('d', $ts);
    $bln = $bulan[(int)date('m', $ts)];
    $thn = date('Y', $ts);
    $jam = date('H:i', $ts);

    return $withTime ? "$tgl $bln $thn, $jam WIB" : "$tgl $bln $thn";
}


function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

function generateNoTransaksi(): string {
    $tanggal = date('Ymd');
    $random  = strtoupper(substr(uniqid(), -5));
    return "TRX-{$tanggal}-{$random}";
}

function generateKodeProduk(int $lastId): string {
    return 'PRD' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
}

function hitungTotalKeranjang(array $keranjang): float {
    $total = 0.0;
    foreach ($keranjang as $item) {
        $total += (float)$item['subtotal'];
    }
    return $total;
}

function hitungTotalSetelahDiskon(float $total, float $diskon): float {
    if ($diskon <= 0) return $total;
    $potongan = $total * ($diskon / 100);
    return $total - $potongan;
}

function hitungKembalian(float $totalBayar, float $uangBayar): float {
    $kembalian = $uangBayar - $totalBayar;
    return max(0.0, $kembalian);
}

function setFlash(string $type, string $message): void {
    startSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): string {
    startSession();
    if (!isset($_SESSION['flash'])) return '';

    $flash   = $_SESSION['flash'];
    $type    = sanitize($flash['type']);
    $message = sanitize($flash['message']);
    unset($_SESSION['flash']);

    return "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}
