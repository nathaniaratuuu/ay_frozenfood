<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pageTitle = 'Laporan Penjualan';

$bulan = $_GET['bulan'] ?? date('Y-m');

$stmt = $pdo->prepare("
    SELECT DATE(tanggal_pesan) AS tgl, COUNT(*) AS jumlah_pesanan, SUM(total_harga) AS total
    FROM pesanan
    WHERE DATE_FORMAT(tanggal_pesan, '%Y-%m') = ? AND status != 'dibatalkan'
    GROUP BY DATE(tanggal_pesan) ORDER BY tgl DESC
");
$stmt->execute([$bulan]);
$laporanHarian = $stmt->fetchAll();

$stmt2 = $pdo->prepare("
    SELECT COUNT(*) AS total_pesanan, COALESCE(SUM(total_harga),0) AS total_pendapatan
    FROM pesanan WHERE DATE_FORMAT(tanggal_pesan, '%Y-%m') = ? AND status != 'dibatalkan'
");
$stmt2->execute([$bulan]);
$ringkasan = $stmt2->fetch();

$produkTerlaris = $pdo->prepare("
    SELECT pr.nama_produk, SUM(dp.jumlah) AS total_terjual
    FROM detail_pesanan dp
    JOIN pesanan p ON dp.pesanan_id = p.id
    JOIN produk pr ON dp.produk_id = pr.id
    WHERE DATE_FORMAT(p.tanggal_pesan, '%Y-%m') = ? AND p.status != 'dibatalkan'
    GROUP BY dp.produk_id ORDER BY total_terjual DESC LIMIT 5
");
$produkTerlaris->execute([$bulan]);
$topProduk = $produkTerlaris->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h4 class="mb-4">Laporan Penjualan</h4>
<form method="GET" class="d-flex gap-2 mb-4">
    <input type="month" name="bulan" value="<?php echo sanitize($bulan); ?>" class="form-control" style="max-width:200px">
    <button class="btn btn-brand">Tampilkan</button>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center"><h5><?php echo $ringkasan['total_pesanan']; ?></h5><small class="text-muted">Total Pesanan Bulan Ini</small></div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center"><h5><?php echo formatRupiah($ringkasan['total_pendapatan']); ?></h5><small class="text-muted">Total Pendapatan</small></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">Penjualan Harian</h6>
            <table class="table table-sm">
                <thead><tr><th>Tanggal</th><th>Jumlah Pesanan</th><th>Total</th></tr></thead>
                <tbody>
                <?php foreach ($laporanHarian as $lh): ?>
                    <tr><td><?php echo date('d M Y', strtotime($lh['tgl'])); ?></td><td><?php echo $lh['jumlah_pesanan']; ?></td><td><?php echo formatRupiah($lh['total']); ?></td></tr>
                <?php endforeach; ?>
                <?php if (empty($laporanHarian)): ?><tr><td colspan="3" class="text-muted">Belum ada transaksi bulan ini.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">Produk Terlaris</h6>
            <ol>
                <?php foreach ($topProduk as $tp): ?>
                    <li><?php echo sanitize($tp['nama_produk']); ?> — <?php echo $tp['total_terjual']; ?> terjual</li>
                <?php endforeach; ?>
                <?php if (empty($topProduk)): ?><li class="text-muted">Belum ada data.</li><?php endif; ?>
            </ol>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
