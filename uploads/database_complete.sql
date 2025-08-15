
-- =====================================================
-- JEMBARA RISET DAN MEDIA - Complete Database Setup
-- =====================================================
-- Database schema untuk website JEMBARA RISET DAN MEDIA
-- Berisi semua tabel, data default, dan pengaturan lengkap

CREATE DATABASE IF NOT EXISTS jembara_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jembara_website;

-- =====================================================
-- TABLE STRUCTURES
-- =====================================================

-- Admin users table
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings table (menggantikan website_settings)
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) UNIQUE NOT NULL,
    `value` TEXT,
    `type` ENUM('text', 'textarea', 'image', 'color', 'number', 'boolean') DEFAULT 'text',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Content sections table
CREATE TABLE IF NOT EXISTS `content_sections` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `section_key` VARCHAR(100) UNIQUE NOT NULL,
    `title` VARCHAR(255),
    `content` TEXT,
    `image_url` VARCHAR(255),
    `is_active` BOOLEAN DEFAULT TRUE,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Services table
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `detailed_description` TEXT,
    `icon` VARCHAR(100) DEFAULT 'fas fa-cog',
    `price` VARCHAR(100) DEFAULT NULL,
    `features` TEXT DEFAULT NULL,
    `image_url` VARCHAR(255),
    `is_active` BOOLEAN DEFAULT TRUE,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Blog/News table
CREATE TABLE IF NOT EXISTS `blog_posts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) UNIQUE NOT NULL,
    `excerpt` TEXT,
    `content` TEXT NOT NULL,
    `featured_image` VARCHAR(255),
    `author_id` INT,
    `status` ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    `published_at` TIMESTAMP NULL,
    `meta_title` VARCHAR(255),
    `meta_description` TEXT,
    `tags` TEXT,
    `views` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`author_id`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Testimonials table
CREATE TABLE IF NOT EXISTS `testimonials` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_name` VARCHAR(100) NOT NULL,
    `client_position` VARCHAR(100),
    `client_company` VARCHAR(100),
    `testimonial` TEXT NOT NULL,
    `client_image` VARCHAR(255),
    `rating` INT DEFAULT 5,
    `is_active` BOOLEAN DEFAULT TRUE,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact inquiries table
CREATE TABLE IF NOT EXISTS `contact_inquiries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20),
    `subject` VARCHAR(255),
    `message` TEXT NOT NULL,
    `status` ENUM('new', 'in_progress', 'resolved', 'closed') DEFAULT 'new',
    `admin_notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Live chat messages table
CREATE TABLE IF NOT EXISTS `chat_messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(100) NOT NULL,
    `sender_type` ENUM('visitor', 'admin') NOT NULL,
    `sender_name` VARCHAR(100),
    `sender_whatsapp` VARCHAR(20),
    `message` TEXT NOT NULL,
    `is_read` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chat sessions table
CREATE TABLE IF NOT EXISTS `chat_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(100) UNIQUE NOT NULL,
    `visitor_name` VARCHAR(100),
    `visitor_whatsapp` VARCHAR(20),
    `status` ENUM('active', 'closed') DEFAULT 'active',
    `admin_id` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`admin_id`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Newsletter subscribers table
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `name` VARCHAR(100),
    `status` ENUM('active', 'unsubscribed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Media files table
CREATE TABLE IF NOT EXISTS `media_files` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `filename` VARCHAR(255) NOT NULL,
    `original_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(500) NOT NULL,
    `file_type` VARCHAR(50),
    `file_size` INT,
    `alt_text` VARCHAR(255),
    `uploaded_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`uploaded_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin activity log table
CREATE TABLE IF NOT EXISTS `admin_activity_log` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `admin_id` INT,
    `activity_type` ENUM('login', 'logout', 'chat_reply', 'close_session', 'other') NOT NULL,
    `activity_description` TEXT,
    `ip_address` VARCHAR(45),
    `user_agent` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`admin_id`) REFERENCES `admin_users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Push notification subscriptions table
CREATE TABLE IF NOT EXISTS `push_subscriptions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `admin_id` INT NOT NULL,
    `endpoint` TEXT NOT NULL,
    `p256dh_key` TEXT,
    `auth_key` TEXT,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`admin_id`) REFERENCES `admin_users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- DEFAULT DATA INSERTS
-- =====================================================

-- Insert default admin user (password: admin123)
INSERT INTO `admin_users` (`username`, `email`, `password`, `full_name`) VALUES 
('admin', 'admin@jembarariset.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator')
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- Insert default website settings
INSERT INTO `settings` (`key`, `value`, `type`) VALUES
-- Basic Settings
('site_title', 'JEMBARA RISET DAN MEDIA', 'text'),
('site_tagline', 'AKU, KAMU DAN DIA, HIDUPKAN PENELITIAN DI INDONESIA', 'text'),
('site_description', 'Layanan Publikasi Ilmiah & Akses Penerbitan Jurnal', 'textarea'),
('company_name', 'JEMBARA RISET DAN MEDIA', 'text'),
('business_field', 'Layanan Publikasi Ilmiah & Akses Penerbitan Jurnal', 'text'),

-- Colors
('primary_color', '#2563eb', 'color'),
('secondary_color', '#1e40af', 'color'),
('accent_color', '#f59e0b', 'color'),

-- Contact Information
('contact_email', 'jembararisetdanmedia@gmail.com', 'text'),
('contact_phone', '0822 4198 0834', 'text'),
('contact_whatsapp', '6282241980834', 'text'),
('contact_address', 'Jl. K.H. Sholeh Iskandar Raya Km. 2, Kedung Badak, Bogor 16161', 'textarea'),

-- Hero Settings
('hero_title', 'Jembatan Menuju Publikasi Ilmiah Berkualitas', 'text'),
('hero_subtitle', 'Kami membantu peneliti, akademisi, dan profesional mewujudkan publikasi artikel di jurnal nasional dan internasional bereputasi', 'textarea'),
('hero_cta_text', 'Konsultasi Gratis', 'text'),
('hero_cta_secondary_text', 'Lihat Layanan', 'text'),
('hero_background_image', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'text'),

-- Page Hero Settings
('page_about_hero_title', 'Tentang Kami', 'text'),
('page_about_hero_subtitle', 'Mengenal lebih dekat JEMBARA RISET DAN MEDIA', 'text'),
('page_about_hero_image', 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'text'),

('page_services_hero_title', 'Layanan Kami', 'text'),
('page_services_hero_subtitle', 'Solusi lengkap untuk publikasi ilmiah Anda', 'text'),
('page_services_hero_image', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80', 'text'),

('page_blog_hero_title', 'Blog & Berita', 'text'),
('page_blog_hero_subtitle', 'Informasi terkini seputar dunia publikasi ilmiah dan tips untuk peneliti', 'text'),
('page_blog_hero_image', 'https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1973&q=80', 'text'),

('page_contact_hero_title', 'Hubungi Kami', 'text'),
('page_contact_hero_subtitle', 'Siap membantu Anda mewujudkan publikasi ilmiah berkualitas', 'text'),
('page_contact_hero_image', 'https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80', 'text'),

-- Statistics
('stat_articles_number', '500+', 'text'),
('stat_articles_text', 'Artikel Dipublikasikan', 'text'),
('stat_success_number', '98%', 'text'),
('stat_success_text', 'Tingkat Keberhasilan', 'text'),
('stat_partners_number', '100+', 'text'),
('stat_partners_text', 'Jurnal Partner', 'text'),
('stat_support_number', '24/7', 'text'),
('stat_support_text', 'Support', 'text'),

-- Operating Hours
('operating_timezone', 'Asia/Jakarta', 'text'),
('monday_open', '1', 'boolean'),
('monday_open_time', '09:00', 'text'),
('monday_close_time', '17:00', 'text'),
('tuesday_open', '1', 'boolean'),
('tuesday_open_time', '09:00', 'text'),
('tuesday_close_time', '17:00', 'text'),
('wednesday_open', '1', 'boolean'),
('wednesday_open_time', '09:00', 'text'),
('wednesday_close_time', '17:00', 'text'),
('thursday_open', '1', 'boolean'),
('thursday_open_time', '09:00', 'text'),
('thursday_close_time', '17:00', 'text'),
('friday_open', '1', 'boolean'),
('friday_open_time', '09:00', 'text'),
('friday_close_time', '17:00', 'text'),
('saturday_open', '1', 'boolean'),
('saturday_open_time', '09:00', 'text'),
('saturday_close_time', '15:00', 'text'),
('sunday_open', '0', 'boolean'),
('sunday_open_time', '09:00', 'text'),
('sunday_close_time', '17:00', 'text'),

-- Map Settings
('map_latitude', '-6.2088', 'text'),
('map_longitude', '106.8456', 'text'),
('map_zoom_level', '15', 'text'),
('map_marker_title', 'JEMBARA RISET DAN MEDIA', 'text'),
('map_address', 'Jakarta, Indonesia', 'text'),
('map_embed_url', 'https://maps.google.com/maps?q=Jakarta,Indonesia&output=embed', 'text'),

-- Social Media
('facebook_url', 'https://facebook.com/jembarariset', 'text'),
('twitter_url', 'https://twitter.com/jembarariset', 'text'),
('instagram_url', 'https://instagram.com/jembarariset', 'text'),
('linkedin_url', 'https://linkedin.com/company/jembarariset', 'text'),
('youtube_url', 'https://youtube.com/@jembarariset', 'text'),

-- Images
('logo_url', '/assets/images/logo.svg', 'text'),
('hero_image', '', 'text'),
('about_image', '', 'text'),
('services_bg', '', 'text'),

-- Advantages
('advantage_1_icon', 'fas fa-network-wired', 'text'),
('advantage_1_title', 'Jaringan Luas Publisher Bereputasi', 'text'),
('advantage_1_description', 'Koneksi langsung dengan berbagai jurnal nasional terakreditasi Sinta dan internasional bereputasi.', 'textarea'),
('advantage_1_color', 'primary', 'text'),

('advantage_2_icon', 'fas fa-eye', 'text'),
('advantage_2_title', 'Proses Transparan', 'text'),
('advantage_2_description', 'Klien dapat memantau progres setiap tahap publikasi dengan sistem tracking yang jelas.', 'textarea'),
('advantage_2_color', 'secondary', 'text'),

('advantage_3_icon', 'fas fa-users', 'text'),
('advantage_3_title', 'Tim Profesional Berpengalaman', 'text'),
('advantage_3_description', 'Berasal dari latar belakang akademisi dan praktisi publikasi yang berpengalaman.', 'textarea'),
('advantage_3_color', 'accent', 'text'),

('advantage_4_icon', 'fas fa-hands-helping', 'text'),
('advantage_4_title', 'Dukungan End-to-End', 'text'),
('advantage_4_description', 'Mendampingi dari awal penulisan hingga artikel berhasil dipublikasikan.', 'textarea'),
('advantage_4_color', 'green-500', 'text'),

-- Why Choose Us
('why_choose_title', 'Mengapa Pilih Kami?', 'text'),
('why_choose_subtitle', 'Alasan mengapa kami menjadi pilihan terbaik untuk publikasi ilmiah Anda', 'textarea'),

('why_choose_1_icon', 'fas fa-award', 'text'),
('why_choose_1_title', 'Pengalaman Terpercaya', 'text'),
('why_choose_1_description', 'Lebih dari 5 tahun pengalaman dalam membantu publikasi artikel ilmiah di jurnal bereputasi.', 'textarea'),

('why_choose_2_icon', 'fas fa-chart-line', 'text'),
('why_choose_2_title', 'Tingkat Keberhasilan Tinggi', 'text'),
('why_choose_2_description', 'Tingkat keberhasilan 98% dalam membantu artikel diterima di jurnal target.', 'textarea'),

('why_choose_3_icon', 'fas fa-handshake', 'text'),
('why_choose_3_title', 'Kemitraan Strategis', 'text'),
('why_choose_3_description', 'Memiliki kemitraan dengan lebih dari 100 jurnal nasional dan internasional.', 'textarea'),

('why_choose_4_icon', 'fas fa-clock', 'text'),
('why_choose_4_title', 'Proses Cepat', 'text'),
('why_choose_4_description', 'Rata-rata waktu publikasi 2-4 bulan dengan proses yang efisien dan terstruktur.', 'textarea'),

-- FAQ
('faq_1_question', 'Berapa lama proses publikasi artikel?', 'text'),
('faq_1_answer', 'Rata-rata proses publikasi memakan waktu 2-4 bulan, tergantung pada kompleksitas artikel dan target jurnal. Kami akan memberikan timeline yang jelas sejak awal konsultasi.', 'textarea'),
('faq_1_active', '1', 'boolean'),

('faq_2_question', 'Apakah ada jaminan artikel akan diterima?', 'text'),
('faq_2_answer', 'Meskipun tidak ada jaminan 100%, kami memiliki tingkat keberhasilan 98% berkat pengalaman dan strategi yang tepat. Kami akan memberikan alternatif jurnal jika submission pertama tidak berhasil.', 'textarea'),
('faq_2_active', '1', 'boolean'),

('faq_3_question', 'Bagaimana sistem pembayaran layanan?', 'text'),
('faq_3_answer', 'Kami menerapkan sistem pembayaran bertahap yang transparan. Pembayaran awal untuk memulai proses, dan sisanya setelah artikel berhasil diterima untuk publikasi. Detail akan dijelaskan saat konsultasi.', 'textarea'),
('faq_3_active', '1', 'boolean'),

('faq_4_question', 'Apakah konsultasi awal gratis?', 'text'),
('faq_4_answer', 'Ya, konsultasi awal sepenuhnya gratis. Kami akan mengevaluasi naskah Anda, memberikan rekomendasi jurnal, dan menjelaskan strategi publikasi tanpa biaya apapun.', 'textarea'),
('faq_4_active', '1', 'boolean'),

('faq_5_question', 'Jenis artikel apa saja yang bisa dibantu?', 'text'),
('faq_5_answer', 'Kami membantu berbagai jenis artikel ilmiah dari semua bidang: penelitian kuantitatif, kualitatif, review article, case study, dan lainnya. Tim kami berpengalaman di berbagai disiplin ilmu.', 'textarea'),
('faq_5_active', '1', 'boolean'),

('faq_6_question', 'Apakah bisa membantu jurnal internasional bereputasi?', 'text'),
('faq_6_answer', 'Ya, kami memiliki pengalaman dan jaringan dengan jurnal internasional bereputasi termasuk yang terindeks Scopus dan Web of Science. Kami akan menilai kesiapan artikel Anda untuk target jurnal internasional.', 'textarea'),
('faq_6_active', '1', 'boolean')

ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

-- Insert default content sections
INSERT INTO `content_sections` (`section_key`, `title`, `content`, `is_active`, `sort_order`) VALUES
('about_company', 'Tentang Kami', 'JEMBARA RISET DAN PUBLIKASI perusahaan yang berfokus pada layanan publikasi ilmiah, membantu peneliti, akademisi, dan profesional untuk menjembatani proses penerbitan artikel di jurnal nasional maupun internasional bereputasi. Kami memahami bahwa proses publikasi memerlukan waktu, keahlian, dan strategi yang tepat, sehingga kami hadir sebagai mitra yang memastikan setiap karya ilmiah memiliki peluang terbaik untuk dipublikasikan sesuai standar akademik.', 1, 1),
('company_vision', 'Visi', 'Menjadi jembatan riset nusantara yang berkualitas dan menghidupkan penelitian yang ada di Indonesia', 1, 2),
('company_mission', 'Misi', '1. Menyediakan layanan publikasi ilmiah yang cepat, transparan, dan berkualitas.\n2. Menjalin kemitraan dengan penerbit jurnal bereputasi nasional dan internasional.\n3. Memberikan pendampingan dan konsultasi publikasi yang profesional dan berintegritas.\n4. Mendukung peningkatan kualitas karya ilmiah untuk kontribusi nyata bagi kemajuan ilmu pengetahuan.', 1, 3)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `content` = VALUES(`content`);

-- Insert default services
INSERT INTO `services` (`title`, `description`, `detailed_description`, `icon`, `price`, `features`, `is_active`, `sort_order`) VALUES
('Konsultasi Publikasi Jurnal', 'Pendampingan pemilihan jurnal yang sesuai dengan bidang penelitian dan target publikasi', 'Layanan konsultasi komprehensif untuk membantu peneliti memilih jurnal yang tepat sesuai dengan bidang penelitian, dampak faktor, dan target publikasi. Tim ahli kami akan menganalisis naskah dan memberikan rekomendasi jurnal terbaik.', 'fas fa-comments', 'Mulai dari Rp 1.000.000', 'Konsultasi tema dan metodologi\nReview dan editing naskah\nPemilihan jurnal target\nPendampingan submission\nRevisi berdasarkan reviewer', 1, 1),

('Publikasi Jurnal Nasional', 'Bantuan lengkap untuk publikasi artikel di jurnal nasional terakreditasi Sinta dengan tingkat keberhasilan tinggi', 'Layanan profesional untuk membantu publikasi artikel di jurnal nasional terakreditasi dengan proses yang transparan dan hasil yang optimal. Kami memiliki jaringan luas dengan berbagai jurnal nasional bereputasi.', 'fas fa-newspaper', 'Mulai dari Rp 2.500.000', 'Konsultasi pemilihan jurnal Sinta\nEditing dan formatting naskah\nSubmission dan follow-up\nRevisi berdasarkan reviewer\nGaransi hingga artikel diterima', 1, 2),

('Publikasi Jurnal Internasional', 'Layanan profesional untuk publikasi di jurnal internasional bereputasi dengan impact factor yang baik', 'Layanan lengkap untuk publikasi di jurnal internasional bereputasi termasuk yang terindeks Scopus dan Web of Science. Dengan pengalaman dan jaringan internasional yang luas, kami membantu meningkatkan peluang acceptance artikel Anda.', 'fas fa-globe', 'Mulai dari Rp 5.000.000', 'Translation dan editing bahasa Inggris\nJurnal targeting dengan impact factor\nManuscript formatting internasional\nSubmission ke jurnal Q1-Q4\nRevisi dan resubmission support', 1, 3),

('Manajemen Naskah & Submission', 'Pengelolaan naskah mulai dari editing, format, hingga proses submission ke publisher', 'Layanan lengkap pengelolaan naskah ilmiah mulai dari tahap editing, formatting sesuai standar jurnal, hingga proses submission ke publisher. Kami memastikan setiap detail naskah sesuai dengan guidelines jurnal target.', 'fas fa-file-alt', 'Mulai dari Rp 1.500.000', 'Manuscript editing profesional\nFormatting sesuai template jurnal\nSubmission management\nCommunication dengan editor\nTracking status publikasi', 1, 4),

('Proofreading & Editing Akademik', 'Perbaikan tata bahasa, gaya penulisan akademik, dan format sesuai panduan jurnal', 'Layanan editing profesional untuk meningkatkan kualitas penulisan akademik, memperbaiki tata bahasa, struktur kalimat, dan memastikan konsistensi gaya penulisan sesuai standar internasional.', 'fas fa-edit', 'Mulai dari Rp 500.000', 'Language editing bahasa Indonesia\nEnglish proofreading profesional\nFormat sesuai template jurnal\nPlagiarism check\nReference formatting', 1, 5),

('Terjemahan Akademik Profesional', 'Penerjemahan karya ilmiah ke bahasa Inggris atau bahasa lain dengan standar akademik internasional', 'Jasa terjemahan khusus untuk publikasi ilmiah dengan tim penerjemah berpengalaman di bidang akademik. Kami memastikan terminologi teknis dan gaya penulisan akademik tetap terjaga dalam bahasa target.', 'fas fa-language', 'Mulai dari Rp 750.000', 'Translation bahasa Indonesia-Inggris\nAkademik terminology accuracy\nSubject-specific translation\nProofreading hasil terjemahan\nBack-translation quality check', 1, 6),

('Monitoring & Follow Up', 'Pemantauan proses review dan komunikasi dengan pihak jurnal hingga publikasi selesai', 'Layanan pemantauan berkelanjutan terhadap proses review artikel, komunikasi dengan editor jurnal, dan update progress hingga artikel berhasil dipublikasikan. Klien akan mendapat laporan berkala tentang status publikasi.', 'fas fa-chart-line', 'Mulai dari Rp 500.000', 'Progress tracking real-time\nCommunication dengan editor\nRevision support\nStatus report berkala\nSupport hingga publikasi final', 1, 7)

ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `description` = VALUES(`description`);

-- Insert sample testimonials
INSERT INTO `testimonials` (`client_name`, `client_position`, `client_company`, `testimonial`, `rating`, `is_active`, `sort_order`) VALUES
('Dr. Ahmad Susanto', 'Dosen', 'Universitas Indonesia', 'Layanan JEMBARA sangat membantu dalam proses publikasi artikel saya di jurnal internasional. Tim profesional dan proses yang transparan membuat saya merasa tenang selama proses publikasi.', 5, 1, 1),
('Prof. Siti Aminah', 'Peneliti Senior', 'LIPI', 'Berkat bantuan JEMBARA, artikel penelitian saya berhasil dipublikasikan di jurnal bereputasi dalam waktu yang lebih cepat dari perkiraan. Highly recommended untuk peneliti yang ingin publikasi berkualitas!', 5, 1, 2),
('Dr. Bambang Prasetyo', 'Kepala Penelitian', 'Institut Teknologi Bandung', 'Proses yang cepat dan hasil yang memuaskan. JEMBARA benar-benar memahami kebutuhan publikasi ilmiah dan memberikan solusi yang tepat untuk setiap tantangan yang dihadapi.', 5, 1, 3),
('Dr. Maya Sari', 'Dosen', 'Universitas Gadjah Mada', 'Pelayanan yang sangat profesional dari konsultasi awal hingga artikel berhasil dipublikasikan. Tim JEMBARA sangat responsif dan memberikan guidance yang jelas di setiap tahapan.', 5, 1, 4)
ON DUPLICATE KEY UPDATE `client_name` = VALUES(`client_name`);

-- Insert sample blog posts
INSERT INTO `blog_posts` (`title`, `slug`, `excerpt`, `content`, `author_id`, `status`, `published_at`, `tags`, `views`) VALUES
('Tips Memilih Jurnal yang Tepat untuk Publikasi', 'tips-memilih-jurnal-publikasi', 'Panduan lengkap untuk peneliti dalam memilih jurnal yang sesuai dengan bidang penelitian dan target publikasi.', 
'<p>Memilih jurnal yang tepat merupakan langkah krusial dalam proses publikasi ilmiah. Artikel ini akan membahas berbagai faktor yang perlu dipertimbangkan, mulai dari scope jurnal, impact factor, hingga proses review.</p>

<h3>Faktor-faktor penting yang harus diperhatikan:</h3>
<ol>
<li><strong>Kesesuaian dengan bidang penelitian</strong> - Pastikan scope jurnal sesuai dengan topik penelitian Anda</li>
<li><strong>Impact factor dan reputasi jurnal</strong> - Pilih jurnal dengan reputation yang baik di bidang Anda</li>
<li><strong>Proses dan waktu review</strong> - Pertimbangkan timeline yang Anda miliki</li>
<li><strong>Biaya publikasi</strong> - Sesuaikan dengan budget yang tersedia</li>
<li><strong>Open access policy</strong> - Pertimbangkan accessibility artikel setelah publikasi</li>
</ol>

<p>Dengan mempertimbangkan faktor-faktor tersebut secara cermat, peneliti dapat meningkatkan peluang publikasi yang sukses dan sesuai dengan tujuan akademik mereka.</p>', 
1, 'published', NOW(), 'publikasi, jurnal, tips, penelitian', 125),

('Pentingnya Proofreading dalam Publikasi Ilmiah', 'pentingnya-proofreading-publikasi-ilmiah', 'Mengapa proofreading menjadi tahap krusial dalam menyiapkan naskah untuk publikasi jurnal internasional.', 
'<p>Proofreading merupakan tahap akhir yang sangat penting dalam proses penulisan ilmiah. Banyak artikel berkualitas ditolak karena kesalahan bahasa dan format yang dapat dihindari dengan proofreading yang baik.</p>

<h3>Manfaat proofreading profesional:</h3>
<ul>
<li>Memperbaiki grammar dan struktur kalimat</li>
<li>Memastikan konsistensi terminologi</li>
<li>Menyesuaikan format dengan guidelines jurnal</li>
<li>Meningkatkan readability artikel</li>
<li>Menghindari kesalahan yang dapat mengurangi kredibilitas</li>
</ul>

<p>Investasi dalam proofreading profesional akan significantly meningkatkan peluang acceptance artikel Anda dan membantu membangun reputation sebagai peneliti yang detail dan profesional.</p>', 
1, 'published', NOW(), 'proofreading, editing, publikasi, bahasa', 98),

('Strategi Sukses Publikasi Jurnal Internasional', 'strategi-sukses-publikasi-jurnal-internasional', 'Panduan komprehensif untuk meningkatkan peluang sukses dalam publikasi jurnal internasional bereputasi.', 
'<p>Publikasi di jurnal internasional memerlukan strategi yang matang dan persiapan yang optimal. Berikut adalah strategi yang terbukti efektif untuk meningkatkan peluang acceptance.</p>

<h3>Strategi Kunci Sukses Publikasi:</h3>
<ol>
<li><strong>Riset mendalam tentang jurnal target</strong></li>
<li><strong>Persiapan manuscript yang berkualitas tinggi</strong></li>
<li><strong>Collaboration dengan penulis berpengalaman</strong></li>
<li><strong>Networking dengan editor dan reviewer</strong></li>
<li><strong>Patience dan persistence dalam proses review</strong></li>
</ol>

<p>Dengan mengikuti strategi ini secara konsisten, peluang Anda untuk berhasil publikasi di jurnal internasional akan meningkat secara signifikan.</p>', 
1, 'published', NOW(), 'jurnal internasional, strategi, publikasi, sukses', 156)

ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- =====================================================
-- INDEXES FOR PERFORMANCE
-- =====================================================

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_blog_posts_status` ON `blog_posts`(`status`);
CREATE INDEX IF NOT EXISTS `idx_blog_posts_published_at` ON `blog_posts`(`published_at`);
CREATE INDEX IF NOT EXISTS `idx_blog_posts_slug` ON `blog_posts`(`slug`);
CREATE INDEX IF NOT EXISTS `idx_settings_key` ON `settings`(`key`);
CREATE INDEX IF NOT EXISTS `idx_chat_messages_session` ON `chat_messages`(`session_id`);
CREATE INDEX IF NOT EXISTS `idx_contact_inquiries_status` ON `contact_inquiries`(`status`);

-- =====================================================
-- MEDIA FILES TABLE
-- =====================================================

CREATE TABLE IF NOT EXISTS `media_files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `original_name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(100) NOT NULL,
  `file_size` bigint(20) NOT NULL,
  `alt_text` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- FINAL MESSAGE
-- =====================================================
-- Database setup completed successfully!
-- Default admin login: admin@jembarariset.com / admin123
-- All tables, settings, and sample data have been created.
