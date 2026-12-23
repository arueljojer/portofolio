-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Des 2026 pada 08.55
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_portofolio_arul`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password_hash`, `created_at`) VALUES
(2, 'arul', '$2y$12$Co7Fg6IsiMCc5YEZX9lkgefnMdGdOm1bOQYnQlWq1L/U8Mx4n9c/m', '2026-12-12 03:48:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `judul` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `kategori_id`, `judul`, `deskripsi`, `gambar`, `urutan`, `aktif`, `created_at`) VALUES
(4, 2, 'lomba pioniring', 'lomba', 'uploads/galeri/edc14c099dcf21f5fc1af608.jpg', 0, 1, '2026-12-14 14:20:08'),
(5, 2, 'kemah', 'kemah', 'uploads/galeri/4c4061a38775c06391cb36f2.jpg', 0, 1, '2026-12-14 14:21:48'),
(6, 2, 'Melatih kefokusan', 'Latber Memanah', 'uploads/galeri/ab399ff07ffa18e6200c44c8.jpg', 0, 1, '2026-12-17 04:20:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_galeri`
--

CREATE TABLE `kategori_galeri` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_galeri`
--

INSERT INTO `kategori_galeri` (`id`, `nama`) VALUES
(1, 'Kegiatan'),
(2, 'Foto Kegiatan'),
(3, 'Sertifikat'),
(4, 'Proyek');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int(11) NOT NULL,
  `ikon` varchar(20) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `sorot` tinyint(1) DEFAULT 0,
  `urutan` int(11) DEFAULT 0,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keahlian`
--

INSERT INTO `keahlian` (`id`, `ikon`, `nama`, `deskripsi`, `sorot`, `urutan`, `aktif`, `created_at`) VALUES
(1, '</>', 'HTML5', 'Struktur Web Semantik', 0, 1, 1, '2026-12-14 14:50:43'),
(2, 'CSS', 'CSS3 & UI', 'Glassmorphism & Responsif', 1, 2, 1, '2026-12-14 14:50:43'),
(3, 'PHP', 'PHP Native', 'Backend & Autentikasi', 1, 3, 1, '2026-12-14 14:50:43'),
(4, 'SQL', 'MySQL', 'Relasi & Manajemen Data', 0, 4, 1, '2026-12-14 14:50:43'),
(5, 'JS', 'JavaScript', 'Interaktivitas Halaman', 0, 5, 1, '2026-12-14 14:50:43'),
(6, 'GIT', 'Git & GitHub', 'Version Control', 0, 6, 1, '2026-12-14 14:50:43'),
(8, '⚜', 'Kepramukaan', 'KMD & Pembinaan Gudep', 0, 8, 1, '2026-12-14 14:50:43'),
(11, 'xd', 'vb', 'jb,', 0, 0, 1, '2026-12-16 12:57:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentar`
--

CREATE TABLE `komentar` (
  `id` int(11) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `isi` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id` int(11) NOT NULL,
  `ikon` varchar(40) NOT NULL DEFAULT 'web',
  `judul` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id`, `ikon`, `judul`, `deskripsi`, `urutan`, `aktif`, `created_at`) VALUES
(3, 'pramuka', 'Pembinaan Pramuka', 'Berperan aktif dalam program Gugus Depan 1119, pelatihan KMD, serta kegiatan kepemimpinan di alam terbuka.', 3, 1, '2026-12-15 07:49:05'),
(6, 'panahan', 'Olahraga Memanah', 'Melatih fokus, ketenangan, dan ketepatan melalui aktivitas panahan serta kegiatan ekstrakurikuler.', 4, 1, '2026-12-17 04:02:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `institusi` varchar(180) NOT NULL,
  `jenjang` varchar(80) DEFAULT NULL,
  `tahun` varchar(40) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int(11) NOT NULL,
  `jenis` varchar(80) DEFAULT NULL,
  `judul` varchar(180) NOT NULL,
  `subjudul` varchar(180) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `jenis`, `judul`, `subjudul`, `deskripsi`, `urutan`, `aktif`, `created_at`) VALUES
(1, 'PENGALAMAN', 'Mengikuti Lomba', 'Kegiatan Pramuka', 'Menjadi salah satu pengalaman saya dalam mengikuti kegiatan dan pembelajaran di Pramuka.', 1, 1, '2026-12-11 14:59:29'),
(2, 'PENGALAMAN', 'Kegiatan Berkemah', 'Belajar di alam terbuka', 'Mendapat pengalaman mengikuti kegiatan perkemahan bersama anggota Pramuka lainnya.', 2, 1, '2026-12-11 14:59:29'),
(3, 'PENGALAMAN', 'Pembinaan Gugus Depan', 'Kwartir Daerah Jawa Timur · Pasuruan', 'Menambah wawasan tentang pengelolaan gugus depan, penyusunan program, dan pembinaan anggota agar kegiatan Pramuka berjalan lebih terarah.', 3, 1, '2026-12-11 14:59:29'),
(4, 'PELATIHAN', 'Kursus Mahir Dasar (KMD)', 'Kepramukaan', 'Mengikuti KMD untuk menambah bekal pengetahuan dan keterampilan dalam kegiatan serta pembinaan Pramuka.', 4, 1, '2026-12-11 14:59:29'),
(5, 'PENGEMBANGAN WEB', 'Mengembangkan Website', 'Perkuliahan Teknologi Informasi', 'Mengasah kemampuan membangun website melalui berbagai tugas, praktik, dan proyek selama perkuliahan.', 5, 1, '2026-12-11 14:59:29'),
(6, 'PANGKALAN', 'Sumber Baru Al-Falah', 'Gugus Depan 1119', 'Tempat saya menjadi bagian dari kegiatan dan pengalaman kepramukaan.', 6, 1, '2026-12-11 14:59:29'),
(8, 'Pengalaman', 'Teras Archery', 'Memanah', 'Meningkatkan ketepatan membidik, kontrol diri, dan ketahanan mental melalui latihan olahraga panahan secara konsisten.', 0, 1, '2026-12-14 14:48:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'instagram_url', ''),
(2, 'github_url', 'https://github.com/arueljojer'),
(3, 'email', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan`
--

CREATE TABLE `pesan` (
  `id` int(11) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `isi` text NOT NULL,
  `status` enum('baru','dibaca','dibalas') DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesan`
--

INSERT INTO `pesan` (`id`, `nama`, `email`, `isi`, `status`, `created_at`) VALUES
(2, 'Arul', 'alrulxz9@gmail.com', 'gjvhmcbee', 'baru', '2026-12-15 11:35:14'),
(3, 'Arul', 'alrulxz9@gmail.com', 'gjvhmcbee', 'baru', '2026-12-15 13:39:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil`
--

CREATE TABLE `profil` (
  `id` int(11) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `foto_tentang` varchar(255) DEFAULT NULL,
  `no_wa` varchar(30) DEFAULT NULL,
  `maps_url` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `profil`
--

INSERT INTO `profil` (`id`, `nama`, `tagline`, `deskripsi`, `foto`, `foto_tentang`, `no_wa`, `maps_url`, `updated_at`) VALUES
(1, 'Arul', 'Belajar di alam, bertumbuh bersama.', 'Saya berasal dari pangkalan Sumber Baru Al-Falah, Gugus Depan 1119. Saya telah mengikuti berbagai kegiatan Pramuka, mulai dari lomba dan perkemahan hingga pelatihan gugus depan Kwartir Daerah Jawa Timur. Melalui kegiatan-kegiatan tersebut, saya terus menambah pengalaman dan belajar hal baru bersama teman-teman Pramuka Dan saya juga anggota memanah yang dari club Teras Archery Dempo Timur Pasean di memanah saya juga pernah ikut Latber se-madura, Club saya juga pernah mengadakan Lomba yang dikemas dengan TERAK SONAR. Selain itu saya juga merupakan mahasiswa Teknologi Informasi yang tertarik mempelajari perkembangan teknologi dan pengembangan sistem berbasis digital. Selama menjalani perkuliahan, saya terus mengembangkan kemampuan melalui berbagai tugas, praktik, dan proyek. Saya percaya bahwa proses belajar, mencoba, dan berkreasi merupakan bagian penting dalam mengembangkan diri.', 'uploads/profil/bfca08866d5821d1d77927fc.png', 'uploads/profil/fc6ae50d39531c85d104b394.jpg', '085922499466', NULL, '2026-12-17 04:12:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek`
--

CREATE TABLE `proyek` (
  `id` int(11) NOT NULL,
  `inisial` varchar(20) DEFAULT NULL,
  `judul` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tautan` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `proyek`
--

INSERT INTO `proyek` (`id`, `inisial`, `judul`, `deskripsi`, `tautan`, `gambar`, `urutan`, `aktif`, `created_at`) VALUES
(1, 'BN', 'Bank Nilai', 'Proyek pengembangan web.', 'https://banknilai.my.id', NULL, 1, 1, '2026-12-11 14:59:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sertifikat`
--

CREATE TABLE `sertifikat` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `judul` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_galeri_kategori` (`kategori_id`);

--
-- Indeks untuk tabel `kategori_galeri`
--
ALTER TABLE `kategori_galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indeks untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `proyek`
--
ALTER TABLE `proyek`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sertifikat`
--
ALTER TABLE `sertifikat`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `kategori_galeri`
--
ALTER TABLE `kategori_galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `profil`
--
ALTER TABLE `profil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `proyek`
--
ALTER TABLE `proyek`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sertifikat`
--
ALTER TABLE `sertifikat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD CONSTRAINT `fk_galeri_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_galeri` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
