<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pageTitle = 'Kelola Pelanggan';

$pelangganList = $pdo->query("
    SELECT u.*, COUNT(p.id) AS total_pesanan, COALESCE(SUM(p.total_harga),0) AS total_belanja
    FROM users u LEFT JOIN pesanan p ON u.id = p.user_id
    WHERE u.role = 'pelanggan'
    GROUP BY u.id ORDER BY u.created_at DESC
")->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h4 class="mb-4">Kelola Pelanggan</h4>
<div class="card p-3">
<table class="table align-middle">
    <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Total Pesanan</th><th>Total Belanja</th><th>Bergabung</th></tr></thead>
    <tbody>
    <?php foreach ($pelangganList as $pl): ?>
        <tr>
            <td><?php echo sanitize($pl['nama']); ?></td>
            <td><?php echo sanitize($pl['email']); ?></td>
            <td><?php echo sanitize($pl['no_hp'] ?? '-'); ?></td>
            <td><?php echo $pl['total_pesanan']; ?></td>
            <td><?php echo formatRupiah($pl['total_belanja']); ?></td>
            <td><?php echo date('d M Y', strtotime($pl['created_at'])); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
