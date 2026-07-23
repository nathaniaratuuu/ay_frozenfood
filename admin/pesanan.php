<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pageTitle = 'Kelola Pesanan';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], (int) $_POST['pesanan_id']]);

    if ($_POST['status'] === 'diproses') {
        $stmt = $pdo->prepare("UPDATE pembayaran SET status_verifikasi = 'diverifikasi' WHERE pesanan_id = ?");
        $stmt->execute([(int) $_POST['pesanan_id']]);
    }
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Status pesanan diperbarui.'];
    header('Location: ' . base_url('admin/pesanan.php'));
    exit;
}

$pesananList = $pdo->query("
    SELECT p.*, u.nama, u.email,
    (SELECT bukti_transfer FROM pembayaran WHERE pesanan_id = p.id ORDER BY id DESC LIMIT 1) AS bukti_transfer
    FROM pesanan p JOIN users u ON p.user_id = u.id
    ORDER BY p.tanggal_pesan DESC
")->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h4 class="mb-4">Kelola Pesanan</h4>
<div class="card p-3">
<table class="table align-middle">
    <thead><tr><th>No</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Bukti Bayar</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($pesananList as $ps): ?>
        <tr>
            <td>#<?php echo $ps['id']; ?></td>
            <td><?php echo sanitize($ps['nama']); ?><br><small class="text-muted"><?php echo sanitize($ps['email']); ?></small></td>
            <td><?php echo date('d M Y H:i', strtotime($ps['tanggal_pesan'])); ?></td>
            <td><?php echo formatRupiah($ps['total_harga']); ?></td>
            <td>
                <?php if ($ps['bukti_transfer']): ?>
                    <a href="<?php echo base_url('uploads/' . $ps['bukti_transfer']); ?>" target="_blank">Lihat Bukti</a>
                <?php else: ?><span class="text-muted">-</span><?php endif; ?>
            </td>
            <td><span class="badge bg-secondary"><?php echo sanitize($ps['status']); ?></span></td>
            <td>
                <form method="POST" class="d-flex gap-1">
                    <input type="hidden" name="pesanan_id" value="<?php echo $ps['id']; ?>">
                    <select name="status" class="form-select form-select-sm">
                        <?php foreach (['menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan'] as $st): ?>
                            <option value="<?php echo $st; ?>" <?php echo $ps['status'] === $st ? 'selected' : ''; ?>><?php echo ucfirst(str_replace('_',' ',$st)); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-sm btn-brand">Simpan</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
