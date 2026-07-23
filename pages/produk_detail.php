<?php
require_once __DIR__ . '/../includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.kategori_id = k.id WHERE p.id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) { header('Location: ' . base_url('pages/produk_list.php')); exit; }

$pageTitle = $produk['nama_produk'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    requireLogin();
    $jumlah = max(1, (int) $_POST['jumlah']);
    $stmt = $pdo->prepare("SELECT id, jumlah FROM keranjang WHERE user_id = ? AND produk_id = ?");
    $stmt->execute([$_SESSION['user_id'], $id]);
    $existing = $stmt->fetch();
    if ($existing) {
        $stmt = $pdo->prepare("UPDATE keranjang SET jumlah = jumlah + ? WHERE id = ?");
        $stmt->execute([$jumlah, $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO keranjang (user_id, produk_id, jumlah) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $id, $jumlah]);
    }
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Produk ditambahkan ke keranjang.'];
    header('Location: ' . base_url('pages/produk_detail.php?id=' . $id));
    exit;
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row g-4">
    <div class="col-md-5">
        <img src="<?php echo base_url('assets/img/' . sanitize($produk['gambar'])); ?>" onerror="this.src='https://placehold.co/500x400?text=Produk'" class="img-fluid rounded shadow-sm" alt="<?php echo sanitize($produk['nama_produk']); ?>">
    </div>
    <div class="col-md-7">
        <span class="badge category-badge mb-2"><?php echo sanitize($produk['nama_kategori'] ?? '-'); ?></span>
        <h3><?php echo sanitize($produk['nama_produk']); ?></h3>
        <h4 class="price-tag"><?php echo formatRupiah($produk['harga']); ?></h4>
        <p class="text-muted"><?php echo $produk['stok'] > 0 ? 'Stok tersedia: ' . $produk['stok'] : 'Stok habis'; ?></p>
        <p><?php echo nl2br(sanitize($produk['deskripsi'])); ?></p>

        <?php if ($produk['stok'] > 0): ?>
        <form method="POST" class="d-flex gap-2 align-items-center">
            <input type="number" name="jumlah" value="1" min="1" max="<?php echo $produk['stok']; ?>" class="form-control" style="width:100px">
            <button type="submit" name="tambah_keranjang" class="btn btn-brand"><i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang</button>
        </form>
        <?php else: ?>
            <button class="btn btn-secondary" disabled>Stok Habis</button>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
