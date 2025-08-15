<?php
require_once __DIR__ . '/../config/config.php';

// The sanitize() function is already defined in config.php, so it's removed from here.

// getSetting function is already defined in config.php

function getServices($limit = null) {
    global $db;
    $sql = "SELECT * FROM services WHERE is_active = 1 ORDER BY id ASC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    return $db->query($sql);
}

function getBlogPosts($limit = null, $offset = 0) {
    global $db;
    $sql = "SELECT bp.*, au.full_name as author_name 
            FROM blog_posts bp 
            LEFT JOIN admin_users au ON bp.author_id = au.id 
            WHERE bp.status = 'published' 
            ORDER BY bp.published_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
    }
    return $db->query($sql);
}

function getBlogPost($slug) {
    global $db;
    $stmt = $db->prepare("SELECT bp.*, au.full_name as author_name 
                         FROM blog_posts bp 
                         LEFT JOIN admin_users au ON bp.author_id = au.id 
                         WHERE bp.slug = ? AND bp.status = 'published'");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getTestimonials($limit = null) {
    global $db;
    $sql = "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    return $db->query($sql);
}



function getContentSection($key) {
    global $db;
    $stmt = $db->prepare("SELECT * FROM content_sections WHERE section_key = ? AND is_active = 1");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function incrementBlogViews($id) {
    global $db;
    $stmt = $db->prepare("UPDATE blog_posts SET views = views + 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

function sendContactEmail($name, $email, $subject, $message) {
    // In a real application, implement email sending here
    // For now, we'll just store in database
    global $db;
    $stmt = $db->prepare("INSERT INTO contact_inquiries (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    return $stmt->execute();
}

function subscribeNewsletter($email, $name = '') {
    global $db;
    $stmt = $db->prepare("INSERT INTO newsletter_subscribers (email, name) VALUES (?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), status = 'active'");
    $stmt->bind_param("ss", $email, $name);
    return $stmt->execute();
}

function getPageTitle($page = '') {
    global $pageTitle;
    $siteTitle = getSetting('site_title', 'JEMBARA RISET DAN MEDIA');
    
    // If global pageTitle is set, use it
    if (isset($pageTitle) && !empty($pageTitle)) {
        return $pageTitle . ' - ' . $siteTitle;
    }
    
    // If parameter is provided, use it
    if (!empty($page)) {
        return $page . ' - ' . $siteTitle;
    }
    
    return $siteTitle;
}

function generateChatSessionId() {
    return 'chat_' . uniqid() . '_' . time();
}

function getOperatingHours() {
    global $db;
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $dayNames = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $result = [];

    foreach ($days as $index => $day) {
        $dayData = [
            'name' => $dayNames[$index],
            'day' => $day,
            'is_open' => getSetting('operating_' . strtolower($day) . '_enabled', '1') == '1',
            'open_time' => getSetting('operating_' . strtolower($day) . '_open', '09:00'),
            'close_time' => getSetting('operating_' . strtolower($day) . '_close', '17:00')
        ];
        $result[] = $dayData;
    }

    return $result;
}

function getCurrentOperatingStatus() {
    $currentDay = date('l'); // Full day name
    $currentTime = date('H:i');

    $isOpen = getSetting('operating_' . strtolower($currentDay) . '_enabled', '1') == '1';
    $openTime = getSetting('operating_' . strtolower($currentDay) . '_open', '09:00');
    $closeTime = getSetting('operating_' . strtolower($currentDay) . '_close', '17:00');

    if (!$isOpen) {
        return [
            'status' => 'closed',
            'message' => 'Kami tutup hari ini. Silakan tinggalkan pesan dan kami akan merespon secepatnya.'
        ];
    }

    if ($currentTime >= $openTime && $currentTime <= $closeTime) {
        return [
            'status' => 'open',
            'message' => 'Tim support siap membantu Anda'
        ];
    }

    return [
        'status' => 'closed',
        'message' => "Kami buka $openTime - $closeTime. Silakan tinggalkan pesan dan kami akan merespon secepatnya."
    ];
}

function getMapSettings() {
    return [
        'enabled' => getSetting('map_enabled', '1') == '1',
        'title' => getSetting('map_title', 'Lokasi Kantor Kami'),
        'description' => getSetting('map_description', 'Kunjungi kantor kami untuk konsultasi langsung'),
        'address' => getSetting('map_address', getSetting('contact_address', '')),
        'embed_url' => getSetting('map_embed_url', '')
    ];
}

function getAdvantages() {
    global $db;
    $result = $db->query("SELECT * FROM advantages WHERE status = 'active' ORDER BY sort_order ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function getWhyChooseUs() {
    $data = [
        'title' => getSetting('why_choose_title', 'Mengapa Pilih Kami'),
        'subtitle' => getSetting('why_choose_subtitle', 'Yang membuat kami berbeda dari yang lain'),
        'items' => []
    ];

    global $db;
    $result = $db->query("SELECT * FROM why_choose_items WHERE status = 'active' ORDER BY sort_order ASC");
    if ($result) {
        $data['items'] = $result->fetch_all(MYSQLI_ASSOC);
    }

    return $data;
}

function getAchievements() {
    global $db;
    $result = $db->query("SELECT * FROM achievements WHERE status = 'active' ORDER BY sort_order ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function getFAQs() {
    global $db;
    $result = $db->query("SELECT * FROM faqs WHERE status = 'active' ORDER BY sort_order ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}



function getChatSettings() {
    return [
        'enabled' => getSetting('chat_enabled', 1),
        'greeting_message' => getSetting('chat_greeting', 'Halo! Ada yang bisa kami bantu?'),
        'offline_message' => getSetting('chat_offline_message', 'Maaf, saat ini kami sedang offline. Silakan tinggalkan pesan Anda.'),
        'response_time' => getSetting('chat_response_time', '1x24 jam'),
    ];
}

function getContactInfo() {
    return [
        'email' => getSetting('contact_email', 'jembararisetdanmedia@gmail.com'),
        'phone' => getSetting('contact_phone', '0822 4198 0834'),
        'whatsapp' => getSetting('contact_whatsapp', '6282241980834'),
        'address' => getSetting('contact_address', 'Jl. K.H. Sholeh Iskandar Raya Km. 2, Kedung Badak, Bogor 16161'),
        'website' => getSetting('contact_website', SITE_URL)
    ];
}

function getSocialMedia() {
    return [
        'facebook' => getSetting('social_facebook', ''),
        'twitter' => getSetting('social_twitter', ''),
        'instagram' => getSetting('social_instagram', ''),
        'linkedin' => getSetting('social_linkedin', ''),
        'youtube' => getSetting('social_youtube', ''),
        'whatsapp' => getSetting('social_whatsapp', '')
    ];
}

function requireAuth() {
    if (!isLoggedIn()) {
        redirect(ADMIN_URL . '/login.php');
    }
}

function getPageHeroSettings($page) {
    $settings = [
        'title' => getSetting($page . '_hero_title', ''),
        'subtitle' => getSetting($page . '_hero_subtitle', ''),
        'image' => getSetting($page . '_hero_image', '')
    ];

    return $settings;
}

function getHeroSettings($page = '') {
    if ($page == 'blog') {
        return [
            'title' => getSetting('blog_hero_title', ''),
            'subtitle' => getSetting('blog_hero_subtitle', ''),
            'image_url' => getSetting('blog_hero_image', '')
        ];
    }

    return [
        'title' => getSetting($page . '_hero_title', ''),
        'subtitle' => getSetting($page . '_hero_subtitle', ''),
        'image_url' => getSetting($page . '_hero_image', '')
    ];
}

