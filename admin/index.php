<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pageTitle = 'Dashboard';

$totalProduk = $pdo->query("SELECT COUNT(*) c FROM produk")->fetch()['c'];
$totalPesanan = $pdo->query("SELECT COUNT(*) c FROM pesanan")->fetch()['c'];
$totalPelanggan = $pdo->query("SELECT COUNT(*) c FROM users WHERE role='pelanggan'")->fetch()['c'];
$totalPendapatan = $pdo->query("SELECT COALESCE(SUM(total_harga),0) t FROM pesanan WHERE status != 'dibatalkan'")->fetch()['t'];

$pesananTerbaru = $pdo->query("
    SELECT p.*, u.nama FROM pesanan p JOIN users u ON p.user_id = u.id
    ORDER BY p.tanggal_pesan DESC LIMIT 5
")->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h4 class="mb-4">Dashboard Admin</h4>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-center"><i class="fa-solid fa-box fa-2x mb-2" style="color:var(--brand-dark)"></i><h5><?php echo $totalProduk; ?></h5><small class="text-muted">Total Produk</small></div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center"><i class="fa-solid fa-receipt fa-2x mb-2" style="color:var(--brand-dark)"></i><h5><?php echo $totalPesanan; ?></h5><small class="text-muted">Total Pesanan</small></div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center"><i class="fa-solid fa-users fa-2x mb-2" style="color:var(--brand-dark)"></i><h5><?php echo $totalPelanggan; ?></h5><small class="text-muted">Total Pelanggan</small></div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center"><i class="fa-solid fa-money-bill-wave fa-2x mb-2" style="color:var(--brand-dark)"></i><h6><?php echo formatRupiah($totalPendapatan); ?></h6><small class="text-muted">Total Pendapatan</small></div>
    </div>
</div>

<div class="card p-3">
    <h6 class="fw-bold mb-3">Pesanan Terbaru</h6>
    <table class="table">
        <thead><tr><th>No</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($pesananTerbaru as $ps): ?>
            <tr>
                <td>#<?php echo $ps['id']; ?></td>
                <td><?php echo sanitize($ps['nama']); ?></td>
                <td><?php echo date('d M Y', strtotime($ps['tanggal_pesan'])); ?></td>
                <td><?php echo formatRupiah($ps['total_harga']); ?></td>
                <td><?php echo sanitize($ps['status']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
