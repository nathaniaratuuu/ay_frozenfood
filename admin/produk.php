<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pageTitle = 'Kelola Produk';

// Hapus produk
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->execute([(int) $_GET['hapus']]);
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Produk berhasil dihapus.'];
    header('Location: ' . base_url('admin/produk.php'));
    exit;
}

$errors = [];
$editData = null;

// Tambah / Edit produk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama_produk']);
    $kategori_id = (int) $_POST['kategori_id'];
    $deskripsi = sanitize($_POST['deskripsi']);
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    $produkId = (int) ($_POST['produk_id'] ?? 0);
    $gambar = null;

    if (empty($nama) || $harga <= 0) $errors[] = 'Nama produk dan harga wajib diisi dengan benar.';

    if (!empty($_FILES['gambar']['name'])) {
        $file = $_FILES['gambar'];
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file['type'], $allowed)) {
            $errors[] = 'Gambar harus JPG/PNG.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $gambar = 'produk_' . time() . '.' . $ext;
            move_uploaded_file($file['tmp_name'], __DIR__ . '/../assets/img/' . $gambar);
        }
    }

    if (empty($errors)) {
        if ($produkId > 0) {
            if ($gambar) {
                $stmt = $pdo->prepare("UPDATE produk SET kategori_id=?, nama_produk=?, deskripsi=?, harga=?, stok=?, gambar=? WHERE id=?");
                $stmt->execute([$kategori_id, $nama, $deskripsi, $harga, $stok, $gambar, $produkId]);
            } else {
                $stmt = $pdo->prepare("UPDATE produk SET kategori_id=?, nama_produk=?, deskripsi=?, harga=?, stok=? WHERE id=?");
                $stmt->execute([$kategori_id, $nama, $deskripsi, $harga, $stok, $produkId]);
            }
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Produk berhasil diperbarui.'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$kategori_id, $nama, $deskripsi, $harga, $stok, $gambar ?? 'default.jpg']);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Produk berhasil ditambahkan.'];
        }
        header('Location: ' . base_url('admin/produk.php'));
        exit;
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $editData = $stmt->fetch();
}

$kategoriList = $pdo->query("SELECT * FROM kategori")->fetchAll();
$produkList = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.kategori_id = k.id ORDER BY p.id DESC")->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h4 class="mb-4">Kelola Produk</h4>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3">
            <h6 class="fw-bold mb-3"><?php echo $editData ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h6>
            <?php foreach ($errors as $e): ?><div class="alert alert-danger py-2"><?php echo sanitize($e); ?></div><?php endforeach; ?>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editData): ?><input type="hidden" name="produk_id" value="<?php echo $editData['id']; ?>"><?php endif; ?>
                <div class="mb-2"><label class="form-label">Nama Produk</label><input type="text" name="nama_produk" class="form-control" value="<?php echo sanitize($editData['nama_produk'] ?? ''); ?>" required></div>
                <div class="mb-2">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select">
                        <?php foreach ($kategoriList as $kat): ?>
                            <option value="<?php echo $kat['id']; ?>" <?php echo (($editData['kategori_id'] ?? '') == $kat['id']) ? 'selected' : ''; ?>><?php echo sanitize($kat['nama_kategori']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"><?php echo sanitize($editData['deskripsi'] ?? ''); ?></textarea></div>
                <div class="mb-2"><label class="form-label">Harga</label><input type="number" name="harga" class="form-control" value="<?php echo $editData['harga'] ?? ''; ?>" required></div>
                <div class="mb-2"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" value="<?php echo $editData['stok'] ?? 0; ?>" required></div>
                <div class="mb-3"><label class="form-label">Gambar Produk</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
                <button type="submit" class="btn btn-brand w-100"><?php echo $editData ? 'Simpan Perubahan' : 'Tambah Produk'; ?></button>
                <?php if ($editData): ?><a href="<?php echo base_url('admin/produk.php'); ?>" class="btn btn-outline-secondary w-100 mt-2">Batal Edit</a><?php endif; ?>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">Daftar Produk</h6>
            <table class="table table-sm align-middle">
                <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($produkList as $p): ?>
                    <tr>
                        <td><?php echo sanitize($p['nama_produk']); ?></td>
                        <td><?php echo sanitize($p['nama_kategori'] ?? '-'); ?></td>
                        <td><?php echo formatRupiah($p['harga']); ?></td>
                        <td><?php echo $p['stok']; ?></td>
                        <td>
                            <a href="?edit=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            <a href="?hapus=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus produk ini?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
