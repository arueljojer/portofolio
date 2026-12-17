<?php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';

$count = db_one($conn, "SELECT COUNT(*) AS total FROM admin");
$message = '';
if ((int)$count['total'] > 0) {
    die('Akun admin sudah dibuat. Halaman setup dikunci. <a href="login.php">Login</a>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (strlen($username) >= 3 && strlen($password) >= 10) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $conn->prepare("INSERT INTO admin(username,password_hash) VALUES(?,?)");
        $st->bind_param('ss', $username, $hash);
        if ($st->execute()) {
            header('Location: login.php?created=1');
            exit;
        }
        $message = 'Gagal membuat akun.';
    } else {
        $message = 'Username minimal 3 karakter dan password minimal 10 karakter.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Buat Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="../assets/css/admin-theme.css">
</head>
<body>
<main class="auth">
    <h1>Buat Admin Pertama</h1>
    <p>Halaman ini hanya tersedia sebelum akun admin dibuat.</p>

    <?php if ($message): ?>
    <p class="alert"><?=e($message)?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Username
            <input name="username" required>
        </label>
        <label>
            Password (minimal 10 karakter)
            <input type="password" name="password" required minlength="10">
        </label>
        <button type="submit">Buat Akun</button>
    </form>
</main>
<script src="../assets/js/sweetalert2.all.min.js"></script>
<?php if ($message): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: <?=json_encode($message)?>,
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
