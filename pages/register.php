<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Daftar Akun';

if (isLoggedIn()) { header('Location: ' . base_url('index.php')); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    $no_hp = sanitize($_POST['no_hp'] ?? '');
    $alamat = sanitize($_POST['alamat'] ?? '');

    if (empty($nama) || empty($email) || empty($password)) $errors[] = 'Semua field wajib diisi.';
    if ($password !== $konfirmasi) $errors[] = 'Konfirmasi password tidak cocok.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, no_hp, alamat, role) VALUES (?, ?, ?, ?, ?, 'pelanggan')");
            $stmt->execute([$nama, $email, $hash, $no_hp, $alamat]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Registrasi berhasil! Silakan login.'];
            header('Location: ' . base_url('pages/login.php'));
            exit;
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Daftar Akun Baru</h4>
            <?php foreach ($errors as $e): ?>
                <div class="alert alert-danger py-2"><?php echo sanitize($e); ?></div>
            <?php endforeach; ?>
            <form method="POST" novalidate>
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"></textarea></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="konfirmasi" class="form-control" required></div>
                <button type="submit" class="btn btn-brand w-100">Daftar</button>
            </form>
            <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="<?php echo base_url('pages/login.php'); ?>">Login di sini</a></p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
