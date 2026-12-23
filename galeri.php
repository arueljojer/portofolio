<?php
require_once 'config/koneksi.php';
require_once 'includes/functions.php';

$profil = db_one($conn, "SELECT * FROM profil ORDER BY id ASC LIMIT 1");
if (!$profil) {
    $profil = array(
        'nama' => 'Arul',
        'tagline' => 'Belajar di alam, bertumbuh bersama.',
        'foto' => '',
        'deskripsi' => 'Saya adalah anggota Pramuka dan mahasiswa Teknologi Informasi Annuqoyah.'
    );
}
$githubUrl = setting($conn, 'github_url', 'https://github.com/arueljojer');
if (!$githubUrl) $githubUrl = 'https://github.com/arueljojer';
$instagramUrl = setting($conn, 'instagram_url', '');
$emailAddr = setting($conn, 'email', '');

$jenis = isset($_GET['jenis']) && is_string($_GET['jenis']) ? $_GET['jenis'] : '';
$halaman = array(
    'foto' => array(
        'judul' => 'Foto Kegiatan',
        'deskripsi' => 'Foto dan momen dari kegiatan Pramuka.',
        'label' => 'FOTO KEGIATAN'
    ),
    'kegiatan' => array(
        'judul' => 'Dokumentasi Kegiatan',
        'deskripsi' => 'Momen dan pengalaman dalam kegiatan Pramuka.',
        'label' => 'KEGIATAN'
    ),
    'sertifikat' => array(
        'judul' => 'Sertifikat',
        'deskripsi' => 'Sertifikat dan pencapaian yang telah diraih.',
        'label' => 'SERTIFIKAT'
    ),
    'proyek' => array(
        'judul' => 'Proyek Pilihan',
        'deskripsi' => 'Proyek digital yang pernah dikerjakan.',
        'label' => 'PROYEK'
    )
);

if (!isset($halaman[$jenis])) {
    header('Location: index.php#galeri');
    exit;
}

if ($jenis === 'kegiatan' || $jenis === 'foto') {
    $items = db_all($conn, "SELECT g.*, k.nama AS kategori FROM galeri g LEFT JOIN kategori_galeri k ON g.kategori_id=k.id WHERE g.aktif=1 ORDER BY g.urutan ASC, g.id DESC");
} elseif ($jenis === 'sertifikat') {
    $items = db_all($conn, "SELECT * FROM sertifikat WHERE aktif=1 ORDER BY urutan ASC, id DESC");
} else {
    $items = db_all($conn, "SELECT * FROM proyek WHERE aktif=1 ORDER BY urutan ASC, id DESC");
}

$pageTitle = $halaman[$jenis]['judul'];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($pageTitle)?> — Portofolio <?=e($profil['nama'])?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/portfolio-theme.css?v=<?=filemtime(__DIR__ . '/assets/css/portfolio-theme.css')?>">
</head>
<body>
<div class="ambient-canvas" aria-hidden="true">
    <span class="ambient-orb orb-hero"></span>
    <span class="ambient-orb orb-low"></span>
    <span class="ambient-grid"></span>
</div>

<header class="site-header" id="atas">
    <div class="header-inner">
        <?php $inisialBrand = strtoupper(substr(trim($profil['nama'] ?: 'AR'), 0, 2)); ?>
        <a class="brand" href="index.php">
            <span class="brand-mark"><?=e(substr($inisialBrand, 0, 1))?><em><?=e(substr($inisialBrand, 1, 1) ?: 'P')?></em></span>
            <span class="brand-text"><?=strtoupper(e($profil['nama']))?></span>
        </a>
        <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a href="index.php#beranda">Beranda</a>
            <a href="index.php#tentang">Tentang</a>
            <a href="index.php#layanan">Fokus</a>
            <a href="index.php#keahlian">Keahlian</a>
            <a href="index.php#galeri">Galeri</a>
            <a href="index.php#pengalaman">Pengalaman</a>
            <a href="index.php#komentar">Komentar</a>
            <a href="index.php#kontak">Kontak</a>
        </nav>
        <div class="header-actions">
            <a class="icon-pill" href="admin/login.php" aria-label="Panel Admin" title="Panel Admin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
            </a>
            <a class="nav-cta-pill" href="index.php#kontak">
                <span>Hubungi Saya</span>
                <span class="nav-cta-circle">›</span>
            </a>
        </div>
    </div>
</header>

<main class="gallery-detail-main section-wrap">
    <a class="gallery-detail-back" href="index.php#galeri">← Kembali ke galeri</a>
    <div class="gallery-detail-heading">
        <p class="section-kicker">PORTOFOLIO / <?=e($halaman[$jenis]['label'])?></p>
        <h1><?=e($halaman[$jenis]['judul'])?></h1>
        <p><?=e($halaman[$jenis]['deskripsi'])?></p>
        <span class="gallery-detail-count"><?=count($items)?> item</span>
    </div>

    <?php if ($items): ?>
    <div class="gallery-detail-grid">
        <?php foreach ($items as $index => $item): ?>
        <article class="gallery-detail-card">
            <div class="gallery-category-visual gallery-detail-visual">
                <?php if (!empty($item['gambar'])): ?>
                <img src="<?=e($item['gambar'])?>" alt="<?=e($item['judul'])?>" loading="lazy">
                <?php elseif ($jenis === 'proyek'): ?>
                <span class="gallery-detail-placeholder"><?=e($item['inisial'] ?: 'PROYEK')?></span>
                <?php else: ?>
                <span class="gallery-detail-placeholder">✳</span>
                <?php endif; ?>
            </div>
            <div class="gallery-category-info gallery-detail-info">
                <div>
                    <strong><?=e($item['judul'])?></strong>
                    <span><?=e(($jenis === 'kegiatan' || $jenis === 'foto') ? ($item['kategori'] ?: 'KEGIATAN') : ($jenis === 'sertifikat' ? ($item['kategori'] ?: 'SERTIFIKAT') : 'PROYEK'))?></span>
                </div>
                <?php if ($jenis === 'proyek' && !empty($item['tautan'])): ?>
                <a class="category-more" href="<?=e($item['tautan'])?>" target="_blank" rel="noopener" aria-label="Buka proyek <?=e($item['judul'])?>">↗</a>
                <?php else: ?>
                <span class="category-more"><?=str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT)?></span>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="dark-card gallery-detail-empty">
        <span>✳</span>
        <h2>Belum ada <?=e(strtolower($halaman[$jenis]['label']))?></h2>
        <p>Konten yang ditambahkan dan diaktifkan melalui admin akan tampil di halaman ini.</p>
    </div>
    <?php endif; ?>
</main>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-left">
            <span class="brand-mark"><?=e(substr($inisialBrand, 0, 1))?><em><?=e(substr($inisialBrand, 1, 1) ?: 'P')?></em></span>
            <span>© <?=date('Y')?> <?=e($profil['nama'] ?? 'Arul')?> Portofolio</span>
        </div>
        <nav class="footer-nav">
            <a href="index.php#beranda">Beranda</a>
            <a href="index.php#tentang">Tentang</a>
            <a href="index.php#layanan">Fokus</a>
            <a href="index.php#keahlian">Keahlian</a>
            <a href="index.php#galeri">Galeri</a>
            <a href="index.php#pengalaman">Pengalaman</a>
            <a href="index.php#komentar">Komentar</a>
            <a href="index.php#kontak">Kontak</a>
        </nav>
        <a class="back-top-btn" href="#atas" aria-label="Kembali ke atas" title="Kembali ke atas">↑</a>
    </div>
</footer>
<script src="assets/js/main.js?v=<?=filemtime(__DIR__ . '/assets/js/main.js')?>"></script>
</body>
</html>
