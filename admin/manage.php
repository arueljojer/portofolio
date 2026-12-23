<?php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';
require_admin();

$type = $_GET['type'] ?? 'pengalaman';
$schemas = array(
    'profil' => array(
        'table' => 'profil',
        'title' => 'Profil',
        'fields' => array(
            'nama' => 'Nama',
            'tagline' => 'Tagline (Beranda)',
            'deskripsi' => 'Deskripsi (Tentang Saya)',
            'no_wa' => 'No. WhatsApp (misal: 081234567890)',
            'maps_url' => 'Tautan Google Maps (opsional)',
            'foto' => 'Foto Beranda (opsional)',
            'foto_tentang' => 'Foto Tentang Saya (opsional)'
        )
    ),
    'kategori_galeri' => array(
        'table' => 'kategori_galeri',
        'title' => 'Kategori Galeri',
        'fields' => array('nama' => 'Nama kategori')
    ),
    'pengalaman' => array(
        'table' => 'pengalaman',
        'title' => 'Pengalaman',
        'fields' => array(
            'jenis' => 'Jenis',
            'judul' => 'Judul',
            'subjudul' => 'Subjudul',
            'deskripsi' => 'Deskripsi',
            'urutan' => 'Urutan',
            'aktif' => 'Aktif (1/0)'
        )
    ),
    'galeri' => array(
        'table' => 'galeri',
        'title' => 'Galeri',
        'fields' => array(
            'kategori_id' => 'ID Kategori',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'gambar' => 'Gambar (opsional saat edit)',
            'urutan' => 'Urutan',
            'aktif' => 'Aktif (1/0)'
        )
    ),
    'sertifikat' => array(
        'table' => 'sertifikat',
        'title' => 'Sertifikat',
        'fields' => array(
            'kategori' => 'Kategori',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'gambar' => 'Gambar (opsional saat edit)',
            'urutan' => 'Urutan',
            'aktif' => 'Aktif (1/0)'
        )
    ),
    'proyek' => array(
        'table' => 'proyek',
        'title' => 'Proyek',
        'fields' => array(
            'inisial' => 'Inisial',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'tautan' => 'URL proyek',
            'gambar' => 'Gambar (opsional saat edit)',
            'urutan' => 'Urutan',
            'aktif' => 'Aktif (1/0)'
        )
    ),
    'keahlian' => array(
        'table' => 'keahlian',
        'title' => 'Keahlian Teknis',
        'fields' => array(
            'ikon' => 'Ikon / Singkatan (misal: PHP, </>, JS)',
            'nama' => 'Nama Keahlian',
            'deskripsi' => 'Keterangan Singkat',
            'sorot' => 'Sorotan Cyan (1 = ya, 0 = tidak)',
            'urutan' => 'Urutan',
            'aktif' => 'Aktif (1/0)'
        )
    ),
    'layanan' => array(
        'table' => 'layanan',
        'title' => 'Layanan & Aktivitas',
        'fields' => array(
            'ikon' => 'Pilihan Ikon',
            'judul' => 'Judul Layanan / Aktivitas',
            'deskripsi' => 'Deskripsi',
            'urutan' => 'Urutan',
            'aktif' => 'Aktif (1/0)'
        )
    ),
    'pesan' => array(
        'table' => 'pesan',
        'title' => 'Pesan Pengunjung',
        'fields' => array('nama' => 'Nama', 'email' => 'Email', 'isi' => 'Isi pesan')
    ),
    'komentar' => array(
        'table' => 'komentar',
        'title' => 'Komentar',
        'fields' => array('nama' => 'Nama', 'isi' => 'Komentar', 'status' => 'Status: pending/approved/rejected')
    )
);

if (!isset($schemas[$type])) {
    die('Modul tidak ditemukan.');
}

$s = $schemas[$type];
$table = $s['table'];
$readOnlyTypes = array('pesan', 'komentar');
$message = '';
$valid = true;

if (isset($_GET['ajax_pending'])) {
    header('Content-Type: application/json; charset=utf-8');
    $pRow = db_one($conn, "SELECT COUNT(*) AS n FROM komentar WHERE status='pending'");
    echo json_encode(array('pending' => (int)($pRow['n'] ?? 0)));
    exit;
}

$galeriCategories = $type === 'galeri'
    ? db_all($conn, "SELECT id,nama FROM kategori_galeri ORDER BY nama ASC")
    : array();
$submittedValues = null;

if (isset($_GET['delete']) && ctype_digit($_GET['delete']) && $type !== 'profil') {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM `$table` WHERE id=$id");
    header('Location: manage.php?type=' . $type . '&deleted=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check() && $type === 'komentar') {
    $aksi = $_POST['aksi_komentar'] ?? '';
    if ($aksi === 'setujui' && ctype_digit((string)($_POST['id'] ?? ''))) {
        $id = (int)$_POST['id'];
        $st = $conn->prepare("UPDATE komentar SET status='approved' WHERE id=?");
        $st->bind_param('i', $id);
        $st->execute();
        $st->close();
        header('Location: manage.php?type=komentar&approved=1');
        exit;
    }
    if ($aksi === 'setujui_semua') {
        $conn->query("UPDATE komentar SET status='approved' WHERE status='pending'");
        $jumlah = (int)$conn->affected_rows;
        header('Location: manage.php?type=komentar&approved_all=' . $jumlah);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    if (in_array($type, $readOnlyTypes)) {
        $valid = false;
        $message = 'Pesan pengunjung dan komentar tidak dapat ditambah atau diedit.';
    } else {
    $id = (int)($_POST['id'] ?? 0);
    $existing = null;
    if ($type === 'profil') {
        $existing = db_one($conn, "SELECT * FROM profil ORDER BY id LIMIT 1");
    } elseif ($id > 0) {
        $existing = db_one($conn, "SELECT * FROM `$table` WHERE id=$id");
    }

    $vals = array();
    foreach ($s['fields'] as $field => $label) {
        $vals[$field] = trim($_POST[$field] ?? '');
    }

    $uploadMap = array(
        'foto' => 'profil',
        'foto_tentang' => 'profil',
        'gambar' => ($type === 'sertifikat' ? 'sertifikat' : ($type === 'proyek' ? 'proyek' : 'galeri'))
    );

    foreach ($uploadMap as $field => $folder) {
        if (!isset($s['fields'][$field])) {
            continue;
        }
        if (!empty($_FILES[$field]['name'])) {
            $uploaded = upload_image($field, $folder);
            if ($uploaded) {
                $vals[$field] = $uploaded;
            } else {
                $valid = false;
                $message = 'Upload gambar gagal. Pastikan format JPG/PNG/WEBP dan ukuran maksimal 5 MB.';
            }
        } elseif ($existing && isset($existing[$field])) {
            $vals[$field] = (string)$existing[$field];
        }
    }

    if (isset($s['fields']['aktif']) && $vals['aktif'] === '') {
        $vals['aktif'] = '1';
    }
    if (isset($s['fields']['sorot']) && $vals['sorot'] === '') {
        $vals['sorot'] = '0';
    }
    if (isset($s['fields']['urutan']) && $vals['urutan'] === '') {
        $vals['urutan'] = '0';
    }

    if ($valid && $type === 'galeri') {
        $categoryId = $vals['kategori_id'];
        if ($categoryId === '') {
            $vals['kategori_id'] = null;
        } elseif (!ctype_digit($categoryId) || (int)$categoryId < 1 || !db_one($conn, "SELECT id FROM kategori_galeri WHERE id=" . (int)$categoryId)) {
            $valid = false;
            $message = 'Kategori tidak valid. Pilih kategori yang tersedia atau Tanpa kategori.';
        }
    }

    if (!$valid) {
        $submittedValues = $vals;
        $submittedValues['id'] = $id;
    } elseif ($type === 'profil') {
        if ($existing) {
            $sets = array();
            foreach ($vals as $k => $v) {
                $sets[] = "`$k`=?";
            }
            $sql = "UPDATE profil SET " . implode(',', $sets) . " WHERE id=?";
            $st = $conn->prepare($sql);
            $types = str_repeat('s', count($vals)) . 'i';
            $args = array_values($vals);
            $args[] = (int)$existing['id'];
            $st->bind_param($types, ...$args);
            $st->execute();
            $st->close();
        } else {
            $cols = array_keys($vals);
            $sql = "INSERT INTO profil(`" . implode('`,`', $cols) . "`) VALUES(" . implode(',', array_fill(0, count($cols), '?')) . ")";
            $st = $conn->prepare($sql);
            $args = array_values($vals);
            $st->bind_param(str_repeat('s', count($args)), ...$args);
            $st->execute();
            $st->close();
        }
        $message = 'Profil disimpan.';
    } elseif ($id) {
        $sets = array();
        foreach ($vals as $k => $v) {
            $sets[] = "`$k`=?";
        }
        $sql = "UPDATE `$table` SET " . implode(',', $sets) . " WHERE id=?";
        $st = $conn->prepare($sql);
        $types = str_repeat('s', count($vals)) . 'i';
        $args = array_values($vals);
        $args[] = $id;
        $st->bind_param($types, ...$args);
        $st->execute();
        $st->close();
        $message = 'Data diperbarui.';
    } else {
        $cols = array_keys($vals);
        $sql = "INSERT INTO `$table`(`" . implode('`,`', $cols) . "`) VALUES(" . implode(',', array_fill(0, count($cols), '?')) . ")";
        $st = $conn->prepare($sql);
        $args = array_values($vals);
        $st->bind_param(str_repeat('s', count($args)), ...$args);
        $st->execute();
        $st->close();
        $message = 'Data ditambahkan.';
    }
    }
}

$edit = null;
if (!in_array($type, $readOnlyTypes) && isset($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $edit = db_one($conn, "SELECT * FROM `$table` WHERE id=" . (int)$_GET['edit']);
}
if ($type === 'profil' && !$edit) {
    $edit = db_one($conn, "SELECT * FROM profil ORDER BY id LIMIT 1");
}
if ($submittedValues !== null) {
    $edit = $submittedValues;
}
$rows = db_all($conn, "SELECT * FROM `$table` ORDER BY id DESC LIMIT 200");
$pendingKomentarRow = db_one($conn, "SELECT COUNT(*) AS n FROM komentar WHERE status='pending'");
$pendingKomentar = (int)($pendingKomentarRow['n'] ?? 0);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($s['title'])?></title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="../assets/css/admin-theme.css?v=<?=filemtime(dirname(__DIR__) . '/assets/css/admin-theme.css')?>">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <h2>ARUL<span>ADMIN</span></h2>
        <a href="index.php">Dashboard</a>
        <?php foreach ($schemas as $key => $sc): ?>
        <a class="<?=($key === $type ? 'active' : '')?>" href="manage.php?type=<?=$key?>">
            <span><?=e($sc['title'])?></span>
            <?php if ($key === 'komentar' && $pendingKomentar > 0): ?>
            <span class="nav-badge js-pending-badge"><?=$pendingKomentar?></span>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="admin-main">
        <div class="topbar">
            <div>
                <small>KELOLA KONTEN</small>
                <h1><?=e($s['title'])?></h1>
            </div>
            <a href="../index.php" target="_blank">Lihat Website ↗</a>
        </div>

        <?php if (!in_array($type, $readOnlyTypes)): ?>
        <section class="panel">
            <h2><?=($edit ? 'Edit' : 'Tambah')?> <?=e($s['title'])?></h2>
            <form method="post" enctype="multipart/form-data" class="admin-form">
                <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
                <input type="hidden" name="id" value="<?=e($edit['id'] ?? '')?>">

                <?php foreach ($s['fields'] as $field => $label): ?>
                <label>
                    <?=e($label)?>
                    <?php if (in_array($field, array('deskripsi', 'isi'))): ?>
                        <textarea name="<?=e($field)?>" rows="3"><?=e($edit[$field] ?? '')?></textarea>
                    <?php elseif ($type === 'galeri' && $field === 'kategori_id'): ?>
                        <select name="kategori_id">
                            <option value="">Tanpa kategori</option>
                            <?php foreach ($galeriCategories as $category): ?>
                            <option value="<?=e($category['id'])?>" <?=((string)($edit['kategori_id'] ?? '') === (string)$category['id'] ? 'selected' : '')?>><?=e($category['nama'])?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif ($type === 'layanan' && $field === 'ikon'): ?>
                        <?php
                        $layananIcons = array(
                            'web' => 'Web / Pemrograman',
                            'desain' => 'Desain Antarmuka',
                            'pramuka' => 'Pramuka / Alam',
                            'panahan' => 'Panahan / Memanah',
                            'mobile' => 'Aplikasi / Perangkat',
                            'data' => 'Basis Data / Sistem',
                            'kolaborasi' => 'Kolaborasi / Tim'
                        );
                        $selectedIcon = $edit['ikon'] ?? 'web';
                        ?>
                        <select name="ikon">
                            <?php foreach ($layananIcons as $iconKey => $iconLabel): ?>
                            <option value="<?=e($iconKey)?>" <?=($selectedIcon === $iconKey ? 'selected' : '')?>><?=e($iconLabel)?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif (in_array($field, array('gambar', 'foto', 'foto_tentang'))): ?>
                        <input type="hidden" name="<?=e($field)?>" value="<?=e($edit[$field] ?? '')?>">
                        <input type="file" name="<?=e($field)?>" accept="image/jpeg,image/png,image/webp">
                        <?php if (!empty($edit[$field])): ?>
                        <img src="../<?=e($edit[$field])?>" alt="<?=e($label)?>" style="width:72px;height:72px;object-fit:cover;border-radius:10px;margin-top:6px;border:1px solid #cbd5e1;">
                        <?php endif; ?>
                        <small>Opsional — kosongkan jika tidak ingin mengganti foto. (JPG/PNG/WEBP, maks 5 MB<?php if (!empty($edit[$field])): ?> · saat ini: <?=e($edit[$field])?><?php endif; ?>)</small>
                    <?php else: ?>
                        <input name="<?=e($field)?>" value="<?=e($edit[$field] ?? '')?>" <?=($field === 'aktif' ? 'placeholder="1"' : ($field === 'no_wa' ? 'placeholder="081234567890"' : ($field === 'maps_url' ? 'placeholder="https://maps.app.goo.gl/..."' : '')))?>>
                    <?php endif; ?>
                </label>
                <?php endforeach; ?>

                <button type="submit">Simpan</button>
                <?php if ($edit && $type !== 'profil'): ?>
                <a href="manage.php?type=<?=$type?>">Batal</a>
                <?php endif; ?>
            </form>
        </section>
        <?php endif; ?>

        <section class="panel">
            <div class="panel-header-row">
                <h2>Daftar Data</h2>
                <?php if ($type === 'komentar' && $pendingKomentar > 0): ?>
                <form method="post" class="inline-action-form js-approve-all-form">
                    <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
                    <input type="hidden" name="aksi_komentar" value="setujui_semua">
                    <button type="submit" class="btn-approve-all">✓ Setujui Semua (<?=$pendingKomentar?>)</button>
                </form>
                <?php endif; ?>
            </div>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <?php foreach ($s['fields'] as $field => $label): ?>
                        <th><?=e($label)?></th>
                        <?php endforeach; ?>
                        <th>Aksi</th>
                    </tr>
                    <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?=e($r['id'])?></td>
                        <?php foreach ($s['fields'] as $field => $label): ?>
                        <td><?=e(mb_strimwidth((string)($r[$field] ?? ''), 0, 65, '…'))?></td>
                        <?php endforeach; ?>
                        <td>
                            <div class="action-group">
                            <?php if ($type === 'komentar' && ($r['status'] ?? '') !== 'approved'): ?>
                            <form method="post" class="inline-action-form">
                                <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
                                <input type="hidden" name="aksi_komentar" value="setujui">
                                <input type="hidden" name="id" value="<?=e($r['id'])?>">
                                <button type="submit" class="btn-action-approve">Setujui</button>
                            </form>
                            <?php endif; ?>
                            <?php if (!in_array($type, $readOnlyTypes)): ?>
                            <a href="manage.php?type=<?=$type?>&edit=<?=$r['id']?>">Edit</a>
                            <?php endif; ?>
                            <?php if ($type !== 'profil'): ?>
                            <a class="js-hapus-data" href="manage.php?type=<?=$type?>&delete=<?=$r['id']?>">Hapus</a>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </section>
    </main>
</div>
<script src="../assets/js/sweetalert2.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Swal) return;

    document.querySelectorAll('.js-hapus-data').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            var targetUrl = link.getAttribute('href');
            Swal.fire({
                title: 'Hapus data ini?',
                text: 'Data yang sudah dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                buttonsStyling: false,
                customClass: {
                    popup: 'swal-admin',
                    confirmButton: 'swal-btn-danger',
                    cancelButton: 'swal-btn-cancel'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = targetUrl;
                }
            });
        });
    });

    var approveAllForm = document.querySelector('.js-approve-all-form');
    if (approveAllForm) {
        approveAllForm.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Setujui semua komentar?',
                text: 'Semua komentar yang menunggu akan langsung tampil di halaman website.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Setujui Semua',
                cancelButtonText: 'Batal',
                buttonsStyling: false,
                customClass: {
                    popup: 'swal-admin',
                    confirmButton: 'swal-btn-primary',
                    cancelButton: 'swal-btn-cancel'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    approveAllForm.submit();
                }
            });
        });
    }

    <?php if ($message): ?>
    Swal.fire({
        icon: <?=json_encode($valid ? 'success' : 'error')?>,
        title: <?=json_encode($valid ? 'Berhasil' : 'Gagal')?>,
        text: <?=json_encode($message)?>,
        confirmButtonText: 'OK',
        buttonsStyling: false,
        customClass: {
            popup: 'swal-admin',
            confirmButton: 'swal-btn-primary'
        }
    });
    <?php elseif (!empty($_GET['approved'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Komentar Disetujui',
        text: 'Komentar sekarang sudah tampil di halaman portofolio.',
        confirmButtonText: 'OK',
        buttonsStyling: false,
        customClass: {
            popup: 'swal-admin',
            confirmButton: 'swal-btn-primary'
        }
    });
    if (window.history) {
        window.history.replaceState({}, document.title, 'manage.php?type=' + <?=json_encode($type)?>);
    }
    <?php elseif (isset($_GET['approved_all'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Semua Disetujui',
        text: <?=json_encode(((int)$_GET['approved_all']) . ' komentar menunggu berhasil disetujui.')?>,
        confirmButtonText: 'OK',
        buttonsStyling: false,
        customClass: {
            popup: 'swal-admin',
            confirmButton: 'swal-btn-primary'
        }
    });
    if (window.history) {
        window.history.replaceState({}, document.title, 'manage.php?type=' + <?=json_encode($type)?>);
    }
    <?php elseif (!empty($_GET['deleted'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Terhapus',
        text: 'Data berhasil dihapus.',
        confirmButtonText: 'OK',
        buttonsStyling: false,
        customClass: {
            popup: 'swal-admin',
            confirmButton: 'swal-btn-primary'
        }
    });
    if (window.history) {
        window.history.replaceState({}, document.title, 'manage.php?type=' + <?=json_encode($type)?>);
    }
    <?php elseif ($pendingKomentar > 0 && $type !== 'komentar'): ?>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'info',
        title: <?=json_encode($pendingKomentar . ' komentar baru menunggu persetujuan')?>,
        showConfirmButton: true,
        confirmButtonText: 'Lihat',
        timer: 7000,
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
    <?php endif; ?>

    var lastPending = <?=$pendingKomentar?>;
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
