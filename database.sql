CREATE DATABASE IF NOT EXISTS db_portofolio_arul CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_portofolio_arul;

CREATE TABLE IF NOT EXISTS admin (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS profil (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(120) NOT NULL,
 tagline VARCHAR(255) DEFAULT NULL,
 deskripsi TEXT,
 foto VARCHAR(255) DEFAULT NULL,
 foto_tentang VARCHAR(255) DEFAULT NULL,
 no_wa VARCHAR(30) DEFAULT NULL,
 maps_url VARCHAR(255) DEFAULT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pendidikan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 institusi VARCHAR(180) NOT NULL,
 jenjang VARCHAR(80),
 tahun VARCHAR(40),
 deskripsi TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pengalaman (
 id INT AUTO_INCREMENT PRIMARY KEY,
 jenis VARCHAR(80),
 judul VARCHAR(180) NOT NULL,
 subjudul VARCHAR(180),
 deskripsi TEXT,
 urutan INT DEFAULT 0,
 aktif TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori_galeri (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS galeri (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kategori_id INT NULL,
 judul VARCHAR(180) NOT NULL,
 deskripsi TEXT,
 gambar VARCHAR(255),
 urutan INT DEFAULT 0,
 aktif TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_galeri_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_galeri(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sertifikat (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kategori VARCHAR(100),
 judul VARCHAR(180) NOT NULL,
 deskripsi TEXT,
 gambar VARCHAR(255),
 urutan INT DEFAULT 0,
 aktif TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS proyek (
 id INT AUTO_INCREMENT PRIMARY KEY,
 inisial VARCHAR(20),
 judul VARCHAR(180) NOT NULL,
 deskripsi TEXT,
 tautan VARCHAR(255),
 gambar VARCHAR(255),
 urutan INT DEFAULT 0,
 aktif TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS keahlian (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ikon VARCHAR(20) NOT NULL,
 nama VARCHAR(120) NOT NULL,
 deskripsi VARCHAR(255) DEFAULT NULL,
 sorot TINYINT(1) DEFAULT 0,
 urutan INT DEFAULT 0,
 aktif TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS layanan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ikon VARCHAR(40) NOT NULL DEFAULT 'web',
 judul VARCHAR(180) NOT NULL,
 deskripsi TEXT,
 urutan INT DEFAULT 0,
 aktif TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pesan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL,
 isi TEXT NOT NULL,
 status ENUM('baru','dibaca','dibalas') DEFAULT 'baru',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS komentar (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(120) NOT NULL,
 isi TEXT NOT NULL,
 status ENUM('pending','approved','rejected') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pengaturan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 setting_key VARCHAR(100) NOT NULL UNIQUE,
 setting_value TEXT
) ENGINE=InnoDB;

INSERT INTO profil(nama,tagline,deskripsi) VALUES
('Arul','Belajar di alam, bertumbuh bersama.','Saya berasal dari pangkalan Sumber Baru Al-Falah, Gugus Depan 1119. Saya telah mengikuti berbagai kegiatan Pramuka, mulai dari lomba dan perkemahan hingga pelatihan gugus depan Kwartir Daerah Jawa Timur. Melalui kegiatan-kegiatan tersebut, saya terus menambah pengalaman dan belajar hal baru bersama teman-teman Pramuka. Selain itu saya juga merupakan mahasiswa Teknologi Informasi yang tertarik mempelajari perkembangan teknologi dan pengembangan sistem berbasis digital. Selama menjalani perkuliahan, saya terus mengembangkan kemampuan melalui berbagai tugas, praktik, dan proyek. Saya percaya bahwa proses belajar, mencoba, dan berkreasi merupakan bagian penting dalam mengembangkan diri.')
;

INSERT INTO pengalaman(jenis,judul,subjudul,deskripsi,urutan) VALUES
('PENGALAMAN','Mengikuti Lomba','Kegiatan Pramuka','Menjadi salah satu pengalaman saya dalam mengikuti kegiatan dan pembelajaran di Pramuka.',1),
('PENGALAMAN','Kegiatan Berkemah','Belajar di alam terbuka','Mendapat pengalaman mengikuti kegiatan perkemahan bersama anggota Pramuka lainnya.',2),
('PENGALAMAN','Pembinaan Gugus Depan','Kwartir Daerah Jawa Timur · Pasuruan','Menambah wawasan tentang pengelolaan gugus depan, penyusunan program, dan pembinaan anggota agar kegiatan Pramuka berjalan lebih terarah.',3),
('PELATIHAN','Kursus Mahir Dasar (KMD)','Kepramukaan','Mengikuti KMD untuk menambah bekal pengetahuan dan keterampilan dalam kegiatan serta pembinaan Pramuka.',4),
('PENGEMBANGAN WEB','Mengembangkan Website','Perkuliahan Teknologi Informasi','Mengasah kemampuan membangun website melalui berbagai tugas, praktik, dan proyek selama perkuliahan.',5),
('PANGKALAN','Sumber Baru Al-Falah','Gugus Depan 1119','Tempat saya menjadi bagian dari kegiatan dan pengalaman kepramukaan.',6);

INSERT INTO kategori_galeri(nama) VALUES ('Kegiatan'),('Foto Kegiatan'),('Sertifikat'),('Proyek');
INSERT INTO proyek(inisial,judul,deskripsi,tautan,urutan) VALUES
('BN','Bank Nilai','Proyek pengembangan web.','https://banknilai.my.id',1);
INSERT INTO keahlian(ikon,nama,deskripsi,sorot,urutan) VALUES
('</>','HTML5','Struktur Web Semantik',0,1),
('CSS','CSS3 & UI','Glassmorphism & Responsif',1,2),
('PHP','PHP Native','Backend & Autentikasi',1,3),
('SQL','MySQL','Relasi & Manajemen Data',0,4),
('JS','JavaScript','Interaktivitas Halaman',0,5),
('GIT','Git & GitHub','Version Control',0,6),
('UX','Desain UI/UX','Tata Letak Modern',1,7),
('⚜','Kepramukaan','KMD & Pembinaan Gudep',0,8);
INSERT INTO layanan(ikon,judul,deskripsi,urutan) VALUES
('web','Pengembangan Web','Membangun aplikasi web dinamis menggunakan PHP dan MySQL yang terstruktur, cepat, serta mudah dikelola.',1),
('desain','Desain Antarmuka','Merancang tampilan antarmuka digital yang bersih, responsif, dan nyaman digunakan di berbagai ukuran layar.',2),
('pramuka','Pembinaan Pramuka','Berperan aktif dalam program Gugus Depan 1119, pelatihan KMD, serta kegiatan kepemimpinan di alam terbuka.',3),
('panahan','Olahraga Memanah','Melatih fokus, ketenangan, dan ketepatan melalui aktivitas panahan serta kegiatan ekstrakurikuler.',4);
INSERT INTO pengaturan(setting_key,setting_value) VALUES
('instagram_url',''),('github_url','https://github.com/arueljojer'),('email','');
