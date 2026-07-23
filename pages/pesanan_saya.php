<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
$pageTitle = 'Pesanan Saya';

$stmt = $pdo->prepare("SELECT * FROM pesanan WHERE user_id = ? ORDER BY tanggal_pesan DESC");
$stmt->execute([$_SESSION['user_id']]);
$pesananList = $stmt->fetchAll();

$statusLabel = [
    'menunggu_pembayaran' => ['warning', 'Menunggu Pembayaran'],
    'diproses' => ['info', 'Diproses'],
    'dikirim' => ['primary', 'Dikirim'],
    'selesai' => ['success', 'Selesai'],
    'dibatalkan' => ['danger', 'Dibatalkan'],
];

include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-4">Pesanan Saya</h4>
<?php if (empty($pesananList)): ?>
    <p class="text-muted">Belum ada pesanan.</p>
<?php else: ?>
<div class="table-responsive">
<table class="table bg-white align-middle">
    <thead><tr><th>No. Pesanan</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($pesananList as $ps): $st = $statusLabel[$ps['status']]; ?>
        <tr>
            <td>#<?php echo $ps['id']; ?></td>
            <td><?php echo date('d M Y H:i', strtotime($ps['tanggal_pesan'])); ?></td>
            <td><?php echo formatRupiah($ps['total_harga']); ?></td>
            <td><?php echo sanitize($ps['metode_pembayaran']); ?></td>
            <td><span class="badge bg-<?php echo $st[0]; ?>"><?php echo $st[1]; ?></span></td>
            <td>
                <?php if ($ps['status'] === 'menunggu_pembayaran' && $ps['metode_pembayaran'] !== 'COD'): ?>
                    <a href="<?php echo base_url('pages/pembayaran.php?pesanan_id=' . $ps['id']); ?>" class="btn btn-sm btn-brand">Bayar</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
