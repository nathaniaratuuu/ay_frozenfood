<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? sanitize($pageTitle) . ' - A&Y Frozen Food' : 'A&Y Frozen Food'; ?></title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/logo.png'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?php echo base_url('index.php'); ?>">
            <img src="<?php echo base_url('assets/img/logo.png'); ?>" alt="A&Y Frozen Food" height="38" style="border-radius:50%;">
            A&amp;Y Frozen Food
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('index.php'); ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/produk_list.php'); ?>">Produk</a></li>
            </ul>
            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?php echo base_url('pages/keranjang.php'); ?>">
                        <i class="fa-solid fa-cart-shopping"></i> Keranjang
                        <?php if (isLoggedIn()): $c = cartCount($pdo); if ($c > 0): ?>
                            <span class="badge rounded-pill bg-danger"><?php echo $c; ?></span>
                        <?php endif; endif; ?>
                    </a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url('admin/index.php'); ?>"><i class="fa-solid fa-gauge"></i> Dashboard Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/pesanan_saya.php'); ?>">Pesanan Saya</a></li>
                    <li class="nav-item"><span class="nav-link">Halo, <?php echo sanitize($_SESSION['nama']); ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/logout.php'); ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/login.php'); ?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/register.php'); ?>">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4">
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?php echo $_SESSION['flash']['type']; ?> alert-dismissible fade show" role="alert">
        <?php echo sanitize($_SESSION['flash']['msg']); unset($_SESSION['flash']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
