<?php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';
require_admin();

$counts = array();
foreach (array('pengalaman', 'keahlian', 'layanan', 'galeri', 'sertifikat', 'proyek', 'pesan', 'komentar') as $t) {
    $r = db_one($conn, "SELECT COUNT(*) AS n FROM `$t`");
    $counts[$t] = $r['n'];
}
$pendingRow = db_one($conn, "SELECT COUNT(*) AS n FROM komentar WHERE status='pending'");
$pendingKomentar = (int)($pendingRow['n'] ?? 0);
$recent = db_all($conn, "SELECT * FROM pesan ORDER BY created_at DESC LIMIT 5");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="../assets/css/admin-theme.css?v=<?=filemtime(dirname(__DIR__) . '/assets/css/admin-theme.css')?>">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <h2>ARUL<span>ADMIN</span></h2>
        <a class="active" href="index.php">Dashboard</a>
        <a href="manage.php?type=profil">Profil</a>
        <a href="manage.php?type=pengalaman">Pengalaman</a>
        <a href="manage.php?type=keahlian">Keahlian</a>
        <a href="manage.php?type=layanan">Layanan</a>
        <a href="manage.php?type=galeri">Galeri</a>
        <a href="manage.php?type=sertifikat">Sertifikat</a>
        <a href="manage.php?type=proyek">Proyek</a>
        <a href="manage.php?type=pesan">Pesan</a>
        <a href="manage.php?type=komentar">
            <span>Komentar</span>
            <?php if ($pendingKomentar > 0): ?>
            <span class="nav-badge"><?=$pendingKomentar?></span>
            <?php endif; ?>
        </a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="admin-main">
        <div class="topbar">
            <div>
                <small>RINGKASAN</small>
                <h1>Dashboard</h1>
            </div>
            <a href="../index.php" target="_blank">Lihat Website ↗</a>
        </div>

        <p>Selamat datang, <?=e($_SESSION['admin_username'])?>. Kelola konten portofolio dari halaman ini.</p>

        <?php if ($pendingKomentar > 0): ?>
        <div class="alert-comment-banner">
            <div>
                <strong>Ada <?=$pendingKomentar?> komentar baru menunggu persetujuan</strong>
                <small>Komentar baru belum tampil di website sebelum Anda menyetujuinya.</small>
            </div>
            <a class="btn-banner-go" href="manage.php?type=komentar">Tinjau &amp; Setujui ›</a>
        </div>
        <?php endif; ?>

        <div class="stats">
            <?php foreach ($counts as $label => $num): ?>
            <div class="stat">
                <span><?=e(ucfirst($label))?></span>
                <strong><?=e($num)?></strong>
            </div>
            <?php endforeach; ?>
        </div>

        <section class="panel">
            <h2>Pesan Terbaru</h2>
            <?php if ($recent): ?>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                    </tr>
                    <?php foreach ($recent as $r): ?>
                    <tr>
                        <td><?=e($r['nama'])?></td>
                        <td><?=e($r['email'])?></td>
                        <td><?=e($r['isi'])?></td>
                        <td><?=e($r['created_at'])?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php else: ?>
            <p>Belum ada pesan.</p>
            <?php endif; ?>
        </section>
    </main>
</div>

<script src="../assets/js/sweetalert2.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Swal) return;

    var lastPending = <?=$pendingKomentar?>;
    if (lastPending > 0) {
        Swal.fire({
            icon: 'info',
            title: 'Ada Komentar Baru',
            text: lastPending + ' komentar pengunjung menunggu persetujuan Anda.',
            showCancelButton: true,
            confirmButtonText: 'Lihat Komentar',
            cancelButtonText: 'Nanti',
            buttonsStyling: false,
            customClass: {
                popup: 'swal-admin',
                confirmButton: 'swal-btn-primary',
                cancelButton: 'swal-btn-cancel'
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = 'manage.php?type=komentar';
            }
        });
    }

    setInterval(function () {
        fetch('manage.php?type=komentar&ajax_pending=1', { credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
                if (!data || typeof data.pending !== 'number') return;
                if (data.pending > lastPending) {
                    lastPending = data.pending;
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: data.pending + ' komentar baru masuk!',
                        showConfirmButton: true,
                        confirmButtonText: 'Buka Komentar',
                        timer: 8000,
                        timerProgressBar: true,
                        buttonsStyling: false,
                        customClass: {
                            popup: 'swal-admin',
                            confirmButton: 'swal-btn-primary'
                        }
                    }).then(function (res) {
                        if (res.isConfirmed) {
                            window.location.href = 'manage.php?type=komentar';
                        }
                    });
                } else {
                    lastPending = data.pending;
                }
            })
            .catch(function () {});
    }, 8000);
});
</script>
</body>
</html>
