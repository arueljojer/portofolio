<?php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $st = $conn->prepare("SELECT id,username,password_hash FROM admin WHERE username=? LIMIT 1");
    $st->bind_param('s', $u);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    $st->close();
    if ($row && password_verify($p, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_username'] = $row['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="../assets/css/admin-theme.css">
</head>
<body>
<main class="auth">
    <a href="../index.php">← Kembali ke website</a>
    <h1>Admin Portofolio</h1>
    <p>Masuk untuk mengelola konten website.</p>

    <?php if ($error): ?>
    <p class="alert"><?=e($error)?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Username
            <input name="username" required>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <button type="submit">Masuk</button>
    </form>

    <small>Belum ada akun? <a href="create_admin.php">Buat admin pertama</a></small>
</main>
<script src="../assets/js/sweetalert2.all.min.js"></script>
<?php if ($error): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal Masuk',
    text: <?=json_encode($error)?>,
    confirmButtonText: 'Coba Lagi',
    buttonsStyling: false,
    customClass: {
        popup: 'swal-admin',
        confirmButton: 'swal-btn-primary'
    }
});
</script>
<?php elseif (!empty($_GET['created'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Akun Dibuat',
    text: 'Akun admin berhasil dibuat. Silakan masuk.',
    confirmButtonText: 'OK',
    buttonsStyling: false,
    customClass: {
        popup: 'swal-admin',
        confirmButton: 'swal-btn-primary'
    }
});
</script>
<?php endif; ?>
</body>
</html>
