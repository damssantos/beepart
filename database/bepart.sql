-- BePart MySQL Database Dump
-- Generated for MySQL / MariaDB (phpMyAdmin / MySQL Workbench / CLI)

CREATE DATABASE IF NOT EXISTS `bepart` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bepart`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_26_075229_create_event_submissions_table', 1),
(5, '2026_12_03_054513_add_thumbnail_to_event_submissions_table', 1);

DROP TABLE IF EXISTS `event_submissions`;
CREATE TABLE `event_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL DEFAULT 'event',
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `organizer` varchar(255) NOT NULL,
  `event_date` varchar(255) NOT NULL,
  `event_time` varchar(255) NOT NULL DEFAULT '09.00 - 17.00 WIB',
  `location` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `admin_note` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_submissions_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `event_submissions` (`id`, `type`, `slug`, `title`, `category`, `organizer`, `event_date`, `event_time`, `location`, `price`, `contact`, `description`, `thumbnail`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 'event', 'jakarta-indie-art-market-2026', 'Jakarta Indie Art Market 2026', 'Kreativitas', 'Kolektif Rupa Jakarta', '2026-12-12', '10.00 - 20.00 WIB', 'Pos Bloc, Jakarta Pusat', 'Gratis', '081299887766', 'Pasar seni independen yang menampilkan puluhan ilustrator lokal, zine maker, dan workshop sablon manual.', NULL, 'pending', NULL, '2026-11-26 07:52:53', '2026-11-26 07:55:05'),
(2, 'volunteer', 'volunteer-soundwave-festival-2026', 'Volunteer Soundwave Festival 2026', 'Hiburan', 'Soundwave Live ID', '2026-12-19', '13.00 - 23.00 WIB', 'ICE BSD, Tangerang', 'Paid (Rp 150.000/hari)', 'volunteer@soundwave.id', 'Dibutuhkan 20 volunteer untuk divisi Liaison Officer, Ticketing, dan Stage Runner.', NULL, 'pending', NULL, '2026-11-26 07:52:53', '2026-11-26 07:52:53'),
(3, 'event', 'niliving-pottery-workshop', 'NiLiving Pottery Workshop', 'Kreativitas', 'NiLiving', 'Sabtu, 31 Okt 2026', '11.00 - 13.00 WIB', '174MU Mbloc, Jakarta Selatan', 'Rp 195.000', '+62 812-8722-3079', 'NiLiving Pottery Workshop: Pottery Painting & Making 3D Character merupakan workshop kreatif bersama NiLiving di Mbloc Design Week. Peserta dapat menghias cup keramik sekaligus membuat karakter 3D dari clay untuk diletakkan di dalam cup. Workshop ini cocok bagi peserta yang ingin mencoba aktivitas seni dan kerajinan tangan serta menghasilkan karya personal.', 'uploads/thumbnails/qrgEkO8q2Pr5yIAk.JPG', 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:53:57'),
(4, 'event', 'sherlock-holmes-allegro-molto', 'Sherlock Holmes & The Ripper''s Allegro Molto', 'Hiburan', 'Indonesian Musical', '9 - 10 Jan 2027', '11.00, 15.00, atau 19.00 WIB', 'Ciputra Artpreneur Theatre, Jakarta', 'Rp 95.000', '+62 811-9023-4410', 'Sebuah pementasan musikal orkestra teater spektakuler yang memadukan misteri legendaris London Victorian dengan aransemen orkestra klasik kontemporer. Penonton akan diajak menyelami investigasi menegangkan Sherlock Holmes dalam balutan koreografi, tata panggung megah, dan vokal live memukau.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(5, 'event', 'less-generation-more-design', 'Less Generation, More Design', 'Edukasi', 'Daur Rupa Collective', 'Minggu, 1 Nov 2026', '10.00 - 12.00 WIB', 'M Bloc Space, Jakarta Selatan', 'Gratis', '+62 813-4401-2280', 'Diskusi mendalam bersama praktisi desain terkemuka mengenai bagaimana mempertahankan orisinalitas, empati manusia, dan kedalaman konsep desain di tengah gempuran konten generatif serba cepat. Acara ini terbuka untuk mahasiswa, desainer junior hingga senior.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(6, 'event', 'lomba-angklung-nasional', 'Lomba Angklung Nasional', 'Kompetisi', 'Banten Culture Festival', 'Minggu, 22 Nov 2026', '08.00 - 17.00 WIB', 'Pusat Pemerintahan Kota Tangerang, Banten', 'Gratis', '+62 812-1199-8832', 'Ajang kompetisi musik tradisional angklung tingkat nasional yang mempertemukan tim pelajar, mahasiswa, dan komunitas seni dari berbagai daerah. Peserta akan menampilkan aransemen lagu daerah dan nasional dengan harmonisasi angklung yang kreatif.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(7, 'event', 'high-school-fest-2026', 'High School Fest 2026', 'Hiburan', 'OSIS Ruang Seni', '28 - 29 Nov 2026', '14.00 - 21.00 WIB', 'Stadion Madya GBK, Jakarta Selatan', 'Rp 145.000', '+62 815-7721-9034', 'Festival pensi akbar pelajar terbesar tahun ini yang menghadirkan deretan musisi papan atas tanah air, kompetisi band antar sekolah, art installation, serta puluhan tenant kuliner kreatif anak muda.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(8, 'event', 'simbiosis-bisnis-2026', 'Simbiosis Bisnis 2026', 'Edukasi', 'AV Karisma XXI', 'Rabu, 18 Nov 2026', '08.30 - 17.00 WIB', 'Ciputra Artpreneur, Jakarta Selatan', 'Rp 120.000', '+62 812-3344-5566', 'Konferensi bisnis nasional yang mempertemukan pendiri startup, eksekutif korporasi, dan mahasiswa untuk membahas kolaborasi strategis, ekspansi pasar digital, serta model bisnis berkelanjutan di tahun 2026.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(9, 'event', 'one-day-to-remember-5', 'One Day To Remember (ODTR) 5', 'Lingkungan', 'Bumi Bersahabat', 'Sabtu, 31 Okt 2026', '12.30 - Selesai', 'Taman Wisata Alam Angke Kapuk, Jakarta Utara', 'Rp 75.000', '+62 817-8822-1190', 'Program aksi sosial lingkungan tahunan berupa penanaman bibit mangrove di kawasan pesisir Jakarta Utara. Kegiatan ini mengajak generasi muda untuk berkontribusi nyata mencegah abrasi pantai sekaligus belajar ekosistem pesisir.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(10, 'event', 'mat-pilates-painting', 'Mat Pilates & Painting', 'Olahraga', 'Soulmate x Mindful', 'Sabtu, 31 Okt 2026', '07.00 - Selesai', 'Light Atrium, Bintaro Xchange Mall', 'Rp 189.000', '+62 813-9900-4321', 'Kombinasi unik antara olahraga pagi yang menenangkan tubuh (Mat Pilates) dan sesi melukis di atas kanvas untuk menyegarkan pikiran. Dipandu oleh instruktur pilates bersertifikat dan mentor seni.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(11, 'event', 'donor-darah-give-blood', 'Donor Darah: Give Blood, Save Lives', 'Sosial', 'PMI Jakarta Utara', 'Jumat, 13 Nov 2026', '09.00 WIB - Selesai', 'Kelapa Gading Park Mall, Jakarta Utara', 'Gratis', '+62 811-2233-9900', 'Aksi kemanusiaan donor darah terbuka untuk umum guna membantu memenuhi ketersediaan stok darah bagi pasien yang membutuhkan di rumah sakit wilayah Jabodetabek. Satu tetes darah Anda sangat berarti bagi kehidupan sesama.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(12, 'event', 'pottery-handbuild-art', 'Pottery Handbuild Art', 'Kreativitas', 'Canvas Art Studio', 'Minggu, 25 Okt 2026', '13.00 - 16.00 WIB', 'Grandkemang Hotel, Jakarta Selatan', 'Rp 210.000', '+62 812-8877-6655', 'Kelas intensif membentuk gerabah keramik menggunakan teknik tangan (pinching, coiling, dan slab building) tanpa mesin putar. Cocok untuk pemula yang ingin membuat piring saji, vas bunga mini, atau wadah perhiasan estetik.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(13, 'event', 'kompetisi-poster-nasional-2', 'Kompetisi Poster Nasional #2', 'Kompetisi', 'Kreartika', '6 Sep - 15 Nov 2026', 'Pengumpulan Karya Online', 'Daring / Seluruh Indonesia', 'Rp 40.000', '+62 856-9011-2345', 'Kompetisi desain poster tingkat nasional edisi ke-2 bertema "Harmoni Teknologi & Budaya Nusantara". Terbuka bagi pelajar, mahasiswa, maupun desainer umum untuk menunjukkan kemampuan komunikasi visual terbaiknya.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(14, 'event', 'tmd-run-2026', 'TMD Run 2026', 'Olahraga', 'Lari ID', 'Minggu, 20 Des 2026', '05.30 - 10.00 WITA', 'Lapangan Niti Mandala Renon, Denpasar, Bali', 'Rp 175.000', '+62 819-3600-8877', 'Ajang lari pagi akhir tahun di jantung kota Denpasar dengan pilihan kategori 5K Fun Run dan 10K Race. Selain berolahraga bersama ribuan pelari, sebagian hasil pendaftaran akan didonasikan untuk program pendidikan anak di Bali.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(15, 'volunteer', 'cerita-nada-festival-vol-3', 'Cerita Nada Festival Vol.3', 'Volunteer & Crew', 'Volunteering.id', '28 November 2026', '09.00 - 22.00 WIB', 'Jl. Sunan Kalijaga, Tuban Sport Center, Tuban', 'Unpaid', '+62 812-7890-4560', 'Program Volunteer & Crew Cerita Nada Festival Vol.3 membuka kesempatan bagi mahasiswa dan talenta kreatif untuk terlibat langsung dalam pengelolaan festival musik berskala nasional. Kamu akan bekerja berdampingan dengan tim produksi profesional mulai dari persiapan hari-H hingga penutupan acara.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(16, 'volunteer', 'turuntangan-jakarta', 'TurunTangan Jakarta', 'Koordinator', 'TurunTangan Jakarta', '12 - 18 Oktober 2026', 'Fleksibel (Hybrid)', 'Sekretariat TurunTangan, Jakarta Selatan', 'Paid', '+62 813-8899-1122', 'TurunTangan Jakarta membuka rekrutmen Koordinator Umum untuk memimpin berbagai gerakan sosial, edukasi literasi, dan aksi lingkungan bersama ratusan relawan muda di DKI Jakarta selama periode kepengurusan 2026-2027.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(17, 'volunteer', 'event-crew-prasasti-selaras', 'Event Crew & Volunteer', 'Event Crew', 'Prasasti Selaras', 'Project / Event Based', 'Sesuai Jadwal Event', 'Jakarta, Bogor, Depok, Tangerang, Bekasi', 'Unpaid', '+62 815-4433-2211', 'Prasasti Selaras mengajak generasi muda yang energik dan cekatan untuk bergabung dalam talent pool Event Crew & Volunteer. Kamu berkesempatan menangani berbagai acara mulai dari corporate gathering, seminar nasional, hingga festival komunitas.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(18, 'volunteer', 'volunteer-crew-jakarta-x-beauty-2026', 'Volunteer Crew Jakarta X Beauty 2026', 'Volunteer Crew', 'Female Daily Network', '3 - 6 Desember 2026', '09.00 - 21.00 WIB (2 Shift)', 'Jakarta International Convention Center (JICC), Senayan', 'Paid', '+62 811-8800-7766', 'Jakarta X Beauty 2026 kembali hadir dengan ratusan brand kecantikan lokal dan internasional. Female Daily Network mengundang para beauty enthusiast dan mahasiswa untuk merasakan pengalaman mengelola pameran berskala raksasa.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(19, 'volunteer', 'pestasic-2027', 'PESTASIC 2027', 'Panitia Event', 'Pestasic', '12 Desember 2026', '10.00 - 23.00 WIB', 'Area Stadion Bima, Kota Cirebon, Jawa Barat', 'Paid', '+62 812-2334-9988', 'PESTASIC hadir memeriahkan Cirebon dengan konser musik lintas genre, bazar kuliner UMKM, dan ruang ekspresi pemuda. Kami membutuhkan panitia lapangan yang solid untuk memastikan keamanan, kenyamanan penonton, serta dokumentasi acara berjalan lancar.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(20, 'volunteer', 'anthems-of-our-youth', 'ANTHEMS OF OUR YOUTH', 'Gigs Crew', 'Diselestial.Gomiles', '31 Oktober 2026', '15.00 - 23.00 WIB', 'Kopi Solusinya Space, Pamulang, Tangerang Selatan', 'Unpaid', '+62 857-1122-3344', 'Anthems of Our Youth: Halloween Edition adalah malam perayaan musik pop punk, emo, dan indie rock lokal. Kami membutuhkan kru yang bersemangat di bidang musik untuk menjaga kelancaran acara dari soundcheck hingga akhir.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(21, 'volunteer', 'jogja-cultural-wellness-festival-2026', 'Jogja Cultural Wellness Festival 2026', 'Volunteer', 'Jogja Cultural Wellness', '6 - 8 November 2026', '07.00 - 17.00 WIB', 'Loman Park Hotel, Sleman, Yogyakarta', 'Unpaid', '+62 818-0411-2233', 'Jogja Cultural Wellness Festival menggabungkan praktik yoga, meditasi, jamu tradisional, dan seni pertunjukan Jawa. Kami mencari mahasiswa dan relawan yang hangat serta ramah untuk mendampingi peserta domestik maupun mancanegara.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(22, 'volunteer', 'volunteer-gsi-youth-fest-2026', 'Volunteer GSI Youth Fest 2026', 'Youth Volunteer', 'Gerakan Satu Indonesia', '8 November 2026', '07.00 - 17.00 WIB', 'GOR Manahan, Surakarta, Jawa Tengah', 'Paid', '+62 812-2600-9911', 'GSI Youth Fest 2026 menghadirkan seminar kepemimpinan, pameran inovasi pemuda, dan konser inspirasi di GOR Manahan Solo. Kami mengajak mahasiswa Soloraya untuk bergabung sebagai panitia pelaksana.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(23, 'volunteer', 'open-volunteer-special-mega-damkar', 'Open Volunteer Special Mega Damkar', 'Social Volunteer', 'Bramanthea Focus', '25 Oktober 2026', '07.30 - 15.00 WIB', 'Kantor Sudin Penanggulangan Kebakaran Jakarta Timur', 'Contribution Fee', '+62 813-5566-7788', 'Program spesial relawan edukasi keselamatan dan simulasi tanggap darurat bersama tim Damkar Jakarta Timur. Relawan akan membantu mendampingi peserta anak-anak dan masyarakat selama simulasi berlangsung.', NULL, 'approved', NULL, '2026-12-03 05:42:00', '2026-12-03 05:42:00'),
(24, 'event', 'uji-cova-aqo3', 'uji cova', 'Hiburan', 'dama', '2026-12-11', '09.00 - 17.00 WIB', 'Jakarta', 'gratis', '0812222222', 'hkhiuhuiohhuihihiuhiuhihiuiuh', 'uploads/thumbnails/ZyLgkmocHQqgvN43.png', 'approved', NULL, '2026-12-03 06:02:04', '2026-12-03 06:02:13');

SET FOREIGN_KEY_CHECKS = 1;
