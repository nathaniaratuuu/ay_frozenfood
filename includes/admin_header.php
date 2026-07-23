<?php require_once __DIR__ . '/functions.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? sanitize($pageTitle) . ' - Admin' : 'Admin'; ?> - A&Y Frozen Food</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/logo.png'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
<div class="d-flex">
    <div class="admin-sidebar" style="width:230px;">
        <div class="p-3 text-white fw-bold border-bottom border-light d-flex align-items-center gap-2">
            <img src="<?php echo base_url('assets/img/logo.png'); ?>" alt="A&Y Frozen Food" height="30" style="border-radius:50%;"> A&amp;Y Admin
        </div>
        <a href="<?php echo base_url('admin/index.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
        <a href="<?php echo base_url('admin/produk.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) === 'produk.php' ? 'active' : ''; ?>"><i class="fa-solid fa-box me-2"></i>Kelola Produk</a>
        <a href="<?php echo base_url('admin/pesanan.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) === 'pesanan.php' ? 'active' : ''; ?>"><i class="fa-solid fa-receipt me-2"></i>Kelola Pesanan</a>
        <a href="<?php echo base_url('admin/pelanggan.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) === 'pelanggan.php' ? 'active' : ''; ?>"><i class="fa-solid fa-users me-2"></i>Kelola Pelanggan</a>
        <a href="<?php echo base_url('admin/laporan.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) === 'laporan.php' ? 'active' : ''; ?>"><i class="fa-solid fa-chart-line me-2"></i>Laporan Penjualan</a>
        <a href="<?php echo base_url('index.php'); ?>"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Website</a>
        <a href="<?php echo base_url('pages/logout.php'); ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
    </div>
    <div class="flex-grow-1 p-4">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?php echo $_SESSION['flash']['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo sanitize($_SESSION['flash']['msg']); unset($_SESSION['flash']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
