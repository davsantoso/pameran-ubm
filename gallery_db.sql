-- Pameran UBM — skema + data demo
-- Import lewat phpMyAdmin (tab Import) atau: mysql -u root < gallery_db.sql
-- Semua akun demo memakai password: password123

CREATE DATABASE IF NOT EXISTS `gallery_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `gallery_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `exhibition_items`, `exhibitions`, `curation_scores`, `artworks`, `thresholds`, `topics`, `users`, `roles`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `roles` (
  `id` tinyint(4) NOT NULL PRIMARY KEY,
  `name` varchar(20) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL UNIQUE,
  `password_hash` varchar(255) NOT NULL,
  `role_id` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `topics` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `thresholds` (
  `topic_id` int(11) NOT NULL PRIMARY KEY,
  `score_threshold` decimal(5,2) NOT NULL DEFAULT 70.00,
  FOREIGN KEY (`topic_id`) REFERENCES `topics` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `artworks` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `student_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `creator_name` varchar(120) NOT NULL,
  `is_submitted` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('pending','accepted','rejected','withdrawn') NOT NULL DEFAULT 'pending',
  `avg_score` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`topic_id`) REFERENCES `topics` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `curation_scores` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `artwork_id` int(11) NOT NULL,
  `curator_id` int(11) NOT NULL,
  `round_num` tinyint(4) NOT NULL DEFAULT 1,
  `score` decimal(5,2) NOT NULL CHECK (`score` >= 0 AND `score` <= 100),
  `notes` text DEFAULT NULL,
  `is_submitted` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  UNIQUE KEY `uk_curator_round` (`artwork_id`, `curator_id`, `round_num`),
  FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`curator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `exhibitions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `end_date` date NOT NULL,
  `location` varchar(200) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `exhibition_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `exhibition_id` int(11) NOT NULL,
  `artwork_id` int(11) NOT NULL,
  `display_slot` varchar(50) DEFAULT NULL,
  UNIQUE KEY `uk_exh_art` (`exhibition_id`, `artwork_id`),
  FOREIGN KEY (`exhibition_id`) REFERENCES `exhibitions` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------- data demo

INSERT INTO `roles` (`id`, `name`) VALUES (1, 'mahasiswa'), (2, 'kurator'), (3, 'admin');

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role_id`) VALUES
(1, 'Admin Pameran', 'admin@pameran.test',     '$2y$12$rmv5bYdEqb/LI53eWueR/eW.sWcc5BqhKFppN/uB1LI6rrn28D7vS', 3),
(2, 'Rina Kurator',  'kurator@pameran.test',   '$2y$12$rmv5bYdEqb/LI53eWueR/eW.sWcc5BqhKFppN/uB1LI6rrn28D7vS', 2),
(3, 'Budi Santoso',  'mahasiswa@pameran.test', '$2y$12$rmv5bYdEqb/LI53eWueR/eW.sWcc5BqhKFppN/uB1LI6rrn28D7vS', 1),
(4, 'Siti Rahma',    'siti@pameran.test',      '$2y$12$rmv5bYdEqb/LI53eWueR/eW.sWcc5BqhKFppN/uB1LI6rrn28D7vS', 1);

INSERT INTO `topics` (`id`, `name`, `description`) VALUES
(1, 'Seni Rupa Murni', 'Lukis, patung, instalasi, street art'),
(2, 'Desain Komunikasi Visual', 'Poster, ilustrasi, tipografi, kaligrafi'),
(3, 'Fotografi', 'Fotografi alam, potret, hitam-putih'),
(4, 'Kriya', 'Batik, keramik, tekstil');

INSERT INTO `thresholds` (`topic_id`, `score_threshold`) VALUES (1, 75.00), (2, 80.00), (3, 75.00), (4, 70.00);

INSERT INTO `artworks` (`id`, `student_id`, `topic_id`, `title`, `image_path`, `description`, `creator_name`, `status`, `avg_score`) VALUES
(1,  3, 1, 'Lukisan: Bingkai Lukisan', 'assets/images/col1.png', 'Lukisan bergaya klasik dengan bingkai emas. Salah satu koleksi yang dipamerkan tahun 2016 di Galeri UBM.', 'Budi Santoso', 'accepted', 88.00),
(2,  4, 4, 'Batik Modern: Motif Kawung', 'assets/images/col2.png', 'Batik modern dengan motif Kawung yang melambangkan kesucian dan keabadian. Koleksi budaya Nusantara kontemporer.', 'Siti Rahma', 'accepted', 85.00),
(3,  3, 2, 'Ilustrasi Digital: Kota Masa Depan', 'assets/images/col3.png', 'Karya ilustrasi digital yang menampilkan imajinasi kota masa depan dengan teknologi canggih dan arsitektur futuristik.', 'Budi Santoso', 'accepted', 90.00),
(4,  4, 3, 'Hutan Kebun Raya Bogor', 'assets/images/col4.png', 'Foto keindahan hutan di Kebun Raya Bogor dengan nuansa alami dan menenangkan, menangkap pesona alam Indonesia.', 'Siti Rahma', 'accepted', 82.00),
(5,  3, 1, 'Patung Buddha', 'assets/images/col5.png', 'Patung Buddha yang melambangkan ketenangan dan pencerahan, dibuat dengan detail ukiran yang halus.', 'Budi Santoso', 'accepted', 86.00),
(6,  4, 3, 'Fotografi Hitam-Putih: Siluet Danau', 'assets/images/col6.png', 'Foto hitam putih yang menampilkan siluet danau di kala senja, memberikan nuansa dramatis dan artistik.', 'Siti Rahma', 'accepted', 91.00),
(7,  3, 1, 'Cahaya: Spektrum', 'assets/images/col7.png', 'Instalasi seni cahaya yang memanfaatkan spektrum warna, menghadirkan pengalaman visual interaktif bagi pengunjung.', 'Budi Santoso', 'accepted', 79.00),
(8,  4, 4, 'Seni Keramik: Vas Biru', 'assets/images/col8.png', 'Vas keramik berwarna biru dengan teknik glasir modern, memadukan seni tradisi dan kontemporer.', 'Siti Rahma', 'accepted', 84.00),
(9,  3, 2, 'Kaligrafi Kuno: Harmoni', 'assets/images/col9.png', 'Kaligrafi dengan gaya kuno yang menekankan harmoni huruf dan makna, ditulis dengan tinta tradisional.', 'Budi Santoso', 'accepted', 87.00),
(10, 4, 1, 'Grafiti Dinding: Subway Station', 'assets/images/col10.png', 'Grafiti dinding dengan warna-warna kontras, menggambarkan suasana kehidupan urban di stasiun bawah tanah.', 'Siti Rahma', 'accepted', 80.00),
(11, 3, 3, 'Fotografi Modern', 'assets/images/slide3.jpg', 'Eksplorasi fotografi hitam-putih modern dengan komposisi minimalis.', 'Budi Santoso', 'pending', NULL),
(12, 4, 2, 'Poster Pameran Digital Art', 'assets/images/ex3.png', 'Rancangan poster untuk pameran seni digital UBM.', 'Siti Rahma', 'pending', NULL),
(13, 3, 2, 'Manuskrip Kuno', 'assets/images/slide2.jpg', 'Studi tipografi dari manuskrip kuno.', 'Budi Santoso', 'rejected', 62.00);

INSERT INTO `curation_scores` (`artwork_id`, `curator_id`, `score`, `notes`) VALUES
(1, 2, 88, 'Komposisi kuat.'), (2, 2, 85, NULL), (3, 2, 90, 'Detail futuristik sangat rapi.'), (4, 2, 82, NULL),
(5, 2, 86, NULL), (6, 2, 91, 'Kontras dramatis.'), (7, 2, 79, NULL), (8, 2, 84, NULL),
(9, 2, 87, NULL), (10, 2, 80, NULL), (13, 2, 62, 'Konsep menarik, eksekusi tipografi perlu diperkuat.');

INSERT INTO `exhibitions` (`id`, `title`, `date`, `end_date`, `location`, `description`) VALUES
(1, 'Alur: Pameran Seni Rupa Murni', '2026-12-01', '2027-02-28', 'Galeri UBM, Kampus Ancol', 'Lukisan, patung, dan instalasi karya mahasiswa yang menelusuri alur perjalanan seni rupa.'),
(2, 'Keberagaman Budaya Nusantara', '2026-11-15', '2027-01-15', 'Lobby Kampus Serpong', 'Batik, keramik, dan kaligrafi yang merayakan kekayaan budaya Indonesia.'),
(3, 'UBM Digital Art & Photography', '2027-03-10', '2027-04-10', 'Galeri UBM, Kampus Ancol', 'Ilustrasi digital dan fotografi pilihan kurator.'),
(4, 'Pameran Lukisan Akhir Tahun', '2025-12-10', '2025-12-20', 'Museum Wardiere', 'Pameran lukisan akhir tahun 2025.');

INSERT INTO `exhibition_items` (`exhibition_id`, `artwork_id`, `display_slot`) VALUES
(1, 1, 'A1'), (1, 5, 'A2'), (1, 7, 'B1'), (1, 10, 'B2'),
(2, 2, 'L1'), (2, 8, 'L2'), (2, 9, 'L3'),
(3, 3, NULL), (3, 4, NULL), (3, 6, NULL),
(4, 1, NULL), (4, 5, NULL);
