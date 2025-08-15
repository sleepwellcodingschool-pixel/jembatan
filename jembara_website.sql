-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Agu 2025 pada 12.22
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jembara_website`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_activity_log`
--

CREATE TABLE `admin_activity_log` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `activity_type` enum('login','logout','chat_reply','close_session','other') NOT NULL,
  `activity_description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `email`, `password`, `full_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@jembarariset.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', '2025-08-15 09:40:57', '2025-08-15 09:40:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` text NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `author_id`, `status`, `published_at`, `meta_title`, `meta_description`, `tags`, `views`, `created_at`, `updated_at`) VALUES
(1, 'Tips Memilih Jurnal yang Tepat untuk Publikasi', 'tips-memilih-jurnal-publikasi', 'Panduan lengkap untuk peneliti dalam memilih jurnal yang sesuai dengan bidang penelitian dan target publikasi.', '<p>Memilih jurnal yang tepat merupakan langkah krusial dalam proses publikasi ilmiah. Artikel ini akan membahas berbagai faktor yang perlu dipertimbangkan, mulai dari scope jurnal, impact factor, hingga proses review.</p>\r\n\r\n<h3>Faktor-faktor penting yang harus diperhatikan:</h3>\r\n<ol>\r\n<li><strong>Kesesuaian dengan bidang penelitian</strong> - Pastikan scope jurnal sesuai dengan topik penelitian Anda</li>\r\n<li><strong>Impact factor dan reputasi jurnal</strong> - Pilih jurnal dengan reputation yang baik di bidang Anda</li>\r\n<li><strong>Proses dan waktu review</strong> - Pertimbangkan timeline yang Anda miliki</li>\r\n<li><strong>Biaya publikasi</strong> - Sesuaikan dengan budget yang tersedia</li>\r\n<li><strong>Open access policy</strong> - Pertimbangkan accessibility artikel setelah publikasi</li>\r\n</ol>\r\n\r\n<p>Dengan mempertimbangkan faktor-faktor tersebut secara cermat, peneliti dapat meningkatkan peluang publikasi yang sukses dan sesuai dengan tujuan akademik mereka.</p>', NULL, 1, 'published', '2025-08-15 09:40:57', NULL, NULL, 'publikasi, jurnal, tips, penelitian', 125, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(2, 'Pentingnya Proofreading dalam Publikasi Ilmiah', 'pentingnya-proofreading-publikasi-ilmiah', 'Mengapa proofreading menjadi tahap krusial dalam menyiapkan naskah untuk publikasi jurnal internasional.', '<p>Proofreading merupakan tahap akhir yang sangat penting dalam proses penulisan ilmiah. Banyak artikel berkualitas ditolak karena kesalahan bahasa dan format yang dapat dihindari dengan proofreading yang baik.</p>\r\n\r\n<h3>Manfaat proofreading profesional:</h3>\r\n<ul>\r\n<li>Memperbaiki grammar dan struktur kalimat</li>\r\n<li>Memastikan konsistensi terminologi</li>\r\n<li>Menyesuaikan format dengan guidelines jurnal</li>\r\n<li>Meningkatkan readability artikel</li>\r\n<li>Menghindari kesalahan yang dapat mengurangi kredibilitas</li>\r\n</ul>\r\n\r\n<p>Investasi dalam proofreading profesional akan significantly meningkatkan peluang acceptance artikel Anda dan membantu membangun reputation sebagai peneliti yang detail dan profesional.</p>', NULL, 1, 'published', '2025-08-15 09:40:57', NULL, NULL, 'proofreading, editing, publikasi, bahasa', 98, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(3, 'Strategi Sukses Publikasi Jurnal Internasional', 'strategi-sukses-publikasi-jurnal-internasional', 'Panduan komprehensif untuk meningkatkan peluang sukses dalam publikasi jurnal internasional bereputasi.', '<p>Publikasi di jurnal internasional memerlukan strategi yang matang dan persiapan yang optimal. Berikut adalah strategi yang terbukti efektif untuk meningkatkan peluang acceptance.</p>\r\n\r\n<h3>Strategi Kunci Sukses Publikasi:</h3>\r\n<ol>\r\n<li><strong>Riset mendalam tentang jurnal target</strong></li>\r\n<li><strong>Persiapan manuscript yang berkualitas tinggi</strong></li>\r\n<li><strong>Collaboration dengan penulis berpengalaman</strong></li>\r\n<li><strong>Networking dengan editor dan reviewer</strong></li>\r\n<li><strong>Patience dan persistence dalam proses review</strong></li>\r\n</ol>\r\n\r\n<p>Dengan mengikuti strategi ini secara konsisten, peluang Anda untuk berhasil publikasi di jurnal internasional akan meningkat secara signifikan.</p>', NULL, 1, 'published', '2025-08-15 09:40:57', NULL, NULL, 'jurnal internasional, strategi, publikasi, sukses', 158, '2025-08-15 09:40:57', '2025-08-15 10:07:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `session_id` varchar(100) NOT NULL,
  `sender_type` enum('visitor','admin') NOT NULL,
  `sender_name` varchar(100) DEFAULT NULL,
  `sender_whatsapp` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_sessions`
--

CREATE TABLE `chat_sessions` (
  `id` int(11) NOT NULL,
  `session_id` varchar(100) NOT NULL,
  `visitor_name` varchar(100) DEFAULT NULL,
  `visitor_whatsapp` varchar(20) DEFAULT NULL,
  `status` enum('active','closed') DEFAULT 'active',
  `admin_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact_inquiries`
--

CREATE TABLE `contact_inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','in_progress','resolved','closed') DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `content_sections`
--

CREATE TABLE `content_sections` (
  `id` int(11) NOT NULL,
  `section_key` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `content_sections`
--

INSERT INTO `content_sections` (`id`, `section_key`, `title`, `content`, `image_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'about_company', 'Tentang Kami', 'JEMBARA RISET DAN PUBLIKASI perusahaan yang berfokus pada layanan publikasi ilmiah, membantu peneliti, akademisi, dan profesional untuk menjembatani proses penerbitan artikel di jurnal nasional maupun internasional bereputasi. Kami memahami bahwa proses publikasi memerlukan waktu, keahlian, dan strategi yang tepat, sehingga kami hadir sebagai mitra yang memastikan setiap karya ilmiah memiliki peluang terbaik untuk dipublikasikan sesuai standar akademik.', NULL, 1, 1, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(2, 'company_vision', 'Visi', 'Menjadi jembatan riset nusantara yang berkualitas dan menghidupkan penelitian yang ada di Indonesia', NULL, 1, 2, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(3, 'company_mission', 'Misi', '1. Menyediakan layanan publikasi ilmiah yang cepat, transparan, dan berkualitas.\n2. Menjalin kemitraan dengan penerbit jurnal bereputasi nasional dan internasional.\n3. Memberikan pendampingan dan konsultasi publikasi yang profesional dan berintegritas.\n4. Mendukung peningkatan kualitas karya ilmiah untuk kontribusi nyata bagi kemajuan ilmu pengetahuan.', NULL, 1, 3, '2025-08-15 09:40:57', '2025-08-15 09:40:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `media_files`
--

CREATE TABLE `media_files` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `status` enum('active','unsubscribed') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `push_subscriptions`
--

CREATE TABLE `push_subscriptions` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `endpoint` text NOT NULL,
  `p256dh_key` text DEFAULT NULL,
  `auth_key` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `detailed_description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT 'fas fa-cog',
  `price` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `detailed_description`, `icon`, `price`, `features`, `image_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Konsultasi Publikasi Jurnal', 'Pendampingan pemilihan jurnal yang sesuai dengan bidang penelitian dan target publikasi', 'Layanan konsultasi komprehensif untuk membantu peneliti memilih jurnal yang tepat sesuai dengan bidang penelitian, dampak faktor, dan target publikasi. Tim ahli kami akan menganalisis naskah dan memberikan rekomendasi jurnal terbaik.', 'fas fa-comments', 'Mulai dari Rp 1.000.000', 'Konsultasi tema dan metodologi\nReview dan editing naskah\nPemilihan jurnal target\nPendampingan submission\nRevisi berdasarkan reviewer', NULL, 1, 1, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(2, 'Publikasi Jurnal Nasional', 'Bantuan lengkap untuk publikasi artikel di jurnal nasional terakreditasi Sinta dengan tingkat keberhasilan tinggi', 'Layanan profesional untuk membantu publikasi artikel di jurnal nasional terakreditasi dengan proses yang transparan dan hasil yang optimal. Kami memiliki jaringan luas dengan berbagai jurnal nasional bereputasi.', 'fas fa-newspaper', 'Mulai dari Rp 2.500.000', 'Konsultasi pemilihan jurnal Sinta\nEditing dan formatting naskah\nSubmission dan follow-up\nRevisi berdasarkan reviewer\nGaransi hingga artikel diterima', NULL, 1, 2, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(3, 'Publikasi Jurnal Internasional', 'Layanan profesional untuk publikasi di jurnal internasional bereputasi dengan impact factor yang baik', 'Layanan lengkap untuk publikasi di jurnal internasional bereputasi termasuk yang terindeks Scopus dan Web of Science. Dengan pengalaman dan jaringan internasional yang luas, kami membantu meningkatkan peluang acceptance artikel Anda.', 'fas fa-globe', 'Mulai dari Rp 5.000.000', 'Translation dan editing bahasa Inggris\nJurnal targeting dengan impact factor\nManuscript formatting internasional\nSubmission ke jurnal Q1-Q4\nRevisi dan resubmission support', NULL, 1, 3, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(4, 'Manajemen Naskah & Submission', 'Pengelolaan naskah mulai dari editing, format, hingga proses submission ke publisher', 'Layanan lengkap pengelolaan naskah ilmiah mulai dari tahap editing, formatting sesuai standar jurnal, hingga proses submission ke publisher. Kami memastikan setiap detail naskah sesuai dengan guidelines jurnal target.', 'fas fa-file-alt', 'Mulai dari Rp 1.500.000', 'Manuscript editing profesional\nFormatting sesuai template jurnal\nSubmission management\nCommunication dengan editor\nTracking status publikasi', NULL, 1, 4, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(5, 'Proofreading & Editing Akademik', 'Perbaikan tata bahasa, gaya penulisan akademik, dan format sesuai panduan jurnal', 'Layanan editing profesional untuk meningkatkan kualitas penulisan akademik, memperbaiki tata bahasa, struktur kalimat, dan memastikan konsistensi gaya penulisan sesuai standar internasional.', 'fas fa-edit', 'Mulai dari Rp 500.000', 'Language editing bahasa Indonesia\nEnglish proofreading profesional\nFormat sesuai template jurnal\nPlagiarism check\nReference formatting', NULL, 1, 5, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(6, 'Terjemahan Akademik Profesional', 'Penerjemahan karya ilmiah ke bahasa Inggris atau bahasa lain dengan standar akademik internasional', 'Jasa terjemahan khusus untuk publikasi ilmiah dengan tim penerjemah berpengalaman di bidang akademik. Kami memastikan terminologi teknis dan gaya penulisan akademik tetap terjaga dalam bahasa target.', 'fas fa-language', 'Mulai dari Rp 750.000', 'Translation bahasa Indonesia-Inggris\nAkademik terminology accuracy\nSubject-specific translation\nProofreading hasil terjemahan\nBack-translation quality check', NULL, 1, 6, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(7, 'Monitoring & Follow Up', 'Pemantauan proses review dan komunikasi dengan pihak jurnal hingga publikasi selesai', 'Layanan pemantauan berkelanjutan terhadap proses review artikel, komunikasi dengan editor jurnal, dan update progress hingga artikel berhasil dipublikasikan. Klien akan mendapat laporan berkala tentang status publikasi.', 'fas fa-chart-line', 'Mulai dari Rp 500.000', 'Progress tracking real-time\nCommunication dengan editor\nRevision support\nStatus report berkala\nSupport hingga publikasi final', NULL, 1, 7, '2025-08-15 09:40:57', '2025-08-15 09:40:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `type` enum('text','textarea','image','color','number','boolean') DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES
(1, 'site_title', 'JEMBARA RISET DAN MEDIA', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(2, 'site_tagline', 'AKU, KAMU DAN DIA, HIDUPKAN PENELITIAN DI INDONESIA', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(3, 'site_description', 'Jembatani riset Anda menuju publikasi berkelas dunia dengan layanan konsultasi dan manajemen publikasi ilmiah profesional.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 10:21:07'),
(4, 'company_name', 'JEMBARA RISET DAN MEDIA', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(5, 'business_field', 'Layanan Publikasi Ilmiah', 'text', '2025-08-15 09:40:57', '2025-08-15 10:21:07'),
(6, 'primary_color', '#2563eb', 'color', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(7, 'secondary_color', '#1e40af', 'color', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(8, 'accent_color', '#f59e0b', 'color', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(9, 'contact_email', 'info@jembarariset.com', 'text', '2025-08-15 09:40:57', '2025-08-15 10:21:07'),
(10, 'contact_phone', '+62 812 3456 7890', 'text', '2025-08-15 09:40:57', '2025-08-15 10:21:07'),
(11, 'contact_whatsapp', '6282241980834', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(12, 'contact_address', 'Jl. K.H. Sholeh Iskandar Raya Km. 2, Kedung Badak, Bogor 16161', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(13, 'hero_title', 'Wujudkan Impian Publikasi Ilmiah Anda', 'text', '2025-08-15 09:40:57', '2025-08-15 10:21:07'),
(14, 'hero_subtitle', 'Jembatani riset Anda menuju publikasi berkelas dunia dengan layanan konsultasi dan manajemen publikasi ilmiah profesional.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 10:21:07'),
(15, 'hero_cta_text', 'Konsultasi Gratis', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(16, 'hero_cta_secondary_text', 'Lihat Layanan', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(17, 'hero_background_image', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(18, 'page_about_hero_title', 'Tentang Kami', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(19, 'page_about_hero_subtitle', 'Mengenal lebih dekat JEMBARA RISET DAN MEDIA', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(20, 'page_about_hero_image', 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(21, 'page_services_hero_title', 'Layanan Kami', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(22, 'page_services_hero_subtitle', 'Solusi lengkap untuk publikasi ilmiah Anda', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(23, 'page_services_hero_image', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(24, 'page_blog_hero_title', 'Blog & Berita', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(25, 'page_blog_hero_subtitle', 'Informasi terkini seputar dunia publikasi ilmiah dan tips untuk peneliti', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(26, 'page_blog_hero_image', 'https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1973&q=80', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(27, 'page_contact_hero_title', 'Hubungi Kami', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(28, 'page_contact_hero_subtitle', 'Siap membantu Anda mewujudkan publikasi ilmiah berkualitas', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(29, 'page_contact_hero_image', 'https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(30, 'stat_articles_number', '500+', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(31, 'stat_articles_text', 'Artikel Dipublikasikan', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(32, 'stat_success_number', '98%', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(33, 'stat_success_text', 'Tingkat Keberhasilan', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(34, 'stat_partners_number', '100+', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(35, 'stat_partners_text', 'Jurnal Partner', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(36, 'stat_support_number', '24/7', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(37, 'stat_support_text', 'Support', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(38, 'operating_timezone', 'Asia/Jakarta', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(39, 'operating_monday_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(40, 'operating_monday_open', '09:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(41, 'operating_monday_close', '17:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(42, 'operating_tuesday_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(43, 'operating_tuesday_open', '09:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(44, 'operating_tuesday_close', '17:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(45, 'operating_wednesday_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(46, 'operating_wednesday_open', '09:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(47, 'operating_wednesday_close', '17:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(48, 'operating_thursday_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(49, 'operating_thursday_open', '09:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(50, 'operating_thursday_close', '17:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(51, 'operating_friday_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(52, 'operating_friday_open', '09:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(53, 'operating_friday_close', '17:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(54, 'operating_saturday_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(55, 'operating_saturday_open', '09:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(56, 'operating_saturday_close', '15:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(57, 'operating_sunday_enabled', '0', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(58, 'operating_sunday_open', '09:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(59, 'operating_sunday_close', '17:00', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(60, 'map_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(61, 'map_title', 'Lokasi Kantor Kami', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(62, 'map_description', 'Kunjungi kantor kami untuk konsultasi langsung', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(63, 'map_address', 'Jl. K.H. Sholeh Iskandar Raya Km. 2, Kedung Badak, Bogor 16161', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(64, 'map_embed_url', 'https://maps.google.com/maps?q=Bogor,Indonesia&output=embed', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(65, 'social_facebook', 'https://facebook.com/jembarariset', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(66, 'social_twitter', 'https://twitter.com/jembarariset', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(67, 'social_instagram', 'https://instagram.com/jembarariset', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(68, 'social_linkedin', 'https://linkedin.com/company/jembarariset', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(69, 'social_youtube', 'https://youtube.com/@jembarariset', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(70, 'social_whatsapp', '6282241980834', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(71, 'chat_enabled', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(72, 'chat_greeting', 'Halo! Ada yang bisa kami bantu?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(73, 'chat_offline_message', 'Maaf, saat ini kami sedang offline. Silakan tinggalkan pesan Anda.', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(74, 'chat_response_time', '1x24 jam', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(75, 'advantage_1_icon', 'fas fa-network-wired', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(76, 'advantage_1_title', 'Jaringan Luas Publisher Bereputasi', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(77, 'advantage_1_description', 'Koneksi langsung dengan berbagai jurnal nasional terakreditasi Sinta dan internasional bereputasi.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(78, 'advantage_1_color', 'primary', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(79, 'advantage_2_icon', 'fas fa-eye', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(80, 'advantage_2_title', 'Proses Transparan', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(81, 'advantage_2_description', 'Klien dapat memantau progres setiap tahap publikasi dengan sistem tracking yang jelas.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(82, 'advantage_2_color', 'secondary', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(83, 'advantage_3_icon', 'fas fa-users', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(84, 'advantage_3_title', 'Tim Profesional Berpengalaman', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(85, 'advantage_3_description', 'Berasal dari latar belakang akademisi dan praktisi publikasi yang berpengalaman.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(86, 'advantage_3_color', 'accent', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(87, 'advantage_4_icon', 'fas fa-hands-helping', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(88, 'advantage_4_title', 'Dukungan End-to-End', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(89, 'advantage_4_description', 'Mendampingi dari awal penulisan hingga artikel berhasil dipublikasikan.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(90, 'advantage_4_color', 'green-500', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(91, 'why_choose_title', 'Mengapa Pilih Kami?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(92, 'why_choose_subtitle', 'Alasan mengapa kami menjadi pilihan terbaik untuk publikasi ilmiah Anda', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(93, 'why_choose_1_icon', 'fas fa-award', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(94, 'why_choose_1_title', 'Pengalaman Terpercaya', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(95, 'why_choose_1_description', 'Lebih dari 5 tahun pengalaman dalam membantu publikasi artikel ilmiah di jurnal bereputasi.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(96, 'why_choose_2_icon', 'fas fa-chart-line', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(97, 'why_choose_2_title', 'Tingkat Keberhasilan Tinggi', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(98, 'why_choose_2_description', 'Tingkat keberhasilan 98% dalam membantu artikel diterima di jurnal target.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(99, 'why_choose_3_icon', 'fas fa-handshake', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(100, 'why_choose_3_title', 'Kemitraan Strategis', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(101, 'why_choose_3_description', 'Memiliki kemitraan dengan lebih dari 100 jurnal nasional dan internasional.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(102, 'why_choose_4_icon', 'fas fa-clock', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(103, 'why_choose_4_title', 'Proses Cepat', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(104, 'why_choose_4_description', 'Rata-rata waktu publikasi 2-4 bulan dengan proses yang efisien dan terstruktur.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(105, 'faq_1_question', 'Berapa lama proses publikasi artikel?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(106, 'faq_1_answer', 'Rata-rata proses publikasi memakan waktu 2-4 bulan, tergantung pada kompleksitas artikel dan target jurnal. Kami akan memberikan timeline yang jelas sejak awal konsultasi.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(107, 'faq_1_active', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(108, 'faq_2_question', 'Apakah ada jaminan artikel akan diterima?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(109, 'faq_2_answer', 'Meskipun tidak ada jaminan 100%, kami memiliki tingkat keberhasilan 98% berkat pengalaman dan strategi yang tepat. Kami akan memberikan alternatif jurnal jika submission pertama tidak berhasil.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(110, 'faq_2_active', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(111, 'faq_3_question', 'Bagaimana sistem pembayaran layanan?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(112, 'faq_3_answer', 'Kami menerapkan sistem pembayaran bertahap yang transparan. Pembayaran awal untuk memulai proses, dan sisanya setelah artikel berhasil diterima untuk publikasi. Detail akan dijelaskan saat konsultasi.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(113, 'faq_3_active', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(114, 'faq_4_question', 'Apakah konsultasi awal gratis?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(115, 'faq_4_answer', 'Ya, konsultasi awal sepenuhnya gratis. Kami akan mengevaluasi naskah Anda, memberikan rekomendasi jurnal, dan menjelaskan strategi publikasi tanpa biaya apapun.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(116, 'faq_4_active', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(117, 'faq_5_question', 'Jenis artikel apa saja yang bisa dibantu?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(118, 'faq_5_answer', 'Kami membantu berbagai jenis artikel ilmiah dari semua bidang: penelitian kuantitatif, kualitatif, review article, case study, dan lainnya. Tim kami berpengalaman di berbagai disiplin ilmu.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(119, 'faq_5_active', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(120, 'faq_6_question', 'Apakah bisa membantu jurnal internasional bereputasi?', 'text', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(121, 'faq_6_answer', 'Ya, kami memiliki pengalaman dan jaringan dengan jurnal internasional bereputasi termasuk yang terindeks Scopus dan Web of Science. Kami akan menilai kesiapan artikel Anda untuk target jurnal internasional.', 'textarea', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(122, 'faq_6_active', '1', 'boolean', '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(123, 'monday_open', '1', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(124, 'monday_open_time', '09:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(125, 'monday_close_time', '17:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(126, 'tuesday_open', '1', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(127, 'tuesday_open_time', '09:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(128, 'tuesday_close_time', '17:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(129, 'wednesday_open', '1', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(130, 'wednesday_open_time', '09:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(131, 'wednesday_close_time', '17:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(132, 'thursday_open', '1', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(133, 'thursday_open_time', '09:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(134, 'thursday_close_time', '17:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(135, 'friday_open', '1', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(136, 'friday_open_time', '09:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(137, 'friday_close_time', '17:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(138, 'saturday_open', '1', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(139, 'saturday_open_time', '09:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(140, 'saturday_close_time', '15:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(141, 'sunday_open', '0', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(142, 'sunday_open_time', '09:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07'),
(143, 'sunday_close_time', '17:00', 'text', '2025-08-15 10:21:07', '2025-08-15 10:21:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_position` varchar(100) DEFAULT NULL,
  `client_company` varchar(100) DEFAULT NULL,
  `testimonial` text NOT NULL,
  `client_image` varchar(255) DEFAULT NULL,
  `rating` int(11) DEFAULT 5,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `client_position`, `client_company`, `testimonial`, `client_image`, `rating`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Ahmad Susanto', 'Dosen', 'Universitas Indonesia', 'Layanan JEMBARA sangat membantu dalam proses publikasi artikel saya di jurnal internasional. Tim profesional dan proses yang transparan membuat saya merasa tenang selama proses publikasi.', NULL, 5, 1, 1, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(2, 'Prof. Siti Aminah', 'Peneliti Senior', 'LIPI', 'Berkat bantuan JEMBARA, artikel penelitian saya berhasil dipublikasikan di jurnal bereputasi dalam waktu yang lebih cepat dari perkiraan. Highly recommended untuk peneliti yang ingin publikasi berkualitas!', NULL, 5, 1, 2, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(3, 'Dr. Bambang Prasetyo', 'Kepala Penelitian', 'Institut Teknologi Bandung', 'Proses yang cepat dan hasil yang memuaskan. JEMBARA benar-benar memahami kebutuhan publikasi ilmiah dan memberikan solusi yang tepat untuk setiap tantangan yang dihadapi.', NULL, 5, 1, 3, '2025-08-15 09:40:57', '2025-08-15 09:40:57'),
(4, 'Dr. Maya Sari', 'Dosen', 'Universitas Gadjah Mada', 'Pelayanan yang sangat profesional dari konsultasi awal hingga artikel berhasil dipublikasikan. Tim JEMBARA sangat responsif dan memberikan guidance yang jelas di setiap tahapan.', NULL, 5, 1, 4, '2025-08-15 09:40:57', '2025-08-15 09:40:57');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indeks untuk tabel `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `idx_blog_posts_status` (`status`),
  ADD KEY `idx_blog_posts_published_at` (`published_at`),
  ADD KEY `idx_blog_posts_slug` (`slug`);

--
-- Indeks untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chat_messages_session` (`session_id`);

--
-- Indeks untuk tabel `chat_sessions`
--
ALTER TABLE `chat_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_id` (`session_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indeks untuk tabel `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_inquiries_status` (`status`);

--
-- Indeks untuk tabel `content_sections`
--
ALTER TABLE `content_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `section_key` (`section_key`);

--
-- Indeks untuk tabel `media_files`
--
ALTER TABLE `media_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indeks untuk tabel `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `push_subscriptions`
--
ALTER TABLE `push_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`),
  ADD KEY `idx_settings_key` (`key`);

--
-- Indeks untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chat_sessions`
--
ALTER TABLE `chat_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `content_sections`
--
ALTER TABLE `content_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `media_files`
--
ALTER TABLE `media_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `push_subscriptions`
--
ALTER TABLE `push_subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=157;

--
-- AUTO_INCREMENT untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  ADD CONSTRAINT `admin_activity_log_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `chat_sessions`
--
ALTER TABLE `chat_sessions`
  ADD CONSTRAINT `chat_sessions_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `media_files`
--
ALTER TABLE `media_files`
  ADD CONSTRAINT `media_files_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `push_subscriptions`
--
ALTER TABLE `push_subscriptions`
  ADD CONSTRAINT `push_subscriptions_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
