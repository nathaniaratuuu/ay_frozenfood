<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
$pageTitle = 'Keranjang Belanja';

// Hapus item
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM keranjang WHERE id = ? AND user_id = ?");
    $stmt->execute([(int) $_GET['hapus'], $_SESSION['user_id']]);
    header('Location: ' . base_url('pages/keranjang.php'));
    exit;
}

// Update jumlah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['jumlah'] as $keranjangId => $jml) {
        $jml = max(1, (int) $jml);
        $stmt = $pdo->prepare("UPDATE keranjang SET jumlah = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$jml, (int) $keranjangId, $_SESSION['user_id']]);
    }
    header('Location: ' . base_url('pages/keranjang.php'));
    exit;
}

$stmt = $pdo->prepare("
    SELECT ke.id AS keranjang_id, ke.jumlah, p.id AS produk_id, p.nama_produk, p.harga, p.gambar, p.stok
    FROM keranjang ke JOIN produk p ON ke.produk_id = p.id
    WHERE ke.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as $it) $total += $it['harga'] * $it['jumlah'];

include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-4">Keranjang Belanja</h4>

<?php if (empty($items)): ?>
    <p class="text-muted">Keranjang kamu masih kosong. <a href="<?php echo base_url('pages/produk_list.php'); ?>">Yuk belanja dulu.</a></p>
<?php else: ?>
<form method="POST">
    <table class="table align-middle bg-white">
        <thead><tr><th>Produk</th><th>Harga</th><th style="width:120px">Jumlah</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td class="d-flex align-items-center gap-2">
                    <img src="<?php echo base_url('assets/img/' . sanitize($it['gambar'])); ?>" onerror="this.src='https://placehold.co/60x60'" width="50" height="50" style="object-fit:cover" class="rounded">
                    <?php echo sanitize($it['nama_produk']); ?>
                </td>
                <td><?php echo formatRupiah($it['harga']); ?></td>
                <td><input type="number" name="jumlah[<?php echo $it['keranjang_id']; ?>]" value="<?php echo $it['jumlah']; ?>" min="1" max="<?php echo $it['stok']; ?>" class="form-control form-control-sm"></td>
                <td><?php echo formatRupiah($it['harga'] * $it['jumlah']); ?></td>
                <td><a href="?hapus=<?php echo $it['keranjang_id']; ?>" class="text-danger" onclick="return confirm('Hapus produk ini dari keranjang?')"><i class="fa-solid fa-trash"></i></a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="d-flex justify-content-between align-items-center">
        <button type="submit" name="update" class="btn btn-outline-secondary">Update Keranjang</button>
        <div class="text-end">
            <h5>Total: <span class="price-tag"><?php echo formatRupiah($total); ?></span></h5>
            <a href="<?php echo base_url('pages/checkout.php'); ?>" class="btn btn-brand">Lanjut ke Checkout</a>
        </div>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
