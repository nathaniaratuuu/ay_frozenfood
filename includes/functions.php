<?php
require_once __DIR__ . '/../config/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . base_url('pages/login.php'));
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . base_url('index.php'));
        exit;
    }
}

function base_url($path = '') {
    // Otomatis deteksi folder root project, apa pun namanya (misal /projek/, /meukeutop-craft/, dst)
    // Dengan cara mencari posisi 'index.php', 'pages/', atau 'admin/' pada SCRIPT_NAME saat ini.
    static $baseDir = null;
    if ($baseDir === null) {
        $script = $_SERVER['SCRIPT_NAME']; // contoh: /projek/pages/login.php atau /projek/admin/produk.php
        $script = str_replace('\\', '/', $script);
        // Hilangkan bagian setelah (dan termasuk) 'pages/', 'admin/', atau file index.php di root
        if (preg_match('#^(.*/)(pages|admin)/#', $script, $m)) {
            $baseDir = $m[1]; // -> "/projek/"
        } else {
            // Berarti sedang di root (index.php, dsb)
            $baseDir = rtrim(str_replace(basename($script), '', $script), '/') . '/';
        }
    }
    return $baseDir . ltrim($path, '/');
}

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function sanitize($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function cartCount($pdo) {
    if (!isLoggedIn()) return 0;
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(jumlah),0) AS total FROM keranjang WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch()['total'];
}
