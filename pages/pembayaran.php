<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
$pageTitle = 'Pembayaran';

$pesananId = (int) ($_GET['pesanan_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM pesanan WHERE id = ? AND user_id = ?");
$stmt->execute([$pesananId, $_SESSION['user_id']]);
$pesanan = $stmt->fetch();

if (!$pesanan) { header('Location: ' . base_url('pages/pesanan_saya.php')); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['bukti_transfer'])) {
    $file = $_FILES['bukti_transfer'];
    $allowed = ['image/jpeg', 'image/png', 'image/jpg'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Gagal mengunggah file.';
    } elseif (!in_array($file['type'], $allowed)) {
        $errors[] = 'File harus berformat JPG atau PNG.';
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Ukuran file maksimal 2MB.';
    } else {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'bukti_' . $pesananId . '_' . time() . '.' . $ext;
        $target = __DIR__ . '/../uploads/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $stmt = $pdo->prepare("INSERT INTO pembayaran (pesanan_id, bukti_transfer, status_verifikasi) VALUES (?, ?, 'menunggu')");
            $stmt->execute([$pesananId, $filename]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.'];
            header('Location: ' . base_url('pages/pesanan_saya.php'));
            exit;
        } else {
            $errors[] = 'Gagal menyimpan file di server.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3">Pembayaran Pesanan #<?php echo $pesanan['id']; ?></h4>
            <p>Metode: <strong><?php echo sanitize($pesanan['metode_pembayaran']); ?></strong></p>
            <p>Total: <strong class="price-tag"><?php echo formatRupiah($pesanan['total_harga']); ?></strong></p>

            <?php if ($pesanan['metode_pembayaran'] !== 'COD'): ?>
                <?php foreach ($errors as $e): ?><div class="alert alert-danger py-2"><?php echo sanitize($e); ?></div><?php endforeach; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Upload Bukti Transfer</label>
                        <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Kirim Bukti Pembayaran</button>
                </form>
            <?php else: ?>
                <div class="alert alert-info">Pesanan COD — silakan bayar tunai saat barang diterima.</div>
                <a href="<?php echo base_url('pages/pesanan_saya.php'); ?>" class="btn btn-brand w-100">Lihat Pesanan Saya</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
