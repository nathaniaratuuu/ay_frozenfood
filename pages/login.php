<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Login';

if (isLoggedIn()) { header('Location: ' . base_url('index.php')); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . base_url($user['role'] === 'admin' ? 'admin/index.php' : 'index.php'));
        exit;
    } else {
        $error = 'Email atau password salah.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Login</h4>
            <?php if ($error): ?><div class="alert alert-danger py-2"><?php echo sanitize($error); ?></div><?php endif; ?>
            <form method="POST" novalidate>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <button type="submit" class="btn btn-brand w-100">Masuk</button>
            </form>
            <p class="text-center mt-3 mb-0">Belum punya akun? <a href="<?php echo base_url('pages/register.php'); ?>">Daftar di sini</a></p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
