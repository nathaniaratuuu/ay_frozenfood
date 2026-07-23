<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Daftar Produk';

$kategoriList = $pdo->query("SELECT * FROM kategori")->fetchAll();

$where = [];
$params = [];

if (!empty($_GET['kategori'])) {
    $where[] = 'p.kategori_id = ?';
    $params[] = (int) $_GET['kategori'];
}
if (!empty($_GET['q'])) {
    $where[] = 'p.nama_produk LIKE ?';
    $params[] = '%' . $_GET['q'] . '%';
}

$sql = "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.kategori_id = k.id";
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produkList = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Katalog Produk</h4>
    <form method="GET" class="d-flex gap-2">
        <?php if (!empty($_GET['kategori'])): ?><input type="hidden" name="kategori" value="<?php echo (int)$_GET['kategori']; ?>"><?php endif; ?>
        <input type="text" name="q" class="form-control" placeholder="Cari produk..." value="<?php echo sanitize($_GET['q'] ?? ''); ?>">
        <button class="btn btn-brand"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card p-3">
            <h6>Filter Kategori</h6>
            <a href="<?php echo base_url('pages/produk_list.php'); ?>" class="d-block mb-1 <?php echo empty($_GET['kategori']) ? 'fw-bold' : ''; ?>">Semua Kategori</a>
            <?php foreach ($kategoriList as $kat): ?>
                <a href="<?php echo base_url('pages/produk_list.php?kategori=' . $kat['id']); ?>" class="d-block mb-1 <?php echo (($_GET['kategori'] ?? '') == $kat['id']) ? 'fw-bold' : ''; ?>">
                    <?php echo sanitize($kat['nama_kategori']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-md-9">
        <div class="row g-4">
            <?php if (empty($produkList)): ?>
                <p class="text-muted">Produk tidak ditemukan.</p>
            <?php endif; ?>
            <?php foreach ($produkList as $p): ?>
                <div class="col-md-4">
                    <div class="card product-card">
                        <img src="<?php echo base_url('assets/img/' . sanitize($p['gambar'])); ?>" onerror="this.src='https://placehold.co/300x220?text=Produk'" alt="<?php echo sanitize($p['nama_produk']); ?>">
                        <div class="card-body">
                            <span class="badge category-badge mb-2"><?php echo sanitize($p['nama_kategori'] ?? '-'); ?></span>
                            <h6 class="card-title"><?php echo sanitize($p['nama_produk']); ?></h6>
                            <p class="price-tag mb-2"><?php echo formatRupiah($p['harga']); ?></p>
                            <a href="<?php echo base_url('pages/produk_detail.php?id=' . $p['id']); ?>" class="btn btn-brand btn-sm w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
