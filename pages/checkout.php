<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
$pageTitle = 'Checkout';

$stmt = $pdo->prepare("
    SELECT ke.id AS keranjang_id, ke.jumlah, p.id AS produk_id, p.nama_produk, p.harga, p.stok
    FROM keranjang ke JOIN produk p ON ke.produk_id = p.id
    WHERE ke.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

if (empty($items)) { header('Location: ' . base_url('pages/keranjang.php')); exit; }

$total = 0;
foreach ($items as $it) $total += $it['harga'] * $it['jumlah'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat = sanitize($_POST['alamat_kirim'] ?? '');
    $metode = sanitize($_POST['metode_pembayaran'] ?? '');

    if (empty($alamat) || empty($metode)) {
        $errors[] = 'Alamat dan metode pembayaran wajib diisi.';
    } else {
        // Cek stok
        foreach ($items as $it) {
            if ($it['jumlah'] > $it['stok']) {
                $errors[] = "Stok {$it['nama_produk']} tidak mencukupi.";
            }
        }
    }

    if (empty($errors)) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO pesanan (user_id, alamat_kirim, metode_pembayaran, total_harga, status) VALUES (?, ?, ?, ?, 'menunggu_pembayaran')");
            $stmt->execute([$_SESSION['user_id'], $alamat, $metode, $total]);
            $pesananId = $pdo->lastInsertId();

            foreach ($items as $it) {
                $subtotal = $it['harga'] * $it['jumlah'];
                $stmt = $pdo->prepare("INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$pesananId, $it['produk_id'], $it['jumlah'], $it['harga'], $subtotal]);

                $stmt = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
                $stmt->execute([$it['jumlah'], $it['produk_id']]);
            }

            $stmt = $pdo->prepare("DELETE FROM keranjang WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);

            $pdo->commit();
            header('Location: ' . base_url('pages/pembayaran.php?pesanan_id=' . $pesananId));
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Gagal membuat pesanan: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-4">Checkout</h4>
<div class="row g-4">
    <div class="col-md-7">
        <?php foreach ($errors as $e): ?><div class="alert alert-danger py-2"><?php echo sanitize($e); ?></div><?php endforeach; ?>
        <form method="POST">
            <div class="card p-3 mb-3">
                <label class="form-label fw-bold">Alamat Pengiriman</label>
                <textarea name="alamat_kirim" class="form-control" rows="3" required></textarea>
            </div>
            <div class="card p-3 mb-3">
                <label class="form-label fw-bold">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="form-select" required>
                    <option value="">-- Pilih metode --</option>
                    <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                    <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                    <option value="QRIS">QRIS</option>
                    <option value="COD">Bayar di Tempat (COD)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-brand w-100">Buat Pesanan</button>
        </form>
    </div>
    <div class="col-md-5">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">Ringkasan Pesanan</h6>
            <?php foreach ($items as $it): ?>
                <div class="d-flex justify-content-between small mb-2">
                    <span><?php echo sanitize($it['nama_produk']); ?> x<?php echo $it['jumlah']; ?></span>
                    <span><?php echo formatRupiah($it['harga'] * $it['jumlah']); ?></span>
                </div>
            <?php endforeach; ?>
            <hr>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total</span><span class="price-tag"><?php echo formatRupiah($total); ?></span>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
