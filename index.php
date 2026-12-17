<?php
require_once 'config/koneksi.php';
require_once 'includes/functions.php';

$profil = db_one($conn, "SELECT * FROM profil ORDER BY id ASC LIMIT 1");
if (!$profil) {
    $profil = array(
        'nama' => 'Arul',
        'tagline' => 'Belajar di alam, bertumbuh bersama.',
        'deskripsi' => 'Saya adalah anggota Pramuka dan mahasiswa Teknologi Informasi Annuqoyah.',
        'foto' => '',
        'foto_tentang' => ''
    );
}

$pengalaman = db_all($conn, "SELECT * FROM pengalaman WHERE aktif=1 ORDER BY urutan ASC, id DESC");
$keahlianList = db_all($conn, "SELECT * FROM keahlian WHERE aktif=1 ORDER BY urutan ASC, id ASC");
$layananList = db_all($conn, "SELECT * FROM layanan WHERE aktif=1 ORDER BY urutan ASC, id ASC");
$proyekList = db_all($conn, "SELECT * FROM proyek WHERE aktif=1 ORDER BY urutan ASC, id DESC");

$galeriCountRow = db_one($conn, "SELECT COUNT(*) AS total FROM galeri WHERE aktif=1");
$galeriCount = (int)($galeriCountRow['total'] ?? 0);
$sertifikatCountRow = db_one($conn, "SELECT COUNT(*) AS total FROM sertifikat WHERE aktif=1");
$sertifikatCount = (int)($sertifikatCountRow['total'] ?? 0);
$proyekCount = count($proyekList);

$galeriPreview = db_one($conn, "SELECT gambar FROM galeri WHERE aktif=1 AND gambar IS NOT NULL AND gambar<>'' ORDER BY urutan ASC, id DESC LIMIT 1");
$sertifikatPreview = db_one($conn, "SELECT gambar FROM sertifikat WHERE aktif=1 AND gambar IS NOT NULL AND gambar<>'' ORDER BY urutan ASC, id DESC LIMIT 1");
$proyekPreview = $proyekList ? $proyekList[0] : null;

$komentar = db_all($conn, "SELECT * FROM komentar WHERE status='approved' ORDER BY created_at DESC LIMIT 12");
$githubUrl = setting($conn, 'github_url', 'https://github.com/arueljojer');
if (!$githubUrl) $githubUrl = 'https://github.com/arueljojer';
$instagramUrl = setting($conn, 'instagram_url', '');
$emailAddr = setting($conn, 'email', '');
$noWaRaw = trim($profil['no_wa'] ?? '');
if ($noWaRaw === '') {
    $noWaRaw = trim(setting($conn, 'whatsapp', ''));
}
$waDigits = preg_replace('/\D+/', '', $noWaRaw);
if ($waDigits !== '' && strpos($waDigits, '0') === 0) {
    $waDigits = '62' . substr($waDigits, 1);
}
$waUrl = $waDigits !== '' ? 'https://wa.me/' . $waDigits : '';
$mapsUrl = trim($profil['maps_url'] ?? '');
if ($mapsUrl === '') {
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Sumber Baru Al-Falah');
}

$pesan_sukses = '';
$pesan_tipe = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pesan']) && csrf_check()) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $isi = trim($_POST['isi_pesan'] ?? '');
    if ($nama && filter_var($email, FILTER_VALIDATE_EMAIL) && $isi) {
        $st = $conn->prepare("INSERT INTO pesan(nama,email,isi) VALUES(?,?,?)");
        $st->bind_param('sss', $nama, $email, $isi);
        $st->execute();
        $st->close();
        $pesan_sukses = 'Pesan berhasil dikirim. Terima kasih!';
        $pesan_tipe = 'success';
    } else {
        $pesan_sukses = 'Mohon lengkapi nama, email yang valid, dan pesan.';
        $pesan_tipe = 'warning';
    }
}

$komentar_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar']) && csrf_check()) {
    $nama = trim($_POST['nama_komentar'] ?? '');
    $isi = trim($_POST['isi_komentar'] ?? '');
    if ($nama && $isi) {
        $st = $conn->prepare("INSERT INTO komentar(nama,isi,status) VALUES(?,?,'pending')");
        $st->bind_param('ss', $nama, $isi);
        $st->execute();
        $st->close();
        header('Location: index.php?komentar_terkirim=1#komentar');
        exit;
    }
    $komentar_error = 'Mohon isi nama dan komentar terlebih dahulu.';
}

$inisialBrand = strtoupper(substr(trim($profil['nama'] ?: 'AR'), 0, 2));
$pageTitle = 'Beranda';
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
        <a class="brand" href="index.php">
            <span class="brand-mark"><?=e(substr($inisialBrand, 0, 1))?><em><?=e(substr($inisialBrand, 1, 1) ?: 'P')?></em></span>
            <span class="brand-text"><?=strtoupper(e($profil['nama']))?></span>
        </a>
        <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Fokus</a>
            <a href="#keahlian">Keahlian</a>
            <a href="#galeri">Galeri</a>
            <a href="#pengalaman">Pengalaman</a>
            <a href="#komentar">Komentar</a>
            <a href="#kontak">Kontak</a>
        </nav>
        <div class="header-actions">
            <a class="icon-pill" href="admin/login.php" aria-label="Panel Admin" title="Panel Admin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
            </a>
            <a class="nav-cta-pill" href="#kontak">
                <span>Hubungi Saya</span>
                <span class="nav-cta-circle">›</span>
            </a>
        </div>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="section-wrap hero-section" id="beranda">
        <div class="hero-grid">
            <div>
                <p class="hero-eyebrow">Anggota Pramuka · Pemanah Teras Archery · Mahasiswa TI</p>
                <h1 class="hero-name"><?=e($profil['nama'])?></h1>
                <p class="hero-headline">
                    Mengabdi di Pramuka.<br>
                    Fokus di <span>Panahan &amp; Alam.</span>
                </p>
                <p class="hero-lead"><?=e($profil['tagline'] ?: 'Belajar di alam, bertumbuh bersama.')?> — Aktif di Pangkalan Sumber Baru Al-Falah Gugus Depan 1119 dan Teras Archery Dempo Timur Pasean.</p>
                <div class="hero-actions">
                    <a class="btn btn-orange" href="#pengalaman">Lihat Perjalanan →</a>
                    <a class="btn btn-outline" href="#galeri">Jelajahi Galeri</a>
                </div>
            </div>

            <div class="hero-right">
                <div class="hero-portrait-stage">
                    <div class="hero-portrait-inner">
                        <?php if (!empty($profil['foto'])): ?>
                        <img class="hero-photo" src="<?=e($profil['foto'])?>" alt="Foto <?=e($profil['nama'])?>" fetchpriority="high">
                        <?php else: ?>
                        <div class="hero-photo-fallback" aria-label="Foto profil belum tersedia">✳</div>
                        <?php endif; ?>
                    </div>
                    <div class="hero-status-bar">
                        <div class="hero-status-left">
                            <span class="status-dot"></span>
                            <div>
                                <!-- <small>Gugus Depan 1119</small> -->
                                <strong>Pramuka &amp; Archery</strong>
                            </div>
                        </div>
                        <!-- <span class="hero-status-tag">Sumber Baru Al-Falah</span> -->
                    </div>
                </div>

                <div class="hero-social-rail">
                    <a class="icon-pill" href="<?=e($githubUrl)?>" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.69-3.88-1.54-3.88-1.54-.52-1.33-1.28-1.69-1.28-1.69-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.69 0-1.26.45-2.29 1.19-3.09-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.05 11.05 0 0 1 5.8 0c2.21-1.49 3.18-1.18 3.18-1.18.63 1.59.23 2.76.11 3.05.74.8 1.19 1.83 1.19 3.09 0 4.42-2.69 5.39-5.26 5.68.41.36.78 1.06.78 2.14 0 1.55-.01 2.8-.01 3.18 0 .31.21.68.8.56A11.51 11.51 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5Z"/></svg>
                    </a>
                    <?php if ($instagramUrl): ?>
                    <a class="icon-pill" href="<?=e($instagramUrl)?>" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <?php endif; ?>
                    <a class="icon-pill" href="#galeri" aria-label="Galeri" title="Galeri">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    </a>
                    <a class="icon-pill" href="<?= $emailAddr ? 'mailto:' . e($emailAddr) : '#kontak' ?>" aria-label="Kontak" title="Hubungi Saya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat-item">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </span>
                <div>
                    <strong><?=count($pengalaman)?>+</strong>
                    <small>Catatan Perjalanan</small>
                </div>
            </div>
            <div class="hero-stat-item">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 7 9 18l-5-5"/></svg>
                </span>
                <div>
                    <strong><?=$proyekCount?>+</strong>
                    <small>Proyek Web</small>
                </div>
            </div>
            <div class="hero-stat-item">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-6 6"/></svg>
                </span>
                <div>
                    <strong><?=$galeriCount?>+</strong>
                    <small>Foto Kegiatan</small>
                </div>
            </div>
            <div class="hero-stat-item">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M12 13v5M8 21h8"/></svg>
                </span>
                <div>
                    <strong><?=$sertifikatCount?>+</strong>
                    <small>Sertifikat</small>
                </div>
            </div>
        </div>
    </section>

    <!-- About Me (2-Column Balanced Split) -->
    <section class="section-wrap" id="tentang">
        <div class="dark-card about-layout">
            <div class="about-media">
                <div class="about-photo-box">
                    <?php $fotoTentang = !empty($profil['foto_tentang']) ? $profil['foto_tentang'] : ($profil['foto'] ?? ''); ?>
                    <?php if (!empty($fotoTentang)): ?>
                    <img src="<?=e($fotoTentang)?>" alt="Potret <?=e($profil['nama'])?>">
                    <?php else: ?>
                    <div class="hero-photo-fallback">✳</div>
                    <?php endif; ?>
                </div>
                <div class="about-media-caption">
                    <span>★</span>
                    <div>
                        <small>Pangkalan</small>
                        <strong>Sumber Baru Al-Falah </strong>
                    </div>
                </div>
            </div>

            <div class="about-copy">
                <p class="section-kicker">Tentang Saya</p>
                <h2>Tumbuh bersama alam, fokus di setiap bidikan.</h2>
                <p><?=nl2br(e($profil['deskripsi']))?></p>
                <p class="about-signature">Salam Pramuka, · Teras Archery</p>

                <div class="about-highlights">
                    <div class="highlight-pill">
                        <i>⚜</i>
                        <span>Pramuka</span>
                    </div>
                    <div class="highlight-pill">
                        <i>◎</i>
                        <span>Archery</span>
                    </div>
                    <!-- <div class="highlight-pill">
                        <i>⛺</i>
                        <span>Perkemahan &amp; Pembinaan</span>
                    </div> -->
                    <div class="highlight-pill">
                        <i>⌘</i>
                        <span>Mahasiswa TI</span>
                    </div>
                </div>

                <a class="btn btn-outline btn-sm" href="#pengalaman">Pelajari Perjalanan →</a>
            </div>
        </div>
    </section>

    <!-- Services / Layanan & Aktivitas -->
    <section class="section-wrap" id="layanan">
        <div class="section-header-center">
            <p class="section-kicker">Bidang Fokus</p>
            <h2 class="section-title">Fokus &amp; Aktivitas Utama</h2>
        </div>
        <?php
        $layananSvg = array(
            'web' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 20h8M12 18v2M9 10l-2 2 2 2M15 10l2 2-2 2"/></svg>',
            'desain' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M9 21V9"/></svg>',
            'pramuka' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2v20M5 10c2.5-3 11.5-3 14 0M7 16c2-2 8-2 10 0"/></svg>',
            'mobile' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/></svg>',
            'data' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3"/></svg>',
            'kolaborasi' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14a5 5 0 0 1 5 6"/></svg>',
            'panahan' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/><path d="M20 4 12 12"/><path d="M16.5 4H20v3.5"/></svg>'
        );
        ?>
        <?php if ($layananList): ?>
        <div class="services-grid">
            <?php foreach ($layananList as $srv): ?>
            <article class="dark-card service-card">
                <div>
                    <div class="service-icon-box" style="margin-bottom: 16px;">
                        <?=$layananSvg[$srv['ikon']] ?? $layananSvg['web']?>
                    </div>
                    <h3><?=e($srv['judul'])?></h3>
                    <p><?=e($srv['deskripsi'])?></p>
                </div>
                <span class="service-arrow" aria-hidden="true">→</span>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="dark-card gallery-detail-empty">
            <span>✳</span>
            <h2>Belum ada layanan atau aktivitas</h2>
            <p>Layanan yang ditambahkan melalui panel admin akan tampil di sini.</p>
        </div>
        <?php endif; ?>
    </section>

    <!-- Technical Skills / Keahlian Teknis -->
    <section class="section-wrap" id="keahlian">
        <div class="section-header-center">
            <p class="section-kicker">Keterampilan &amp; Minat</p>
            <h2 class="section-title">Keahlian &amp; Kemampuan</h2>
        </div>
        <?php if ($keahlianList): ?>
        <div class="skills-grid">
            <?php foreach ($keahlianList as $skill): ?>
            <div class="skill-tile<?=!empty($skill['sorot']) ? ' is-highlight' : ''?>">
                <div class="skill-icon"><?=e($skill['ikon'] ?: '★')?></div>
                <strong><?=e($skill['nama'])?></strong>
                <?php if (!empty($skill['deskripsi'])): ?>
                <small><?=e($skill['deskripsi'])?></small>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="dark-card gallery-detail-empty">
            <span>✳</span>
            <h2>Belum ada keahlian</h2>
            <p>Keahlian yang ditambahkan melalui panel admin akan tampil di sini.</p>
        </div>
        <?php endif; ?>
    </section>

    <!-- Featured Projects & Gallery -->
    <section class="section-wrap" id="proyek">
        <div class="section-header-split">
            <div>
                <p class="section-kicker">Momen, Sertifikat &amp; Karya</p>
                <h2 class="section-title">Galeri &amp; Dokumentasi</h2>
            </div>
            <a class="btn btn-outline btn-sm" href="galeri.php?jenis=kegiatan">Foto Kegiatan ›</a>
        </div>

        <?php if ($proyekList): ?>
        <div class="projects-grid">
            <?php foreach ($proyekList as $proj): ?>
            <article class="dark-card project-card<?=count($proyekList) === 1 ? ' is-solo' : ''?>">
                <div class="project-thumb">
                    <?php if (!empty($proj['gambar'])): ?>
                    <img src="<?=e($proj['gambar'])?>" alt="<?=e($proj['judul'])?>" loading="lazy">
                    <?php else: ?>
                    <div class="project-mock">
                        <div class="mock-top">
                            <span class="mock-dots"><i></i><i></i><i></i></span>
                            <span><?=e($proj['tautan'] ? preg_replace('#^https?://#', '', $proj['tautan']) : 'portofolio.local')?></span>
                        </div>
                        <div class="mock-center">
                            <div>
                                <span>PROYEK WEB</span>
                                <strong><?=e($proj['judul'])?></strong>
                            </div>
                            <div class="mock-badge"><?=e($proj['inisial'] ?: 'WEB')?></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="project-body">
                    <div>
                        <h3><?=e($proj['judul'])?></h3>
                        <p><?=e($proj['deskripsi'] ?: 'Proyek pengembangan web berbasis teknologi modern.')?></p>
                        <div class="project-tags">
                            <span><?=e($proj['inisial'] ?: 'PROYEK')?></span>
                            <span>Pengembangan Web</span>
                        </div>
                    </div>
                    <?php if (!empty($proj['tautan'])): ?>
                    <a class="circle-arrow-btn" href="<?=e($proj['tautan'])?>" target="_blank" rel="noopener" aria-label="Buka <?=e($proj['judul'])?>">→</a>
                    <?php else: ?>
                    <a class="circle-arrow-btn" href="galeri.php?jenis=proyek" aria-label="Detail <?=e($proj['judul'])?>">→</a>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="gallery-category-grid" id="galeri">
            <a class="gallery-category-card" href="galeri.php?jenis=kegiatan">
                <div class="gallery-category-visual">
                    <span class="certificate-sheet sheet-one"></span>
                    <span class="certificate-sheet sheet-two"></span>
                    <span class="certificate-sheet sheet-three">
                        <?php if (!empty($galeriPreview['gambar'])): ?>
                        <img class="stack-content-preview" src="<?=e($galeriPreview['gambar'])?>" alt="" aria-hidden="true">
                        <?php else: ?>
                        <span class="stack-empty-glyph">✦</span>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="gallery-category-info">
                    <div>
                        <strong><?=$galeriCount?></strong>
                        <span>Foto Kegiatan</span>
                    </div>
                    <span class="category-more">↗</span>
                </div>
            </a>

            <a class="gallery-category-card" href="galeri.php?jenis=sertifikat">
                <div class="gallery-category-visual">
                    <span class="certificate-sheet sheet-one"></span>
                    <span class="certificate-sheet sheet-two"></span>
                    <span class="certificate-sheet sheet-three">
                        <?php if (!empty($sertifikatPreview['gambar'])): ?>
                        <img class="stack-content-preview" src="<?=e($sertifikatPreview['gambar'])?>" alt="" aria-hidden="true">
                        <?php else: ?>
                        <span class="stack-empty-glyph">★</span>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="gallery-category-info">
                    <div>
                        <strong><?=$sertifikatCount?></strong>
                        <span>Sertifikat</span>
                    </div>
                    <span class="category-more">↗</span>
                </div>
            </a>

            <a class="gallery-category-card" href="galeri.php?jenis=proyek">
                <div class="gallery-category-visual">
                    <span class="certificate-sheet sheet-one"></span>
                    <span class="certificate-sheet sheet-two"></span>
                    <span class="certificate-sheet sheet-three">
                        <?php if (!empty($proyekPreview['gambar'])): ?>
                        <img class="stack-content-preview" src="<?=e($proyekPreview['gambar'])?>" alt="" aria-hidden="true">
                        <?php elseif ($proyekPreview): ?>
                        <span class="stack-project-preview"><b><?=e($proyekPreview['judul'])?></b><i></i><i></i></span>
                        <?php else: ?>
                        <span class="stack-empty-glyph">⌘</span>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="gallery-category-info">
                    <div>
                        <strong><?=$proyekCount?></strong>
                        <span>Proyek</span>
                    </div>
                    <span class="category-more">↗</span>
                </div>
            </a>
        </div>
    </section>

    <!-- Work Process / Catatan Perjalanan -->
    <section class="section-wrap" id="pengalaman">
        <div class="section-header-center">
            <p class="section-kicker">Catatan Perjalanan</p>
            <h2 class="section-title">Pengalaman &amp; Proses Belajar</h2>
            <p class="section-sub">Dari kegiatan Pramuka dan latihan panahan di Teras Archery hingga belajar Teknologi Informasi, setiap langkah membentuk disiplin dan ketekunan.</p>
        </div>
        <?php if ($pengalaman): ?>
        <div class="process-rail">
            <?php foreach ($pengalaman as $index => $item): ?>
            <article class="dark-card process-card">
                <div class="process-top">
                    <span class="process-num"><?=str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT)?></span>
                    <span class="process-line" aria-hidden="true"></span>
                </div>
                <span class="process-tag"><?=e($item['jenis'])?></span>
                <h3><?=e($item['judul'])?></h3>
                <?php if (!empty($item['subjudul'])): ?>
                <p class="process-sub"><?=e($item['subjudul'])?></p>
                <?php endif; ?>
                <p class="process-desc"><?=e($item['deskripsi'])?></p>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="dark-card gallery-detail-empty">
            <span>✳</span>
            <h2>Belum ada catatan perjalanan</h2>
            <p>Pengalaman yang ditambahkan melalui panel admin akan ditampilkan di sini.</p>
        </div>
        <?php endif; ?>
    </section>

    <!-- Testimonials / Komentar Pengunjung -->
    <section class="section-wrap" id="komentar">
        <div class="section-header-center">
            <p class="section-kicker">Apresiasi &amp; Masukan</p>
            <h2 class="section-title">Komentar Pengunjung</h2>
        </div>

        <div class="dark-card comment-form-card">
            <div class="comment-form-head">
                <h3>Tinggalkan Komentar</h3>
                <p>Komentar akan tampil untuk semua pengunjung setelah disetujui admin</p>
            </div>
            <form class="comment-inline-form" method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
                <label class="field-group">
                    <span>Nama</span>
                    <input class="dark-input" name="nama_komentar" required placeholder="Masukkan nama Anda">
                </label>
                <label class="field-group">
                    <span>Komentar</span>
                    <input class="dark-input" name="isi_komentar" required placeholder="Tulis komentar atau sapaan...">
                </label>
                <button class="btn btn-orange" name="kirim_komentar" type="submit">Kirim Komentar</button>
            </form>

            <?php if ($komentar): ?>
            <div class="comment-list-wrap">
                <div class="comment-items">
                    <?php foreach ($komentar as $k): ?>
                    <article class="comment-item">
                        <div class="comment-item-head">
                            <b><?=e($k['nama'])?></b>
                            <small><?=e(date('d M Y', strtotime($k['created_at'])))?></small>
                        </div>
                        <p class="comment-item-body"><?=nl2br(e($k['isi']))?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact Split Card -->
    <section class="section-wrap" id="kontak">
        <div class="dark-card contact-split-card">
            <div class="contact-info-pane">
                <p class="section-kicker">Salam Pramuka</p>
                <h2>Mari terhubung dan bertukar pengalaman.</h2>
                <p>Terbuka untuk berdiskusi seputar kegiatan kepramukaan, olahraga panahan, maupun pengembangan teknologi informasi.</p>

                <div class="contact-meta-list">
                    <a class="contact-meta-item" href="<?=e($githubUrl)?>" target="_blank" rel="noopener">
                        <span>
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.69-3.88-1.54-3.88-1.54-.52-1.33-1.28-1.69-1.28-1.69-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.69 0-1.26.45-2.29 1.19-3.09-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.05 11.05 0 0 1 5.8 0c2.21-1.49 3.18-1.18 3.18-1.18.63 1.59.23 2.76.11 3.05.74.8 1.19 1.83 1.19 3.09 0 4.42-2.69 5.39-5.26 5.68.41.36.78 1.06.78 2.14 0 1.55-.01 2.8-.01 3.18 0 .31.21.68.8.56A11.51 11.51 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5Z"/></svg>
                        </span>
                        <div>github.com/arueljojer</div>
                    </a>
                    <?php if ($waUrl): ?>
                    <a class="contact-meta-item" href="<?=e($waUrl)?>" target="_blank" rel="noopener">
                        <span>
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.77 14.07c-.24.68-1.42 1.3-1.97 1.38-.5.08-1.14.11-1.84-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.29-5.06-4.49-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.6-.37.8-.37h.58c.19 0 .44-.07.69.53.24.6.83 2.07.9 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.31-.13.61.18.3.78 1.29 1.68 2.09 1.15 1.03 2.12 1.35 2.42 1.5.3.15.48.13.65-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.13.07.75-.17 1.43Z"/></svg>
                        </span>
                        <div>WhatsApp: <?=e($noWaRaw)?></div>
                    </a>
                    <?php else: ?>
                    <div class="contact-meta-item">
                        <span>
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.77 14.07c-.24.68-1.42 1.3-1.97 1.38-.5.08-1.14.11-1.84-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.29-5.06-4.49-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.6-.37.8-.37h.58c.19 0 .44-.07.69.53.24.6.83 2.07.9 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.31-.13.61.18.3.78 1.29 1.68 2.09 1.15 1.03 2.12 1.35 2.42 1.5.3.15.48.13.65-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.13.07.75-.17 1.43Z"/></svg>
                        </span>
                        <div>No. WhatsApp belum diisi (atur di Admin → Profil)</div>
                    </div>
                    <?php endif; ?>
                    <?php if ($emailAddr): ?>
                    <a class="contact-meta-item" href="mailto:<?=e($emailAddr)?>">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
                        </span>
                        <div><?=e($emailAddr)?></div>
                    </a>
                    <?php endif; ?>
                    <a class="contact-meta-item" href="<?=e($mapsUrl)?>" target="_blank" rel="noopener" title="Buka di Google Maps">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-6-5.5-6-10a6 6 0 1 1 12 0c0 4.5-6 10-6 10Z"/><circle cx="12" cy="11" r="2.2"/></svg>
                        </span>
                        <div>Sumber Baru Al-Falah · Gugus Depan 1119 ↗</div>
                    </a>
                </div>
            </div>

            <form class="glass-form" method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
                <div class="form-row-2">
                    <label class="field-group">
                        <span>Nama</span>
                        <input class="dark-input" name="nama" required placeholder="Nama Anda">
                    </label>
                    <label class="field-group">
                        <span>Email</span>
                        <input class="dark-input" type="email" name="email" required placeholder="Email Anda">
                    </label>
                </div>
                <label class="field-group">
                    <span>Pesan</span>
                    <textarea class="dark-input" name="isi_pesan" required rows="4" placeholder="Tulis pesan untuk berdiskusi atau berkolaborasi..."></textarea>
                </label>
                <button class="btn btn-orange contact-submit-btn" name="kirim_pesan" type="submit">Kirim Pesan ➤</button>
            </form>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-left">
            <span class="brand-mark"><?=e(substr($inisialBrand, 0, 1))?><em><?=e(substr($inisialBrand, 1, 1) ?: 'P')?></em></span>
            <span>© <?=date('Y')?> <?=e($profil['nama'] ?? 'Arul')?> Portofolio</span>
        </div>
        <nav class="footer-nav">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Fokus</a>
            <a href="#keahlian">Keahlian</a>
            <a href="#galeri">Galeri</a>
            <a href="#pengalaman">Pengalaman</a>
            <a href="#komentar">Komentar</a>
            <a href="#kontak">Kontak</a>
        </nav>
        <a class="back-top-btn" href="#atas" aria-label="Kembali ke atas" title="Kembali ke atas">↑</a>
    </div>
</footer>

<script src="assets/js/sweetalert2.all.min.js"></script>
<script src="assets/js/main.js?v=<?=filemtime(__DIR__ . '/assets/js/main.js')?>"></script>
<?php
$swalData = null;
if ($pesan_sukses !== '') {
    $swalData = array(
        'icon' => $pesan_tipe,
        'title' => $pesan_tipe === 'success' ? 'Pesan Terkirim' : 'Periksa Isian',
        'text' => $pesan_sukses
    );
} elseif (!empty($_GET['komentar_terkirim'])) {
    $swalData = array(
        'icon' => 'success',
        'title' => 'Komentar Terkirim',
        'text' => 'Komentar berhasil dikirim dan menunggu persetujuan admin. Terima kasih!'
    );
} elseif ($komentar_error !== '') {
    $swalData = array(
        'icon' => 'warning',
        'title' => 'Periksa Komentar',
        'text' => $komentar_error
    );
}
if ($swalData):
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.Swal) {
        Swal.fire({
            icon: <?=json_encode($swalData['icon'])?>,
            title: <?=json_encode($swalData['title'])?>,
            text: <?=json_encode($swalData['text'])?>,
            confirmButtonText: 'Tutup',
            buttonsStyling: false,
            customClass: {
                popup: 'swal-glass',
                confirmButton: 'swal-btn-cyan'
            }
        });
    }
    if (window.history && window.location.search.indexOf('komentar_terkirim=1') !== -1) {
        window.history.replaceState({}, document.title, window.location.pathname + window.location.hash);
    }
});
</script>
<?php endif; ?>
</body>
</html>
